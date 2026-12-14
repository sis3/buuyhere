<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',      // null = commande passée sans compte (invité)
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'delivery_city',
        'total_amount',
        'status',
        'payment_method',
        'notes',
        'subtotal',
        'tax_amount',
        'shipping_cost',
        'discount_amount',
        'payment_status',
        'shipping_method',
        'shipping_address_id',
        'billing_address_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'billing_address',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    const PAYMENT_STATUS_PENDING = 'pending';
    const PAYMENT_STATUS_PAID = 'paid';
    const PAYMENT_STATUS_FAILED = 'failed';
    const PAYMENT_STATUS_REFUNDED = 'refunded';

    /** Libellés et couleurs Bootstrap des statuts */
    const STATUS_LABELS = [
        'pending' => 'En attente',
        'processing' => 'En traitement',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'completed' => 'Terminée',
        'cancelled' => 'Annulée',
    ];

    const STATUS_COLORS = [
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            // Numéro de commande unique
            do {
                $number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            } while (static::where('order_number', $number)->exists());
            $order->order_number = $number;

            if (empty($order->payment_status)) {
                $order->payment_status = self::PAYMENT_STATUS_PENDING;
            }

            if (empty($order->subtotal)) {
                $order->subtotal = $order->total_amount ?? 0;
            }
        });
    }

    /* ---------------------------------------------------------------- */
    /* Relations                                                        */
    /* ---------------------------------------------------------------- */

    /** Client ayant un compte (null pour une commande invité) */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    public function billingAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }

    /* ---------------------------------------------------------------- */
    /* Scopes                                                           */
    /* ---------------------------------------------------------------- */

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_STATUS_PAID);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /* ---------------------------------------------------------------- */
    /* Accesseurs                                                       */
    /* ---------------------------------------------------------------- */

    public function getIsGuestAttribute(): bool
    {
        return $this->customer_id === null;
    }

    /** Nom du client : celui saisi à la commande, sinon celui du compte */
    public function getCustomerDisplayNameAttribute(): string
    {
        return $this->customer_name
            ?: ($this->customer?->name ?? 'Client');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    /** Badge HTML (compatible Bootstrap 5 et AdminLTE / Bootstrap 4) */
    public function getStatusBadgeAttribute(): string
    {
        $color = e($this->status_color);
        $label = e($this->status_label);

        return "<span class='badge bg-{$color} badge-{$color}'>{$label}</span>";
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return [
            self::PAYMENT_STATUS_PENDING => 'En attente',
            self::PAYMENT_STATUS_PAID => 'Payé',
            self::PAYMENT_STATUS_FAILED => 'Échoué',
            self::PAYMENT_STATUS_REFUNDED => 'Remboursé',
        ][$this->payment_status] ?? ucfirst((string) $this->payment_status);
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        $color = [
            self::PAYMENT_STATUS_PENDING => 'warning',
            self::PAYMENT_STATUS_PAID => 'success',
            self::PAYMENT_STATUS_FAILED => 'danger',
            self::PAYMENT_STATUS_REFUNDED => 'info',
        ][$this->payment_status] ?? 'secondary';

        return "<span class='badge bg-{$color} badge-{$color}'>" . e($this->payment_status_label) . '</span>';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return [
            'cod' => 'Paiement à la livraison',
            'bank_transfer' => 'Virement bancaire',
        ][$this->payment_method] ?? (string) $this->payment_method;
    }

    public function getFormattedTotalAttribute(): string
    {
        return Money::format($this->total_amount);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return Money::format($this->subtotal ?? $this->total_amount);
    }

    public function getFormattedShippingCostAttribute(): string
    {
        return Money::format($this->shipping_cost ?? 0);
    }

    public function getFormattedTaxAmountAttribute(): string
    {
        return Money::format($this->tax_amount ?? 0);
    }

    /** Adresse de livraison en une ligne (commande invité ou client) */
    public function getFormattedShippingAddressAttribute(): string
    {
        if ($this->delivery_address) {
            return trim($this->delivery_address . ($this->delivery_city ? ', ' . $this->delivery_city : ''));
        }

        if ($this->shippingAddress) {
            return $this->shippingAddress->full_address;
        }

        return 'Adresse non renseignée';
    }

    /* ---------------------------------------------------------------- */
    /* Actions                                                          */
    /* ---------------------------------------------------------------- */

    public function updateTotals()
    {
        $subtotal = $this->items->sum('total');
        $taxAmount = $subtotal * (float) config('shop.tax_rate', 0);

        $this->subtotal = $subtotal;
        $this->tax_amount = $taxAmount;
        $this->total_amount = $subtotal + $taxAmount + ($this->shipping_cost ?? 0) - ($this->discount_amount ?? 0);
        $this->save();
    }

    public function markAsPaid(?string $paymentId = null, ?string $signature = null)
    {
        $this->payment_status = self::PAYMENT_STATUS_PAID;
        $this->status = self::STATUS_PROCESSING;

        if ($paymentId) {
            $this->razorpay_payment_id = $paymentId;
        }

        if ($signature) {
            $this->razorpay_signature = $signature;
        }

        $this->save();
    }

    /**
     * Annule la commande et remet les produits en stock (une seule fois).
     */
    public function cancel(): bool
    {
        if ($this->status === self::STATUS_CANCELLED) {
            return false;
        }

        \Illuminate\Support\Facades\DB::transaction(function () {
            foreach ($this->items()->get() as $item) {
                Product::where('id', $item->product_id)->increment('quantity', $item->quantity);
            }

            $this->status = self::STATUS_CANCELLED;
            $this->save();
        });

        return true;
    }
}
