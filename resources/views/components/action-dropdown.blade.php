@props(['item', 'itemName'])

<div class="dropdown">
    <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
        <li>
            <button type="button" class="dropdown-item py-2 edit-item-btn" data-bs-toggle="modal" data-bs-target="#editItemGlobalModal" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}">
                <i class="bi bi-pencil text-primary me-2"></i>Edit {{ $itemName }}
            </button>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <button type="button" class="dropdown-item py-2 text-danger delete-item-btn" data-bs-toggle="modal" data-bs-target="#deleteItemGlobalModal" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}" data-count="{{ $item->documents_count ?? 0 }}">
                <i class="bi bi-trash me-2"></i>Hapus
            </button>
        </li>
    </ul>
</div>
