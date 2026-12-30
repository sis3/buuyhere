@extends('admin.layouts.app')

@section('title', 'Statistiques des ventes')

@php
    use App\Support\Money;
    $k = $report['kpis'];
    $cmp = $report['comparison'];
    $today = now();
    $quick = [
        "Aujourd'hui" => [$today->format('Y-m-d'), $today->format('Y-m-d')],
        '7 jours' => [$today->copy()->subDays(6)->format('Y-m-d'), $today->format('Y-m-d')],
        '30 jours' => [$today->copy()->subDays(29)->format('Y-m-d'), $today->format('Y-m-d')],
        'Ce mois' => [$today->copy()->startOfMonth()->format('Y-m-d'), $today->format('Y-m-d')],
        'Mois dernier' => [$today->copy()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), $today->copy()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
        'Cette année' => [$today->copy()->startOfYear()->format('Y-m-d'), $today->format('Y-m-d')],
    ];
    $change = function ($value) {
        if ($value === null) return '<span class="text-muted">—</span>';
        $cls = $value >= 0 ? 'text-success' : 'text-danger';
        $icon = $value >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        return "<span class='{$cls}'><i class='fas {$icon}'></i> " . number_format(abs($value), 1, ',', ' ') . ' %</span>';
    };
@endphp

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <h1>Statistiques des ventes</h1>
        <div>
            <a href="{{ route('admin.reports.sales.pdf', $filters + ['inline' => 1]) }}" target="_blank" class="btn btn-outline-secondary"><i class="fas fa-eye"></i> Aperçu PDF</a>
            <a href="{{ route('admin.reports.sales.pdf', $filters) }}" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Télécharger en PDF</a>
        </div>
    </div>
@stop

