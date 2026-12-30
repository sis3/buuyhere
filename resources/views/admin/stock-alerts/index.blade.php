@extends('admin.layouts.app')

@section('title', 'Alertes de disponibilité')
@section('page_title', 'Alertes de disponibilité')
@section('page_subtitle', 'Les clients qui veulent être prévenus quand un produit est de nouveau en vente. Les emails partent tout seuls ; les WhatsApp s\'envoient d\'un clic.')

@section('styles')
<style>
.sa-wanted { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: .75rem; }
.sa-wanted__item { display: flex; gap: .75rem; align-items: center; padding: .75rem; border: 1px solid var(--ad-line); border-radius: 12px; background: #fff; }
.sa-wanted__item .name { font-weight: 650; font-size: .925rem; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sa-steps { display: flex; gap: .4rem; flex-wrap: wrap; }
.sa-step { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; padding: .2rem .55rem; border-radius: 999px; background: #EEF2F5; color: #4A535C; }
.sa-step.done { background: #E6F4EC; color: #17633F; }
.sa-step.todo { background: #FDEBDD; color: #8A4A12; }
.sa-row-new { animation: sa-glow 1.6s ease-out; }
@keyframes sa-glow { from { background: #FFF6E8; } }
</style>
@endsection

@section('content')
<div class="ad-stats" style="grid-template-columns: repeat(3, 1fr)">
    <a href="{{ route('admin.stock-alerts.index', ['filter' => 'whatsapp']) }}" class="ad-stat {{ $counts['whatsapp'] ? 'ad-stat--alert' : '' }}">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fab fa-whatsapp"></i></span>WhatsApp à envoyer</span>
        <div class="ad-stat__value">{{ $counts['whatsapp'] }}</div>
        <span class="ad-stat__hint">Produit disponible, client pas encore prévenu</span>
    </a>
    <a href="{{ route('admin.stock-alerts.index', ['filter' => 'waiting']) }}" class="ad-stat">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-hourglass-half"></i></span>En attente</span>
        <div class="ad-stat__value">{{ $counts['pending'] }}</div>
        <span class="ad-stat__hint">Demandes ouvertes, tous produits</span>
    </a>
    <a href="{{ route('admin.stock-alerts.index', ['filter' => 'notified']) }}" class="ad-stat">
        <span class="ad-stat__label"><span class="ad-stat__icon"><i class="fas fa-circle-check"></i></span>Clients prévenus</span>
        <div class="ad-stat__value">{{ $counts['notified'] }}</div>
        <span class="ad-stat__hint">Depuis le début</span>
    </a>
</div>

@if($mostWanted->isNotEmpty())
    <div class="ad-card mb-3">
        <div class="ad-card__head"><h2><i class="fas fa-fire"></i>Produits les plus attendus</h2><span class="small ad-muted">Remettez-les en stock en priorité</span></div>
        <div class="ad-card__body sa-wanted">
            @foreach($mostWanted as $product)
                <div class="sa-wanted__item">
                    <img src="{{ $product->image_url }}" alt="" class="ad-thumb">
                    <div style="min-width:0" class="flex-grow-1">
                        <a href="{{ route('admin.products.edit', $product) }}" class="name text-decoration-none">{{ $product->name }}</a>
                        <span class="small ad-muted">{{ $product->pending_stock_alerts_count }} personne{{ $product->pending_stock_alerts_count > 1 ? 's' : '' }} · {{ $product->is_purchasable ? 'disponible' : ($product->is_coming_soon ? 'arrive bientôt' : 'épuisé') }}</span>
                    </div>
                    @if($product->is_purchasable)
                        <form method="POST" action="{{ route('admin.stock-alerts.notify-product', $product) }}">@csrf<button class="btn btn-sm btn-primary" title="Envoyer les emails maintenant">Prévenir</button></form>
                    @else
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-light" title="Mettre du stock">Stock</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="ad-card">
    <div class="ad-card__head flex-wrap">
        <div class="ad-tabs">
            @foreach($filters as $key => $label)
                <a href="{{ route('admin.stock-alerts.index', array_filter(['filter' => $key, 'product' => request('product')])) }}" class="ad-tab {{ $filter === $key ? 'is-active' : '' }}">
                    {{ $label }}@if($key === 'whatsapp' && $counts['whatsapp'])<span class="ad-count">{{ $counts['whatsapp'] }}</span>@endif
                </a>
            @endforeach
        </div>
        <form method="GET" class="ad-search d-flex" style="background:var(--ad-paper);width:min(280px,100%)">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <i class="fas fa-magnifying-glass"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, email, téléphone, produit" aria-label="Rechercher">
        </form>
    </div>
    @if(request('product'))
        <div class="px-3 pt-3"><span class="ad-pill ad-pill--info">Filtré sur un produit</span> <a href="{{ route('admin.stock-alerts.index', ['filter' => $filter]) }}" class="small ms-1">Voir tous les produits</a></div>
    @endif

    @if($alerts->isEmpty())
        <div class="ad-empty">
            <i class="fas fa-bell-slash d-block"></i>
            @if($filter === 'whatsapp')
                Aucun WhatsApp à envoyer. Quand un produit attendu revient en stock, les personnes à prévenir apparaissent ici.
            @else
                Aucune demande dans cette liste.
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="ad-table">
                <thead><tr><th>Client</th><th>Produit</th><th>Prévenir par</th><th>Suivi</th><th>Demandé</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach($alerts as $alert)
                    @php $product = $alert->product; @endphp
                    <tr>
                        <td>
                            <span class="fw-semibold">{{ $alert->name ?: 'Sans nom' }}</span>
                            @if($alert->email)<div class="small"><a href="mailto:{{ $alert->email }}" class="text-decoration-none">{{ $alert->email }}</a></div>@endif
                            @if($alert->phone)<div class="small ad-muted">+{{ $alert->phone }}</div>@endif
                        </td>
                        <td>
                            @if($product)
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->image_url }}" alt="" class="ad-thumb" style="width:38px;height:38px">
                                    <div style="min-width:0">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="text-decoration-none fw-semibold d-block text-truncate" style="max-width:220px">{{ $product->name }}</a>
                                        @if($product->is_purchasable)
                                            <span class="ad-pill ad-pill--ok">Disponible</span>
                                        @elseif($product->is_coming_soon)
                                            <span class="ad-pill ad-pill--info">Arrive bientôt</span>
                                        @else
                                            <span class="ad-pill ad-pill--danger">Épuisé</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td class="text-nowrap"><span class="small">{{ $alert->channel_label }}</span></td>
                        <td>
                            <div class="sa-steps">
                                @if($alert->status === 'cancelled')
                                    <span class="sa-step">Désinscrit</span>
                                @else
                                    @if($alert->wantsEmail())
                                        <span class="sa-step {{ $alert->email_sent_at ? 'done' : '' }}" title="{{ $alert->email_sent_at ? 'Envoyé le ' . $alert->email_sent_at->format('d/m/Y à H:i') : 'Partira automatiquement' }}"><i class="fas fa-envelope"></i>{{ $alert->email_sent_at ? 'Envoyé' : 'Auto' }}</span>
                                    @endif
                                    @if($alert->wantsWhatsapp())
                                        <span class="sa-step {{ $alert->whatsapp_sent_at ? 'done' : ($product && $product->is_purchasable ? 'todo' : '') }}"><i class="fab fa-whatsapp"></i>{{ $alert->whatsapp_sent_at ? 'Envoyé' : ($product && $product->is_purchasable ? 'À envoyer' : 'En attente') }}</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="small ad-muted text-nowrap">{{ $alert->created_at->diffForHumans() }}</td>
                        <td class="text-end text-nowrap">
                            @if($alert->wantsWhatsapp() && $alert->status !== 'cancelled')
                                <form method="POST" action="{{ route('admin.stock-alerts.whatsapp', $alert) }}" target="_blank" class="d-inline" data-wa>
                                    @csrf
                                    <button class="btn btn-sm {{ $alert->whatsappDue() && $product?->is_purchasable ? 'btn-whatsapp' : 'btn-light' }}" title="Ouvre WhatsApp avec le message et le lien du produit">
                                        <i class="fab fa-whatsapp me-1"></i>{{ $alert->whatsapp_sent_at ? 'Renvoyer' : 'Envoyer' }}
                                    </button>
                                </form>
                            @endif
                            @if($alert->email && $alert->status !== 'cancelled' && $product?->is_purchasable)
                                <form method="POST" action="{{ route('admin.stock-alerts.email', $alert) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-light" title="Envoyer l'email maintenant"><i class="fas fa-envelope me-1"></i>{{ $alert->email_sent_at ? 'Renvoyer' : 'Email' }}</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.stock-alerts.destroy', $alert) }}" class="d-inline" data-confirm="Supprimer cette demande ?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light btn-icon text-danger" title="Supprimer" aria-label="Supprimer la demande"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($alerts->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">{{ $alerts->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
</div>
@endsection

@section('scripts')
<script>
// Après l'ouverture de WhatsApp dans un nouvel onglet, on recharge la liste pour mettre à jour le suivi
document.querySelectorAll('form[data-wa]').forEach(function (f) {
    f.addEventListener('submit', function () { setTimeout(function () { location.reload(); }, 1200); });
});
</script>
@endsection
