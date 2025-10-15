@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Header dengan Tombol Sampah dan Tambah -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-box"></i> Daftar Barang</h5>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('barang.trash') }}" class="btn btn-outline-secondary btn-custom">
                    <i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Sampah</span>
                </a>
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-custom">
                    <i class="bi bi-plus-circle"></i> <span class="d-none d-sm-inline">Tambah</span> Barang
                </a>
            </div>
        </div>

        <!-- Form Search + Pagination Selector -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('barang.index') }}" method="GET" id="searchForm">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari barang..." 
                               value="{{ $search ?? '' }}">
                        <select name="per_page" class="form-select" style="max-width: 100px;" onchange="document.getElementById('searchForm').submit()">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i> <span class="d-none d-sm-inline">Cari</span>
                        </button>
                        @if($search ?? false)
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-danger">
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
                        <th>Nama Barang</th>
                        <th class="d-none d-lg-table-cell">Kategori</th>
                        <th>Harga</th>
                        <th class="d-none d-md-table-cell">Stok</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $key => $item)
                    <tr>
                        <td class="d-none d-md-table-cell">{{ $barang->firstItem() + $key }}</td>
                        <td>
                            <strong>{{ $item->nama_barang }}</strong>
                            <br class="d-lg-none">
                            <small class="text-muted d-lg-none">{{ $item->kategori->nama_kategori }}</small>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <span class="badge bg-secondary">{{ $item->kategori->nama_kategori }}</span>
                        </td>
                        <td>
                            <small class="d-md-none">Rp</small>
                            <span class="d-none d-md-inline">Rp</span> 
                            {{ number_format($item->harga, 0, ',', '.') }}
                            <br class="d-md-none">
                            <span class="d-md-none">
                                @if($item->stok > 10)
                                <span class="badge bg-success">{{ $item->stok }}</span>
                                @elseif($item->stok > 0)
                                <span class="badge bg-warning">{{ $item->stok }}</span>
                                @else
                                <span class="badge bg-danger">{{ $item->stok }}</span>
                                @endif
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if($item->stok > 10)
                            <span class="badge bg-success">{{ $item->stok }}</span>
                            @elseif($item->stok > 0)
                            <span class="badge bg-warning">{{ $item->stok }}</span>
                            @else
                            <span class="badge bg-danger">{{ $item->stok }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('barang.show', $item->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 mb-0">Tidak ada data barang</p>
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
    // Sweet Alert untuk Delete Confirmation
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.delete-form');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data barang akan dipindahkan ke sampah!",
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
</script>
@endpush
@endsection