@section('content')
    {{-- ===================== Filtres ===================== --}}
    <div class="card">
        <div class="card-body pb-2">
            <form method="GET" class="form-row align-items-end">
                <div class="form-group col-md-3">
                    <label for="from">Du</label>
                    <input type="date" name="from" id="from" value="{{ $filters['from'] }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="to">Au</label>
                    <input type="date" name="to" id="to" value="{{ $filters['to'] }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="scope">Commandes prises en compte</label>
                    <select name="scope" id="scope" class="form-control">
                        @foreach($scopes as $value => $label)
                            <option value="{{ $value }}" {{ $filters['scope'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <button class="btn btn-primary btn-block"><i class="fas fa-filter"></i> Appliquer</button>
                </div>
            </form>
            <div class="mb-2">
                @foreach($quick as $label => [$f, $t])
                    <a href="{{ route('admin.reports.sales', ['from' => $f, 'to' => $t, 'scope' => $filters['scope']]) }}"
                       class="btn btn-sm {{ $filters['from'] === $f && $filters['to'] === $t ? 'btn-secondary' : 'btn-outline-secondary' }} mb-1">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===================== Indicateurs ===================== --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3 style="font-size:1.6rem">{{ Money::format($k['revenue']) }}</h3>
                    <p>Chiffre d'affaires · {!! $change($cmp['revenue_change']) !!}</p>
                </div>
                <div class="icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3 style="font-size:1.6rem">{{ $k['orders'] }}</h3>
                    <p>Commandes · {!! $change($cmp['orders_change']) !!}</p>
                </div>
                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 style="font-size:1.6rem">{{ Money::format($k['average_basket']) }}</h3>
                    <p>Panier moyen</p>
                </div>
                <div class="icon"><i class="fas fa-shopping-basket"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3 style="font-size:1.6rem">{{ number_format($k['units'], 0, ',', ' ') }}</h3>
                    <p>Articles vendus · {{ $k['customers'] }} client(s)</p>
                </div>
                <div class="icon"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-6"><div class="info-box"><span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
            <div class="info-box-content"><span class="info-box-text">Encaissé (payé)</span><span class="info-box-number">{{ Money::format($k['paid_revenue']) }}</span></div></div></div>
        <div class="col-md-3 col-6"><div class="info-box"><span class="info-box-icon bg-warning"><i class="fas fa-hourglass-half"></i></span>
            <div class="info-box-content"><span class="info-box-text">Reste à encaisser</span><span class="info-box-number">{{ Money::format($k['unpaid_revenue']) }}</span></div></div></div>
        <div class="col-md-3 col-6"><div class="info-box"><span class="info-box-icon bg-secondary"><i class="fas fa-truck"></i></span>
            <div class="info-box-content"><span class="info-box-text">Livraison / remises</span><span class="info-box-number">{{ Money::format($k['shipping']) }} / {{ Money::format($k['discounts']) }}</span></div></div></div>
        <div class="col-md-3 col-6"><div class="info-box"><span class="info-box-icon bg-danger"><i class="fas fa-ban"></i></span>
            <div class="info-box-content"><span class="info-box-text">Annulées</span><span class="info-box-number">{{ $k['cancelled_count'] }} · {{ Money::format($k['cancelled_amount']) }}</span></div></div></div>
    </div>

    {{-- ===================== Graphiques ===================== --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Évolution des ventes ({{ $report['timeline']['unit'] === 'month' ? 'par mois' : 'par jour' }})</h3></div>
                <div class="card-body"><canvas id="chart-timeline" height="110"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Commandes par statut</h3></div>
                <div class="card-body"><canvas id="chart-status" height="210"></canvas></div>
            </div>
        </div>
    </div>

    {{-- ===================== Ventes par produit ===================== --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-box mr-1"></i> Ventes par produit</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Produit</th><th class="text-right">Qté vendue</th><th class="text-right">Commandes</th>
                        <th class="text-right">Prix moyen</th><th class="text-right">Chiffre d'affaires</th><th style="width:18%">Part du CA</th><th class="text-right">Stock actuel</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['by_product'] as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $row['name'] }}</strong>@if($row['sku'])<br><small class="text-muted">{{ $row['sku'] }}</small>@endif</td>
                            <td class="text-right">{{ number_format($row['quantity'], 0, ',', ' ') }}</td>
                            <td class="text-right">{{ $row['orders'] }}</td>
                            <td class="text-right">{{ Money::format($row['average_price']) }}</td>
                            <td class="text-right"><strong>{{ Money::format($row['revenue']) }}</strong></td>
                            <td>
                                <div class="progress progress-sm mb-0"><div class="progress-bar bg-success" style="width: {{ round($row['share'], 1) }}%"></div></div>
                                <small>{{ number_format($row['share'], 1, ',', ' ') }} %</small>
                            </td>
                            <td class="text-right">
                                @if($row['stock'] === null)<span class="text-muted">—</span>
                                @elseif($row['stock'] <= 0)<span class="badge badge-danger">Rupture</span>
                                @elseif($row['stock'] <= 5)<span class="badge badge-warning">{{ $row['stock'] }}</span>
                                @else{{ $row['stock'] }}@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Aucune vente sur la période.</td></tr>
                    @endforelse
                </tbody>
                @if($report['by_product']->isNotEmpty())
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td></td><td>Total produits</td>
                            <td class="text-right">{{ number_format($report['by_product']->sum('quantity'), 0, ',', ' ') }}</td>
                            <td></td><td></td>
                            <td class="text-right">{{ Money::format($report['by_product']->sum('revenue')) }}</td>
                            <td>100 %</td><td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div class="card-footer text-muted small">Le chiffre d'affaires par produit est calculé sur les prix des articles, hors frais de livraison, taxes et remises.</div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-users mr-1"></i> Meilleurs clients</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead><tr><th>Client</th><th>Téléphone</th><th class="text-right">Commandes</th><th class="text-right">Montant</th></tr></thead>
                        <tbody>
                            @forelse($report['top_customers'] as $c)
                                <tr>
                                    <td>{{ $c['name'] }} @unless($c['has_account'])<span class="badge badge-secondary">Sans compte</span>@endunless</td>
                                    <td>{{ $c['phone'] ?: '—' }}</td>
                                    <td class="text-right">{{ $c['orders'] }}</td>
                                    <td class="text-right">{{ Money::format($c['amount']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">—</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Ventes par ville</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead><tr><th>Ville</th><th class="text-right">Commandes</th><th class="text-right">Montant</th><th class="text-right">Part</th></tr></thead>
                        <tbody>
                            @forelse($report['by_city'] as $c)
                                <tr>
                                    <td>{{ $c['city'] }}</td>
                                    <td class="text-right">{{ $c['orders'] }}</td>
                                    <td class="text-right">{{ Money::format($c['amount']) }}</td>
                                    <td class="text-right">{{ number_format($c['share'], 1, ',', ' ') }} %</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">—</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-week mr-1"></i> Ventes par jour de la semaine</h3></div>
                <div class="card-body"><canvas id="chart-weekday" height="150"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-money-bill mr-1"></i> Statut des paiements</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead><tr><th>Paiement</th><th class="text-right">Commandes</th><th class="text-right">Montant</th></tr></thead>
                        <tbody>
                            @forelse($report['by_payment'] as $p)
                                <tr><td>{{ $p['label'] }}</td><td class="text-right">{{ $p['orders'] }}</td><td class="text-right">{{ Money::format($p['amount']) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">—</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;
    const money = v => Math.round(v).toLocaleString('fr-FR') + ' {{ config('shop.currency', 'FCFA') }}';
    const timeline = @json($report['timeline']['points']);

    new Chart(document.getElementById('chart-timeline'), {
        type: 'bar',
        data: {
            labels: timeline.map(p => p.label),
            datasets: [
                { type: 'line', label: 'Commandes', data: timeline.map(p => p.orders), yAxisID: 'orders', borderColor: '#E8833A', backgroundColor: 'transparent', pointRadius: 2, lineTension: 0.2 },
                { label: "Chiffre d'affaires", data: timeline.map(p => p.revenue), yAxisID: 'revenue', backgroundColor: 'rgba(27, 87, 120,0.75)' }
            ]
        },
        options: {
            tooltips: { mode: 'index', intersect: false, callbacks: { label: (t, d) => d.datasets[t.datasetIndex].label + ' : ' + (t.datasetIndex === 1 ? money(t.yLabel) : t.yLabel) } },
            scales: {
                yAxes: [
                    { id: 'revenue', position: 'left', ticks: { beginAtZero: true, callback: v => money(v) } },
                    { id: 'orders', position: 'right', gridLines: { drawOnChartArea: false }, ticks: { beginAtZero: true, precision: 0 } }
                ]
            }
        }
    });

    const statuses = @json($report['by_status']);
    const colors = { warning: '#F0A94B', info: '#3FB4E5', primary: '#1B5778', success: '#1F8A5B', danger: '#C0392B', secondary: '#8A929A' };
    new Chart(document.getElementById('chart-status'), {
        type: 'doughnut',
        data: {
            labels: statuses.map(s => s.label),
            datasets: [{ data: statuses.map(s => s.orders), backgroundColor: statuses.map(s => colors[s.color] || '#6c757d') }]
        },
        options: { legend: { position: 'bottom' } }
    });

    const weekdays = @json($report['by_weekday']);
    new Chart(document.getElementById('chart-weekday'), {
        type: 'bar',
        data: {
            labels: weekdays.map(d => d.label),
            datasets: [{ label: "Chiffre d'affaires", data: weekdays.map(d => d.amount), backgroundColor: 'rgba(27, 87, 120, 0.75)' }]
        },
        options: {
            legend: { display: false },
            tooltips: { callbacks: { label: t => money(t.yLabel) } },
            scales: { yAxes: [{ ticks: { beginAtZero: true, callback: v => money(v) } }] }
        }
    });
})();
</script>
@stop
