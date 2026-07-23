@props(['itemName', 'routePrefix'])

{{-- Global Edit Modal --}}
<div class="modal fade" id="editItemGlobalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4 px-4">
                <div class="mb-3">
                    <i class="bi bi-pencil-square text-primary fs-1"></i>
                </div>
                <h5 class="mb-2 fw-bold">Edit {{ $itemName }}</h5>
                <p class="text-muted mb-4">Perbarui nama {{ $itemName }} di bawah ini.</p>
                <form id="editItemForm" action="" method="POST" class="text-start">
                    @csrf
                    @method ('PUT')
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama {{ $itemName }}</label>
                        <input type="text" name="nama" id="editItemNama" class="form-control" required />
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Global Delete Modal --}}
<div class="modal fade" id="deleteItemGlobalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4 px-3">
                <div class="mb-3" id="deleteItemIcon"></div>
                <h5 class="mb-2 fw-bold">Hapus {{ $itemName }}?</h5>
                
                <div id="deleteItemCantMsg" class="d-none">
                    <p class="text-muted mb-4">{{ $itemName }} <strong id="deleteItemCantNama"></strong> sedang digunakan oleh <span id="deleteItemCount"></span> dokumen. Anda tidak dapat menghapus {{ $itemName }} ini.</p>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-light px-4 w-100" data-bs-dismiss="modal">Mengerti</button>
                    </div>
                </div>

                <div id="deleteItemCanMsg" class="d-none">
                    <p class="text-muted mb-4">Anda yakin ingin menghapus {{ $itemName }} <strong id="deleteItemCanNama"></strong> secara permanen?</p>
                    <form id="deleteItemForm" action="" method="POST">
                        @csrf
                        @method ('DELETE')
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4 px-4">
                <div class="mb-3">
                    <i class="bi bi-plus-circle text-primary fs-1"></i>
                </div>
                <h5 class="mb-2 fw-bold">Tambah {{ $itemName }} Baru</h5>
                <p class="text-muted mb-4">Silakan masukkan nama {{ $itemName }} yang baru di bawah ini.</p>
                <form action="{{ route($routePrefix . '.store') }}" method="POST" class="text-start">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama {{ $itemName }}</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama {{ $itemName }}" />
                    </div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const routePrefix = '{{ $routePrefix }}';
        
        // Edit Item
        const editButtons = document.querySelectorAll('.edit-item-btn');
        const editForm = document.getElementById('editItemForm');
        const editNama = document.getElementById('editItemNama');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                
                editForm.action = `/admin/${routePrefix}/${id}`;
                editNama.value = nama;
            });
        });

        // Delete Item
        const deleteButtons = document.querySelectorAll('.delete-item-btn');
        const deleteForm = document.getElementById('deleteItemForm');
        const iconDiv = document.getElementById('deleteItemIcon');
        const cantMsg = document.getElementById('deleteItemCantMsg');
        const canMsg = document.getElementById('deleteItemCanMsg');
        const cantNama = document.getElementById('deleteItemCantNama');
        const canNama = document.getElementById('deleteItemCanNama');
        const countSpan = document.getElementById('deleteItemCount');

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const count = parseInt(this.getAttribute('data-count'));
                
                if (count > 0) {
                    iconDiv.innerHTML = '<i class="bi bi-exclamation-triangle text-warning fs-1"></i>';
                    cantMsg.classList.remove('d-none');
                    canMsg.classList.add('d-none');
                    cantNama.textContent = nama;
                    countSpan.textContent = count;
                } else {
                    iconDiv.innerHTML = '<i class="bi bi-trash text-danger fs-1"></i>';
                    cantMsg.classList.add('d-none');
                    canMsg.classList.remove('d-none');
                    canNama.textContent = nama;
                    deleteForm.action = `/admin/${routePrefix}/${id}`;
                }
            });
        });
    });
</script>
@endpush
