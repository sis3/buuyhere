<ul class="ct-tree" role="{{ $depth === 0 ? 'tree' : 'group' }}">
    @foreach($nodes as $node)
        @php $hasChildren = $node->children->isNotEmpty(); @endphp
        <li role="treeitem" @if($hasChildren) aria-expanded="{{ $depth === 0 ? 'true' : 'false' }}" @endif>
            <div class="ct-row {{ $node->is_active ? '' : 'is-off' }}">
                <button type="button" class="ct-toggle {{ $hasChildren ? '' : 'is-leaf' }}" aria-expanded="{{ $depth === 0 ? 'true' : 'false' }}" aria-controls="ct{{ $node->id }}" aria-label="Afficher les sous-catégories de {{ $node->name }}"><i class="fas fa-chevron-down"></i></button>
                <span class="ct-icon">
                    @if($node->image_url)<img src="{{ $node->image_url }}" alt="">@else<i class="fas {{ $node->icon_class }}"></i>@endif
                </span>
                <div style="min-width:0">
                    <a href="{{ route('admin.categories.edit', $node) }}" class="ct-name">{{ $node->name }}</a>
                    @if($node->is_featured)<span class="ad-pill ad-pill--info ms-1">Accueil</span>@endif
                    @unless($node->is_active)<span class="ad-pill ad-pill--muted ms-1">Masquée</span>@endunless
                    <div class="ct-meta">
                        {{ $node->products_count }} produit{{ $node->products_count > 1 ? 's' : '' }}
                        @if($hasChildren) · {{ $node->children->count() }} sous-catégorie{{ $node->children->count() > 1 ? 's' : '' }}@endif
                    </div>
                </div>
                <div class="ct-actions">
                    @unless($loop->first)
                        <form method="POST" action="{{ route('admin.categories.move', $node) }}">@csrf<input type="hidden" name="direction" value="up"><button class="btn btn-light btn-icon btn-sm" title="Monter" aria-label="Monter {{ $node->name }}"><i class="fas fa-arrow-up"></i></button></form>
                    @endunless
                    @unless($loop->last)
                        <form method="POST" action="{{ route('admin.categories.move', $node) }}">@csrf<input type="hidden" name="direction" value="down"><button class="btn btn-light btn-icon btn-sm" title="Descendre" aria-label="Descendre {{ $node->name }}"><i class="fas fa-arrow-down"></i></button></form>
                    @endunless
                    <a href="{{ route('admin.categories.create', ['parent' => $node->id]) }}" class="btn btn-light btn-sm" title="Ajouter une sous-catégorie"><i class="fas fa-plus me-1"></i>Sous-catégorie</a>
                    <a href="{{ route('admin.products.index', ['category' => $node->id]) }}" class="btn btn-light btn-icon btn-sm" title="Voir les produits" aria-label="Produits de {{ $node->name }}"><i class="fas fa-box"></i></a>
                    <form method="POST" action="{{ route('admin.categories.toggle', $node) }}">@csrf<button class="btn btn-light btn-icon btn-sm" title="{{ $node->is_active ? 'Masquer du site' : 'Afficher sur le site' }}" aria-label="Visibilité"><i class="fas {{ $node->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i></button></form>
                    <a href="{{ route('admin.categories.edit', $node) }}" class="btn btn-light btn-icon btn-sm" title="Modifier" aria-label="Modifier {{ $node->name }}"><i class="fas fa-pen"></i></a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $node) }}" data-confirm="Supprimer « {{ $node->name }} » ? Ses produits restent en ligne, ses sous-catégories remontent d'un niveau.">@csrf @method('DELETE')<button class="btn btn-light btn-icon btn-sm text-danger" title="Supprimer" aria-label="Supprimer {{ $node->name }}"><i class="fas fa-trash"></i></button></form>
                </div>
            </div>
            @if($hasChildren)
                <div class="ct-children" id="ct{{ $node->id }}" @if($depth > 0) hidden @endif>
                    @include('admin.categories._tree', ['nodes' => $node->children, 'depth' => $depth + 1])
                </div>
            @endif
        </li>
    @endforeach
</ul>
