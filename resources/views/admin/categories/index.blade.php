@extends ('layouts.app')

@section ('title', 'Manajemen Kategori — ArsiPSR')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manajemen Kategori</h4>
        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addItemModal"
        >
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </button>
    </div>

    <x-admin-table :items="$categories" itemName="Kategori" />

    <x-admin.crud-modals itemName="Kategori" routePrefix="categories" />
@endsection
