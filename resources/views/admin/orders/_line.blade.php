{{-- Une ligne d'article du formulaire de commande. Variables : $index, $line, $products --}}
<tr>
    <td>
        <select name="items[{{ $index }}][product_id]" class="form-control form-control-sm js-product" required>
            <option value="">— Choisir un produit —</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}" data-price="{{ (float) $p->price }}" data-stock="{{ $p->quantity }}"
                    {{ (string) ($line['product_id'] ?? '') === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->name }}{{ $p->sku ? ' (' . $p->sku . ')' : '' }} — {{ \App\Support\Money::format($p->price) }}
                </option>
            @endforeach
        </select>
        <small class="text-muted js-stock"></small>
    </td>
    <td>
        <input type="number" name="items[{{ $index }}][quantity]" class="form-control form-control-sm js-qty" min="1" step="1" value="{{ $line['quantity'] ?? 1 }}" required>
    </td>
    <td>
        <input type="number" name="items[{{ $index }}][price]" class="form-control form-control-sm js-price" min="0" step="1" value="{{ isset($line['price']) && $line['price'] !== '' && $line['price'] !== null ? (float) $line['price'] : '' }}" title="Laisser vide pour le prix catalogue">
    </td>
    <td class="text-right align-middle js-line-total">—</td>
    <td class="align-middle">
        <button type="button" class="btn btn-sm btn-outline-danger js-remove" title="Retirer"><i class="fas fa-times"></i></button>
    </td>
</tr>
