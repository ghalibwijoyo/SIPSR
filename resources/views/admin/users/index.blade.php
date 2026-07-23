@extends ('layouts.app')

@section ('title', 'Manajemen Pengguna — ArsiPSR')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manajemen Pengguna</h4>
        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addUserModal"
        >
            <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </button>
    </div>

    {{-- Flash message for reset password --}}
    @if (session('new_password_info'))
        <div
            class="alert alert-success alert-dismissible fade show shadow-sm"
            role="alert"
        >
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-3 fs-3 text-success"></i>
                <div>
                    <strong
                        >Berhasil mereset password untuk {{ session('new_password_info')['nama_lengkap'] }}!</strong
                    ><br />
                    Password baru:
                    <code
                        class="fs-6 px-2 py-1 bg-white border text-dark rounded user-select-all"
                        id="newPasswordText"
                        >{{ session('new_password_info')['password'] }}</code
                    >
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-success ms-2"
                        onclick="copyPassword()"
                    >
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
            </div>
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="min-height: 400px;">
                <table
                    class="table table-hover table-striped align-middle mb-0"
                 style="min-width: 1000px;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th class="px-4 py-3">Nama Lengkap</th>
                            <th class="px-4 py-3">NIK</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-end text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 fw-medium">
                                    {{ $user->nama_lengkap }}
                                </td>
                                <td class="px-4 py-3">{{ $user->nik }}</td>
                                <td class="px-4 py-3">
                                    @if ($user->role === 'ADMIN')
                                        <span class="badge bg-danger"
                                            >ADMIN</span
                                        >
                                    @else
                                        <span class="badge bg-primary"
                                            >STAFF</span
                                        >
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($user->is_active)
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"
                                            >Aktif</span
                                        >
                                    @else
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"
                                            >Nonaktif</span
                                        >
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <button type="button" class="dropdown-item py-2 edit-user-btn" data-bs-toggle="modal" data-bs-target="#editUserGlobalModal" data-id="{{ $user->id }}" data-nik="{{ $user->nik }}" data-nama="{{ $user->nama_lengkap }}" data-role="{{ $user->role }}" data-active="{{ $user->is_active ? 1 : 0 }}">
                                                    <i class="bi bi-pencil text-primary me-2"></i>Edit Pengguna
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="dropdown-item py-2 reset-password-btn" data-bs-toggle="modal" data-bs-target="#resetPasswordGlobalModal" data-id="{{ $user->id }}" data-nik="{{ $user->nik }}" data-nama="{{ $user->nama_lengkap }}">
                                                    <i class="bi bi-key text-warning me-2"></i>Reset Password
                                                </button>
                                            </li>
                                            @if (auth()->user()->id !== $user->id)
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 {{ $user->is_active ? 'text-danger' : 'text-success' }} toggle-status-btn" data-bs-toggle="modal" data-bs-target="#toggleStatusGlobalModal" data-id="{{ $user->id }}" data-nik="{{ $user->nik }}" data-nama="{{ $user->nama_lengkap }}" data-active="{{ $user->is_active ? 1 : 0 }}">
                                                        <i class="bi {{ $user->is_active ? 'bi-x-circle' : 'bi-check-circle' }} me-2"></i>{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 text-danger delete-user-btn" data-bs-toggle="modal" data-bs-target="#deleteUserGlobalModal" data-id="{{ $user->id }}" data-nik="{{ $user->nik }}" data-nama="{{ $user->nama_lengkap }}">
                                                        <i class="bi bi-trash me-2"></i>Hapus
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td
                                    colspan="5"
                                    class="text-center py-4 text-muted"
                                >
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div
                    class="card-footer bg-white border-top py-3 d-flex justify-content-center align-items-center w-100"
                >
                    {{ $users->links('vendor.pagination.bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Global Edit User Modal --}}
    <div class="modal fade" id="editUserGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4 px-4">
                    <div class="mb-3">
                        <i class="bi bi-pencil-square text-primary fs-1"></i>
                    </div>
                    <h5 class="mb-2 fw-bold">Edit Pengguna</h5>
                    <p class="text-muted mb-4">Perbarui data pengguna di bawah ini.</p>
                    <form id="editUserForm" action="" method="POST" class="text-start">
                        @csrf
                        @method ('PUT')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK</label>
                            <input type="text" name="nik" id="editUserNik" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="editUserNama" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" id="editUserRole" class="form-select" required>
                                <option value="STAFF">STAFF</option>
                                <option value="ADMIN">ADMIN</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="is_active" id="editUserActive" class="form-select" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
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

    {{-- Global Reset Password Modal --}}
    <div class="modal fade" id="resetPasswordGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4 px-4">
                    <div class="mb-3">
                        <i class="bi bi-key text-warning fs-1"></i>
                    </div>
                    <h5 class="mb-2 fw-bold">Reset Password</h5>
                    <p class="text-muted mb-4">Mereset password untuk <strong id="resetPasswordNama"></strong>.</p>
                    <form id="resetPasswordForm" action="" method="POST" class="text-start">
                        @csrf
                        @method ('PATCH')
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="new_password" class="form-control toggle-password" required minlength="8" />
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning px-4">Reset Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Global Toggle Status Modal --}}
    <div class="modal fade" id="toggleStatusGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4 px-3">
                    <div class="mb-3" id="toggleStatusIcon"></div>
                    <h5 class="mb-2 fw-bold">Konfirmasi</h5>
                    <p class="text-muted mb-4">Anda yakin ingin <span id="toggleStatusActionText"></span> pengguna <strong id="toggleStatusNama"></strong>?</p>
                    <form id="toggleStatusForm" action="" method="POST">
                        @csrf
                        @method ('PATCH')
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="toggleStatusBtn" class="btn px-4">Ya, Lanjutkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Global Delete User Modal --}}
    <div class="modal fade" id="deleteUserGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4 px-3">
                    <div class="mb-3">
                        <i class="bi bi-trash text-danger fs-1"></i>
                    </div>
                    <h5 class="mb-2 fw-bold">Hapus Akun</h5>
                    <p class="text-muted mb-4">Anda yakin ingin menghapus pengguna <strong id="deleteUserNama"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                    <form id="deleteUserForm" action="" method="POST">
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

    {{-- Add User Modal --}}
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4 px-4">
                    <div class="mb-3">
                        <i class="bi bi-person-plus text-success fs-1"></i>
                    </div>
                    <h5 class="mb-2 fw-bold">Tambah Pengguna Baru</h5>
                    <p class="text-muted mb-4">Silakan masukkan data pengguna yang baru di bawah ini.</p>
                    <form action="{{ route('users.store') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK</label>
                            <input type="text" name="nik" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control toggle-password" required minlength="8" />
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="STAFF">STAFF</option>
                                <option value="ADMIN">ADMIN</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan Pengguna</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push ('scripts')
    <script>
        function copyPassword() {
            const passwordText =
                document.getElementById("newPasswordText").innerText;
            navigator.clipboard.writeText(passwordText).then(() => {
                alert("Password berhasil disalin!");
            });
        }

        function togglePasswordVisibility(button) {
            const input = button.previousElementSibling;
            const icon = button.querySelector("i");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Edit User
            const editButtons = document.querySelectorAll('.edit-user-btn');
            const editForm = document.getElementById('editUserForm');
            const editNik = document.getElementById('editUserNik');
            const editNama = document.getElementById('editUserNama');
            const editRole = document.getElementById('editUserRole');
            const editActive = document.getElementById('editUserActive');

            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    editForm.action = `/admin/users/${id}`;
                    editNik.value = this.getAttribute('data-nik');
                    editNama.value = this.getAttribute('data-nama');
                    editRole.value = this.getAttribute('data-role');
                    editActive.value = this.getAttribute('data-active');
                });
            });

            // Reset Password
            const resetBtns = document.querySelectorAll('.reset-password-btn');
            const resetForm = document.getElementById('resetPasswordForm');
            const resetNik = document.getElementById('resetPasswordNik');
            const resetNama = document.getElementById('resetPasswordNama');
            
            resetBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    resetForm.action = `/admin/users/${id}/reset-password`;
                    if (resetNik) resetNik.textContent = this.getAttribute('data-nik');
                    if (resetNama) resetNama.textContent = this.getAttribute('data-nama');
                });
            });

            // Toggle Status
            const toggleBtns = document.querySelectorAll('.toggle-status-btn');
            const toggleForm = document.getElementById('toggleStatusForm');
            const toggleIcon = document.getElementById('toggleStatusIcon');
            const toggleActionText = document.getElementById('toggleStatusActionText');
            const toggleNik = document.getElementById('toggleStatusNik');
            const toggleNama = document.getElementById('toggleStatusNama');
            const toggleBtn = document.getElementById('toggleStatusBtn');

            toggleBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const nik = this.getAttribute('data-nik');
                    const nama = this.getAttribute('data-nama');
                    const isActive = parseInt(this.getAttribute('data-active'));
                    
                    toggleForm.action = `/admin/users/${id}/toggle-active`;
                    if (toggleNik) toggleNik.textContent = nik;
                    if (toggleNama) toggleNama.textContent = nama;
                    
                    if (isActive) {
                        toggleIcon.innerHTML = '<i class="bi bi-exclamation-triangle text-danger fs-1"></i>';
                        toggleActionText.textContent = 'menonaktifkan';
                        toggleBtn.className = 'btn btn-danger';
                        toggleBtn.textContent = 'Ya, Nonaktifkan';
                    } else {
                        toggleIcon.innerHTML = '<i class="bi bi-check-circle text-success fs-1"></i>';
                        toggleActionText.textContent = 'mengaktifkan';
                        toggleBtn.className = 'btn btn-success';
                        toggleBtn.textContent = 'Ya, Aktifkan';
                    }
                });
            });

            // Delete User
            const deleteBtns = document.querySelectorAll('.delete-user-btn');
            const deleteForm = document.getElementById('deleteUserForm');
            const deleteNik = document.getElementById('deleteUserNik');
            const deleteNama = document.getElementById('deleteUserNama');
            
            deleteBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    deleteForm.action = `/admin/users/${id}`;
                    if (deleteNik) deleteNik.textContent = this.getAttribute('data-nik');
                    if (deleteNama) deleteNama.textContent = this.getAttribute('data-nama');
                });
            });
        });
    </script>
@endpush
