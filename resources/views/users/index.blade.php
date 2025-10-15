@extends('layouts.app')

@section('title', 'Data User')
@section('page-title', 'Data User')

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Header dengan Tombol Sampah -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-people"></i> Daftar User</h5>
            </div>
            <a href="{{ route('users.trash') }}" class="btn btn-outline-secondary btn-custom">
                <i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Sampah</span>
            </a>
        </div>

        <!-- Form Search + Pagination Selector -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('users.index') }}" method="GET" id="searchFormUsers">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari user..." 
                               value="{{ $search ?? '' }}">
                        <select name="per_page" class="form-select" style="max-width: 100px;" onchange="document.getElementById('searchFormUsers').submit()">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i> <span class="d-none d-sm-inline">Cari</span>
                        </button>
                        @if($search ?? false)
                        <a href="{{ route('users.index') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x"></i>
                        </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="50" class="d-none d-md-table-cell">No</th>
                        <th>Nama</th>
                        <th class="d-none d-lg-table-cell">Email</th>
                        <th class="d-none d-md-table-cell">Telepon</th>
                        <th class="d-none d-lg-table-cell">Tanggal Registrasi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key => $user)
                    <tr>
                        <td class="d-none d-md-table-cell">{{ $users->firstItem() + $key }}</td>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id == Auth::id())
                            <span class="badge bg-primary ms-1">Anda</span>
                            @endif
                            <br class="d-lg-none">
                            <small class="text-muted d-lg-none">{{ $user->email }}</small>
                        </td>
                        <td class="d-none d-lg-table-cell">{{ $user->email }}</td>
                        <td class="d-none d-md-table-cell">{{ $user->phone ?? '-' }}</td>
                        <td class="d-none d-lg-table-cell">
                            {{ $user->registerDate ? $user->registerDate->format('d/m/Y') : '-' }}
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id != Auth::id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline delete-form-user">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-user" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @else
                                <button type="button" class="btn btn-sm btn-secondary" disabled 
                                        title="Tidak dapat menghapus akun sendiri" data-bs-toggle="tooltip">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 mb-0">Tidak ada data user</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Info + Links -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 gap-2">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} 
                    dari {{ $users->total() }} data
                </small>
            </div>
            <div>
                {{ $users->appends(['search' => $search ?? '', 'per_page' => $perPage ?? 10])->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah SweetAlert2 tersedia
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 tidak dimuat!');
            return;
        }

        // Sweet Alert untuk Delete Confirmation User
        document.querySelectorAll('.btn-delete-user').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-form-user');
                
                if (!form) {
                    console.error('Form tidak ditemukan!');
                    return;
                }
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "User akan dipindahkan ke sampah!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
        
        // Enable Bootstrap Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection