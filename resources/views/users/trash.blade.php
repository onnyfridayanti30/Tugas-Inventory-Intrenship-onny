@extends('layouts.app')

@section('title', 'Sampah - Data User')
@section('page-title', 'Sampah - Data User')

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-trash"></i> Daftar User yang Dihapus</h5>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Alert Info -->
        <div class="alert alert-warning">
            <i class="bi bi-info-circle"></i> Data di sini bersifat sementara. Anda dapat memulihkan atau menghapus permanen.
        </div>

        <!-- Form Search + Pagination -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('users.trash') }}" method="GET" id="searchFormTrashUsers">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari user..." 
                               value="{{ $search ?? '' }}">
                        <select name="per_page" class="form-select" style="max-width: 100px;" onchange="document.getElementById('searchFormTrashUsers').submit()">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        @if($search ?? false)
                        <a href="{{ route('users.trash') }}" class="btn btn-outline-danger">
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
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Dihapus Pada</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $key }}</td>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id == Auth::id())
                            <span class="badge bg-primary ms-1">Anda</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>{{ $user->deleted_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                        <td>
                            <!-- Tombol Restore -->
                            <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                            </form>
                            
                            <!-- Tombol Hapus Permanen -->
                            @if($user->id != Auth::id())
                                <form action="{{ route('users.force-delete', $user->id) }}" method="POST" class="d-inline delete-permanent-form-user">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-permanent-user" title="Hapus Permanen">
                                        <i class="bi bi-trash-fill"></i> Hapus Permanen
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-sm btn-secondary" disabled 
                                        title="Tidak dapat menghapus akun sendiri secara permanen" 
                                        data-bs-toggle="tooltip">
                                    <i class="bi bi-trash-fill"></i> Hapus Permanen
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 mb-0">Tidak ada data user yang dihapus</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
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
        // Sweet Alert untuk Hapus Permanen User
        document.querySelectorAll('.btn-delete-permanent-user').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-permanent-form-user');
                
                Swal.fire({
                    title: 'Hapus Permanen?',
                    text: "User akan dihapus selamanya dan tidak dapat dipulihkan!",
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Permanen!',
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