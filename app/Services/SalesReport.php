<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

/**
 * Statistiques des ventes sur une période.
 *
 * Par défaut, les commandes annulées ne comptent pas dans le chiffre d'affaires
 * (elles sont seulement dénombrées à part).
 */
class SalesReport
{
    public const STATUS_FILTERS = [
        'valid' => 'Toutes sauf annulées',
        'completed' => 'Terminées uniquement',
        'paid' => 'Payées uniquement',
        'all' => 'Toutes (annulées comprises)',
    ];

    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
        public readonly string $statusFilter = 'valid',
    ) {
    }

    /** Construit le rapport à partir des paramètres de la requête (?from=YYYY-MM-DD&to=YYYY-MM-DD&scope=valid). */
    public static function fromRequest(array $input): self
    {
        $to = self::parseDate($input['to'] ?? null) ?? CarbonImmutable::today();
        $from = self::parseDate($input['from'] ?? null) ?? $to->subDays(29);

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        $scope = array_key_exists($input['scope'] ?? '', self::STATUS_FILTERS) ? $input['scope'] : 'valid';

        return new self($from->startOfDay(), $to->endOfDay(), $scope);
    }

    private static function parseDate(?string $value): ?CarbonImmutable
    {
        if (! $value) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    public function build(): array
    {
        // Toutes les commandes de la période (annulées comprises, pour les compter à part)
        $all = Order::with('items:id,order_id,product_id,product_name,quantity,price,total')
            ->whereBetween('created_at', [$this->from, $this->to])
            ->orderBy('created_at')
            ->get(['id', 'order_number', 'customer_id', 'customer_name', 'customer_phone', 'delivery_city',
                'total_amount', 'subtotal', 'shipping_cost', 'discount_amount', 'tax_amount',
                'status', 'payment_status', 'payment_method', 'created_at']);

        $orders = $this->applyScope($all);
        $cancelled = $all->where('status', Order::STATUS_CANCELLED);
        $items = $orders->flatMap->items;

        $revenue = (float) $orders->sum('total_amount');
        $count = $orders->count();

        return [
            'period' => [
                'from' => $this->from,
                'to' => $this->to,
                'days' => (int) $this->from->diffInDays($this->to) + 1,
                'scope' => $this->statusFilter,
                'scope_label' => self::STATUS_FILTERS[$this->statusFilter],
            ],
            'kpis' => [
                'revenue' => $revenue,
                'orders' => $count,
                'average_basket' => $count ? $revenue / $count : 0,
                'units' => (int) $items->sum('quantity'),
                'products_revenue' => (float) $items->sum('total'),
                'shipping' => (float) $orders->sum('shipping_cost'),
                'discounts' => (float) $orders->sum('discount_amount'),
                'paid_revenue' => (float) $orders->where('payment_status', Order::PAYMENT_STATUS_PAID)->sum('total_amount'),
                'unpaid_revenue' => (float) $orders->where('payment_status', '!=', Order::PAYMENT_STATUS_PAID)->sum('total_amount'),
                'customers' => $orders->map(fn ($o) => $o->customer_id ? 'c' . $o->customer_id : 'p' . preg_replace('/\D/', '', (string) $o->customer_phone))->unique()->count(),
                'cancelled_count' => $cancelled->count(),
                'cancelled_amount' => (float) $cancelled->sum('total_amount'),
            ],
            'comparison' => $this->previousPeriod($revenue, $count),
            'by_product' => $this->byProduct($orders),
            'timeline' => $this->timeline($orders),
            'by_status' => $this->byStatus($all),
            'by_payment' => $this->byPayment($orders),
            'by_city' => $this->byCity($orders),
            'top_customers' => $this->topCustomers($orders),
            'by_weekday' => $this->byWeekday($orders),
            'generated_at' => now(),
        ];
    }

    private function applyScope(Collection $orders): Collection
    {
        $scoped = match ($this->statusFilter) {
            'completed' => $orders->where('status', Order::STATUS_COMPLETED),
            'paid' => $orders->where('payment_status', Order::PAYMENT_STATUS_PAID)->where('status', '!=', Order::STATUS_CANCELLED),
            'all' => $orders,
            default => $orders->where('status', '!=', Order::STATUS_CANCELLED),
        };

        return $scoped->values();
    }

    /** Même durée juste avant la période, pour l'évolution en %. */
    private function previousPeriod(float $revenue, int $count): array
    {
        $days = (int) $this->from->diffInDays($this->to) + 1;
        $prevTo = $this->from->subDay()->endOfDay();
        $prevFrom = $this->from->subDays($days)->startOfDay();

        $previous = $this->applyScope(
            Order::whereBetween('created_at', [$prevFrom, $prevTo])->get(['id', 'total_amount', 'status', 'payment_status'])
        );

        $prevRevenue = (float) $previous->sum('total_amount');
        $prevCount = $previous->count();

        return [
            'from' => $prevFrom,
            'to' => $prevTo,
            'revenue' => $prevRevenue,
            'orders' => $prevCount,
            'revenue_change' => $prevRevenue > 0 ? ($revenue - $prevRevenue) / $prevRevenue * 100 : null,
            'orders_change' => $prevCount > 0 ? ($count - $prevCount) / $prevCount * 100 : null,
        ];
    }

    private function byProduct(Collection $orders): Collection
    {
        $rows = $orders->flatMap(fn ($order) => $order->items->map(fn ($item) => [
            'order_id' => $order->id,
            'product_id' => $item->product_id,
            'name' => $item->product_name,
            'quantity' => (int) $item->quantity,
            'total' => (float) $item->total,
        ]));

        $totalRevenue = (float) $rows->sum('total') ?: 1;
        $stocks = Product::whereIn('id', $rows->pluck('product_id')->unique())->get(['id', 'name', 'quantity', 'sku'])->keyBy('id');

        return $rows->groupBy('product_id')->map(function ($lines, $productId) use ($totalRevenue, $stocks) {
            $quantity = $lines->sum('quantity');
            $revenue = $lines->sum('total');
            $product = $stocks[$productId] ?? null;

            return [
                'product_id' => $productId,
                'name' => $product->name ?? $lines->first()['name'] ?? "Produit #{$productId}",
                'sku' => $product->sku ?? null,
                'quantity' => $quantity,
                'orders' => $lines->pluck('order_id')->unique()->count(),
                'revenue' => $revenue,
                'average_price' => $quantity ? $revenue / $quantity : 0,
                'share' => $revenue / $totalRevenue * 100,
                'stock' => $product?->quantity,
            ];
        })->sortByDesc('revenue')->values();
    }

    /** Par jour (période ≤ 62 jours) sinon par mois. */
    private function timeline(Collection $orders): array
    {
        $byMonth = $this->from->diffInDays($this->to) > 62;
        $format = $byMonth ? 'Y-m' : 'Y-m-d';
        $grouped = $orders->groupBy(fn ($o) => $o->created_at->format($format));

        $period = $byMonth
            ? CarbonPeriod::create($this->from->startOfMonth(), '1 month', $this->to->startOfMonth())
            : CarbonPeriod::create($this->from, '1 day', $this->to->startOfDay());

        $points = [];
        foreach ($period as $date) {
            $key = $date->format($format);
            $group = $grouped->get($key, collect());
            $points[] = [
                'key' => $key,
                'label' => $byMonth ? ucfirst($date->locale('fr')->translatedFormat('M Y')) : $date->format('d/m'),
                'orders' => $group->count(),
                'units' => (int) $group->flatMap->items->sum('quantity'),
                'revenue' => (float) $group->sum('total_amount'),
            ];
        }

        return ['unit' => $byMonth ? 'month' : 'day', 'points' => $points];
    }

    private function byStatus(Collection $all): Collection
    {
        return $all->groupBy('status')->map(fn ($group, $status) => [
            'status' => $status,
            'label' => Order::STATUS_LABELS[$status] ?? ucfirst((string) $status),
            'color' => Order::STATUS_COLORS[$status] ?? 'secondary',
            'orders' => $group->count(),
            'amount' => (float) $group->sum('total_amount'),
        ])->sortByDesc('orders')->values();
    }

    private function byPayment(Collection $orders): Collection
    {
        return $orders->groupBy('payment_status')->map(fn ($group) => [
            'label' => $group->first()->payment_status_label,
            'orders' => $group->count(),
            'amount' => (float) $group->sum('total_amount'),
        ])->sortByDesc('amount')->values();
    }

    private function byCity(Collection $orders): Collection
    {
        $total = (float) $orders->sum('total_amount') ?: 1;

        return $orders->groupBy(fn ($o) => trim((string) $o->delivery_city) ?: 'Non renseignée')
            ->map(fn ($group, $city) => [
                'city' => $city,
                'orders' => $group->count(),
                'amount' => (float) $group->sum('total_amount'),
                'share' => $group->sum('total_amount') / $total * 100,
            ])->sortByDesc('amount')->take(10)->values();
    }

    private function topCustomers(Collection $orders): Collection
    {
        return $orders->groupBy(fn ($o) => $o->customer_id ? 'c' . $o->customer_id : 'p' . preg_replace('/\D/', '', (string) $o->customer_phone))
            ->map(fn ($group) => [
                'name' => $group->last()->customer_name ?: 'Client',
                'phone' => $group->last()->customer_phone,
                'has_account' => (bool) $group->last()->customer_id,
                'orders' => $group->count(),
                'amount' => (float) $group->sum('total_amount'),
            ])->sortByDesc('amount')->take(10)->values();
    }

    private function byWeekday(Collection $orders): array
    {
        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        $grouped = $orders->groupBy(fn ($o) => $o->created_at->dayOfWeekIso);

        return collect(range(1, 7))->map(fn ($d) => [
            'label' => $days[$d - 1],
            'orders' => $grouped->get($d, collect())->count(),
            'amount' => (float) $grouped->get($d, collect())->sum('total_amount'),
        ])->all();
    }
}
