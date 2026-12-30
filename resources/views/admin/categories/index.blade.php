@extends('admin.layouts.app')

@section('title', 'Catégories')
@section('page_title', 'Catégories')
@section('page_subtitle', $total . ' catégorie' . ($total > 1 ? 's' : '') . '. Rangez-les comme sur les grands sites : une catégorie principale, puis des sous-catégories.')
@section('page_actions')
    <button type="button" class="btn btn-light" id="ctExpand"><i class="fas fa-up-right-and-down-left-from-center me-1"></i>Tout déplier</button>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nouvelle catégorie</a>
@endsection

@section('styles')
<style>
.ct-tree { list-style: none; margin: 0; padding: 0; }
.ct-tree .ct-tree { padding-left: 2.1rem; position: relative; }
.ct-tree .ct-tree::before { content: ""; position: absolute; left: 1.45rem; top: 0; bottom: 1.4rem; border-left: 2px solid #E3E9EE; }
.ct-row { display: flex; align-items: center; gap: .75rem; padding: .6rem .85rem; border-radius: 12px; margin: .2rem 0; transition: background .15s; position: relative; }
.ct-tree .ct-tree .ct-row::before { content: ""; position: absolute; left: -.65rem; top: 50%; width: .65rem; border-top: 2px solid #E3E9EE; }
.ct-row:hover { background: #F5F8FA; }
.ct-row.is-off { opacity: .6; }
.ct-toggle { width: 26px; height: 26px; border: 0; border-radius: 8px; background: transparent; color: var(--ad-steel); display: grid; place-items: center; transition: transform .25s var(--ad-ease), background .2s; flex-shrink: 0; }
.ct-toggle:hover { background: #E8EEF2; }
.ct-toggle[aria-expanded="false"] { transform: rotate(-90deg); }
.ct-toggle.is-leaf { visibility: hidden; }
.ct-icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: grid; place-items: center; background: rgba(27, 87, 120, .09); color: var(--ad-petrol); overflow: hidden; }
.ct-icon img { width: 100%; height: 100%; object-fit: cover; }
.ct-name { font-weight: 650; text-decoration: none; color: var(--ad-ink); }
.ct-name:hover { color: var(--ad-petrol); }
.ct-meta { font-size: .825rem; color: var(--ad-steel); }
.ct-actions { margin-left: auto; display: flex; gap: .25rem; opacity: .45; transition: opacity .2s; }
.ct-row:hover .ct-actions, .ct-row:focus-within .ct-actions { opacity: 1; }
.ct-children[hidden] { display: none; }
@media (hover: none) { .ct-actions { opacity: 1; } }
</style>
@endsection

@section('content')
<div class="ad-card">
    @if($tree->isEmpty())
        <div class="ad-empty">
            <i class="fas fa-sitemap d-block"></i>
            <p class="mb-1 fw-semibold">Pas encore de catégorie</p>
            <p class="mb-3">Commencez par les grandes familles (ex : Maison, Téléphonie, Beauté), puis ajoutez des sous-catégories dedans.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Créer la première catégorie</a>
        </div>
    @else
        <div class="ad-card__body">
            @include('admin.categories._tree', ['nodes' => $tree, 'depth' => 0])
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
(function () {
    document.querySelectorAll('.ct-toggle:not(.is-leaf)').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var open = btn.getAttribute('aria-expanded') !== 'true';
            btn.setAttribute('aria-expanded', open);
            document.getElementById(btn.getAttribute('aria-controls')).hidden = !open;
        });
    });
    var all = document.getElementById('ctExpand'), expanded = false;
    if (all) all.addEventListener('click', function () {
        expanded = !expanded;
        document.querySelectorAll('.ct-toggle:not(.is-leaf)').forEach(function (btn) {
            btn.setAttribute('aria-expanded', expanded);
            document.getElementById(btn.getAttribute('aria-controls')).hidden = !expanded;
        });
        all.innerHTML = expanded ? '<i class="fas fa-down-left-and-up-right-to-center me-1"></i>Tout replier' : '<i class="fas fa-up-right-and-down-left-from-center me-1"></i>Tout déplier';
    });
})();
</script>
@endsection
