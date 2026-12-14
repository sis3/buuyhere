@php
    use App\Support\Money;
    $k = $report['kpis'];
    $cmp = $report['comparison'];
    $p = $report['period'];
    $shopName = $shop['name'] ?? 'buyhere';
    $points = collect($report['timeline']['points']);
    // Sur une longue période par jour, on n'affiche que les jours avec des ventes
    $timelineRows = $points->count() > 31 ? $points->where('orders', '>', 0)->values() : $points;
    $maxRevenue = max(1, $points->max('revenue'));
    $maxWeekday = max(1, collect($report['by_weekday'])->max('amount'));
    $pct = fn ($v) => $v === null ? '—' : (($v >= 0 ? '+' : '−') . number_format(abs($v), 1, ',', ' ') . ' %');
    $num = fn ($v) => number_format($v, 0, ',', ' ');
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapport des ventes</title>
    <style>
        @page { margin: 30px 32px 45px; }
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 10px; color: #1f2a37; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        .muted { color: #6b7280; }
        .brand { font-size: 22px; font-weight: bold; color: #1B5778; }
        .logo { max-height: 55px; max-width: 200px; }
        .title { font-size: 18px; font-weight: bold; text-align: right; }
        .meta { text-align: right; line-height: 1.6; }
        h2 { font-size: 12px; color: #1B5778; text-transform: uppercase; letter-spacing: .5px; margin: 18px 0 6px; border-bottom: 2px solid #1B5778; padding-bottom: 3px; }
        .kpi td { width: 25%; padding: 4px; }
        .kpi .box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 10px; }
        .kpi .label { font-size: 8px; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; }
        .kpi .value { font-size: 14px; font-weight: bold; margin-top: 2px; }
        .kpi .sub { font-size: 8px; color: #6b7280; margin-top: 2px; }
        .up { color: #059669; } .down { color: #dc2626; }
        .data th { background: #1B5778; color: #fff; font-size: 8.5px; text-transform: uppercase; padding: 6px 5px; text-align: left; }
        .data td { padding: 5px; border-bottom: 1px solid #e5e7eb; }
        .data tr:nth-child(even) td { background: #f8fafb; }
        .data tfoot td { font-weight: bold; border-top: 2px solid #1B5778; background: #fff; }
        .right, .data th.right { text-align: right; } .center { text-align: center; }
        .data td.right { white-space: nowrap; }
        .bar-bg { background: #e5f6f7; height: 8px; width: 100%; }
        .bar { background: #1B5778; height: 8px; }
        .bar.green { background: #10b981; }
        .two td.col { width: 50%; vertical-align: top; }
        .two td.col:first-child { padding-right: 8px; } .two td.col:last-child { padding-left: 8px; }
        .note { font-size: 8.5px; color: #6b7280; margin-top: 4px; }
        .footer { position: fixed; bottom: -28px; left: 0; right: 0; font-size: 8px; color: #9ca3af; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

<div class="footer">
    <table><tr>
        <td>{{ $shopName }} — Rapport des ventes du {{ $p['from']->format('d/m/Y') }} au {{ $p['to']->format('d/m/Y') }}</td>
        <td class="right">Généré le {{ $report['generated_at']->format('d/m/Y à H:i') }}</td>
    </tr></table>
</div>

{{-- ===================== En-tête ===================== --}}
<table>
    <tr>
        <td style="width:55%; vertical-align:top;">
            @if($logo)
                <img src="{{ $logo }}" class="logo" alt="{{ $shopName }}">
            @else
                <div class="brand">{{ strtoupper($shopName) }}</div>
            @endif
            <div class="muted" style="margin-top:3px; line-height:1.5;">
                @if(!empty($shop['address'])){{ $shop['address'] }}<br>@endif
                @if(!empty($shop['phone']))Tél. : {{ $shop['phone'] }}@endif
            </div>
        </td>
        <td style="width:45%; vertical-align:top;">
            <div class="title">RAPPORT DES VENTES</div>
            <div class="meta">
                Période : <strong>{{ $p['from']->format('d/m/Y') }} → {{ $p['to']->format('d/m/Y') }}</strong> ({{ $p['days'] }} j)<br>
                Commandes : {{ $p['scope_label'] }}<br>
                Comparaison : {{ $cmp['from']->format('d/m/Y') }} → {{ $cmp['to']->format('d/m/Y') }}
            </div>
        </td>
    </tr>
</table>

{{-- ===================== Indicateurs ===================== --}}
<h2>Synthèse</h2>
<table class="kpi">
    <tr>
        <td><div class="box">
            <div class="label">Chiffre d'affaires</div>
            <div class="value">{{ Money::format($k['revenue']) }}</div>
            <div class="sub"><span class="{{ ($cmp['revenue_change'] ?? 0) >= 0 ? 'up' : 'down' }}">{{ $pct($cmp['revenue_change']) }}</span> vs {{ Money::format($cmp['revenue']) }}</div>
        </div></td>
        <td><div class="box">
            <div class="label">Commandes</div>
            <div class="value">{{ $num($k['orders']) }}</div>
            <div class="sub"><span class="{{ ($cmp['orders_change'] ?? 0) >= 0 ? 'up' : 'down' }}">{{ $pct($cmp['orders_change']) }}</span> vs {{ $num($cmp['orders']) }}</div>
        </div></td>
        <td><div class="box">
            <div class="label">Panier moyen</div>
            <div class="value">{{ Money::format($k['average_basket']) }}</div>
            <div class="sub">{{ $num($k['customers']) }} client(s) distinct(s)</div>
        </div></td>
        <td><div class="box">
            <div class="label">Articles vendus</div>
            <div class="value">{{ $num($k['units']) }}</div>
            <div class="sub">{{ $report['by_product']->count() }} produit(s) différent(s)</div>
        </div></td>
    </tr>
    <tr>
        <td><div class="box">
            <div class="label">Encaissé (payé)</div>
            <div class="value" style="font-size:12px">{{ Money::format($k['paid_revenue']) }}</div>
        </div></td>
        <td><div class="box">
            <div class="label">Reste à encaisser</div>
            <div class="value" style="font-size:12px">{{ Money::format($k['unpaid_revenue']) }}</div>
        </div></td>
        <td><div class="box">
            <div class="label">Livraison / Remises</div>
            <div class="value" style="font-size:12px">{{ Money::format($k['shipping']) }} / {{ Money::format($k['discounts']) }}</div>
        </div></td>
        <td><div class="box">
            <div class="label">Commandes annulées</div>
            <div class="value" style="font-size:12px">{{ $num($k['cancelled_count']) }} · {{ Money::format($k['cancelled_amount']) }}</div>
        </div></td>
    </tr>
</table>

{{-- ===================== Ventes par produit ===================== --}}
<h2>Ventes par produit</h2>
<table class="data">
    <thead>
        <tr>
            <th style="width:4%">#</th><th style="width:30%">Produit</th><th class="right">Qté</th><th class="right">Cmd.</th>
            <th class="right">Prix moyen</th><th class="right">CA</th><th style="width:16%">Part du CA</th><th class="right">Stock</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report['by_product'] as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $row['name'] }}</strong>@if($row['sku'])<br><span class="muted">{{ $row['sku'] }}</span>@endif</td>
                <td class="right">{{ $num($row['quantity']) }}</td>
                <td class="right">{{ $row['orders'] }}</td>
                <td class="right">{{ Money::format($row['average_price']) }}</td>
                <td class="right"><strong>{{ Money::format($row['revenue']) }}</strong></td>
                <td>
                    <div class="bar-bg"><div class="bar green" style="width: {{ max(1, round($row['share'])) }}%"></div></div>
                    {{ number_format($row['share'], 1, ',', ' ') }} %
                </td>
                <td class="right">{{ $row['stock'] === null ? '—' : ($row['stock'] <= 0 ? 'Rupture' : $row['stock']) }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="center muted">Aucune vente sur la période.</td></tr>
        @endforelse
    </tbody>
    @if($report['by_product']->isNotEmpty())
        <tfoot>
            <tr>
                <td></td><td>Total</td>
                <td class="right">{{ $num($report['by_product']->sum('quantity')) }}</td>
                <td></td><td></td>
                <td class="right">{{ Money::format($report['by_product']->sum('revenue')) }}</td>
                <td>100 %</td><td></td>
            </tr>
        </tfoot>
    @endif
</table>
<div class="note">CA par produit = prix des articles × quantités, hors frais de livraison, taxes et remises.</div>

{{-- ===================== Évolution ===================== --}}
<h2>Évolution des ventes ({{ $report['timeline']['unit'] === 'month' ? 'par mois' : 'par jour' }})</h2>
<table class="data">
    <thead>
        <tr><th style="width:14%">{{ $report['timeline']['unit'] === 'month' ? 'Mois' : 'Jour' }}</th><th class="right" style="width:10%">Cmd.</th><th class="right" style="width:10%">Articles</th><th class="right" style="width:18%">CA</th><th>&nbsp;</th></tr>
    </thead>
    <tbody>
        @forelse($timelineRows as $pt)
            <tr>
                <td>{{ $pt['label'] }}</td>
                <td class="right">{{ $pt['orders'] }}</td>
                <td class="right">{{ $num($pt['units']) }}</td>
                <td class="right">{{ Money::format($pt['revenue']) }}</td>
                <td><div class="bar-bg"><div class="bar" style="width: {{ $pt['revenue'] > 0 ? max(1, round($pt['revenue'] / $maxRevenue * 100)) : 0 }}%"></div></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="center muted">Aucune vente sur la période.</td></tr>
        @endforelse
    </tbody>
</table>
@if($timelineRows->count() < $points->count())
    <div class="note">Seuls les jours avec au moins une commande sont listés.</div>
@endif

{{-- ===================== Clients / villes ===================== --}}
<table class="two" style="margin-top:4px;">
    <tr>
        <td class="col">
            <h2>Meilleurs clients</h2>
            <table class="data">
                <thead><tr><th>Client</th><th class="right">Cmd.</th><th class="right">Montant</th></tr></thead>
                <tbody>
                    @forelse($report['top_customers'] as $c)
                        <tr>
                            <td>{{ $c['name'] }}@if($c['phone'])<br><span class="muted">{{ $c['phone'] }}</span>@endif</td>
                            <td class="right">{{ $c['orders'] }}</td>
                            <td class="right">{{ Money::format($c['amount']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="center muted">—</td></tr>
                    @endforelse
                </tbody>
            </table>
        </td>
        <td class="col">
            <h2>Ventes par ville</h2>
            <table class="data">
                <thead><tr><th>Ville</th><th class="right">Cmd.</th><th class="right">Montant</th><th class="right">Part</th></tr></thead>
                <tbody>
                    @forelse($report['by_city'] as $c)
                        <tr>
                            <td>{{ $c['city'] }}</td>
                            <td class="right">{{ $c['orders'] }}</td>
                            <td class="right">{{ Money::format($c['amount']) }}</td>
                            <td class="right">{{ number_format($c['share'], 1, ',', ' ') }} %</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="center muted">—</td></tr>
                    @endforelse
                </tbody>
            </table>
        </td>
    </tr>
</table>

{{-- ===================== Statuts / paiements / jours ===================== --}}
<table class="two">
    <tr>
        <td class="col">
            <h2>Commandes par statut</h2>
            <table class="data">
                <thead><tr><th>Statut</th><th class="right">Cmd.</th><th class="right">Montant</th></tr></thead>
                <tbody>
                    @forelse($report['by_status'] as $s)
                        <tr><td>{{ $s['label'] }}</td><td class="right">{{ $s['orders'] }}</td><td class="right">{{ Money::format($s['amount']) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="center muted">—</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="note">Toutes les commandes de la période, annulées comprises.</div>

            <h2>Statut des paiements</h2>
            <table class="data">
                <thead><tr><th>Paiement</th><th class="right">Cmd.</th><th class="right">Montant</th></tr></thead>
                <tbody>
                    @forelse($report['by_payment'] as $pm)
                        <tr><td>{{ $pm['label'] }}</td><td class="right">{{ $pm['orders'] }}</td><td class="right">{{ Money::format($pm['amount']) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="center muted">—</td></tr>
                    @endforelse
                </tbody>
            </table>
        </td>
        <td class="col">
            <h2>Par jour de la semaine</h2>
            <table class="data">
                <thead><tr><th>Jour</th><th class="right">Cmd.</th><th class="right">CA</th><th style="width:30%">&nbsp;</th></tr></thead>
                <tbody>
                    @foreach($report['by_weekday'] as $d)
                        <tr>
                            <td>{{ $d['label'] }}</td>
                            <td class="right">{{ $d['orders'] }}</td>
                            <td class="right">{{ Money::format($d['amount']) }}</td>
                            <td><div class="bar-bg"><div class="bar" style="width: {{ $d['amount'] > 0 ? max(1, round($d['amount'] / $maxWeekday * 100)) : 0 }}%"></div></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
