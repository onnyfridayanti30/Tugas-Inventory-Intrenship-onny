@extends('layouts.app')

@section('title', 'Sampah - Data Barang')
@section('page-title', 'Sampah - Data Barang')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-trash"></i> Daftar Barang yang Dihapus</h5>
            </div>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-custom">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="alert alert-warning">
            <i class="bi bi-info-circle"></i> Data di sini bersifat sementara. Anda dapat memulihkan atau menghapus permanen.
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('barang.trash') }}" method="GET" id="searchFormTrash">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari barang..." 
                               value="{{ $search ?? '' }}">
                        <select name="per_page" class="form-select" style="max-width: 100px;" onchange="document.getElementById('searchFormTrash').submit()">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        @if($search ?? false)
                        <a href="{{ route('barang.trash') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x"></i>
                        </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Dihapus Pada</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $key => $item)
                    <tr>
                        <td>{{ $barang->firstItem() + $key }}</td>
                        <td><strong>{{ $item->nama_barang }}</strong></td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->kategori->nama_kategori }}</span>
                        </td>
                        <td>{{ $item->deleted_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                        <td>
                            <form action="{{ route('barang.restore', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('barang.force-delete', $item->id) }}" method="POST" class="d-inline delete-permanent-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete-permanent" title="Hapus Permanen">
                                    <i class="bi bi-trash-fill"></i> Hapus Permanen
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 mb-0">Tidak ada data barang yang dihapus</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 gap-2">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $barang->firstItem() ?? 0 }} - {{ $barang->lastItem() ?? 0 }} 
                    dari {{ $barang->total() }} data
                </small>
            </div>
            <div>
                {{ $barang->appends(['search' => $search ?? '', 'per_page' => $perPage ?? 10])->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.btn-delete-permanent').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.delete-permanent-form');
            
            Swal.fire({
                title: 'Hapus Permanen?',
                text: "Data akan dihapus selamanya dan tidak dapat dipulihkan!",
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
</script>
@endpush
@endsection