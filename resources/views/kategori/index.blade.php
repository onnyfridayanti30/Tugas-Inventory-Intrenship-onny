@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page-title', 'Data Kategori Barang')

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Header dengan Tombol Sampah dan Tambah -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-tags"></i> Daftar Kategori Barang</h5>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('kategori.trash') }}" class="btn btn-outline-secondary btn-custom">
                    <i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Sampah</span>
                </a>
                <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-custom">
                    <i class="bi bi-plus-circle"></i> <span class="d-none d-sm-inline">Tambah</span> Kategori
                </a>
            </div>
        </div>

        <!-- Form Search + Pagination Selector -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('kategori.index') }}" method="GET" id="searchFormKategori">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari kategori..." 
                               value="{{ $search ?? '' }}">
                        <select name="per_page" class="form-select" style="max-width: 100px;" onchange="document.getElementById('searchFormKategori').submit()">
                            <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i> <span class="d-none d-sm-inline">Cari</span>
                        </button>
                        @if($search ?? false)
                        <a href="{{ route('kategori.index') }}" class="btn btn-outline-danger">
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
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Barang</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $key => $item)
                    <tr>
                        <td>{{ $kategori->firstItem() + $key }}</td>
                        <td><strong>{{ $item->nama_kategori }}</strong></td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $item->barang->count() }} Barang</span>
                        </td>
                        <td>
                            <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            @if($item->barang->count() == 0)
                            <!-- Bisa dihapus jika tidak ada barang -->
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-inline delete-form-kategori">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete-kategori" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <!-- Tidak bisa dihapus jika masih ada barang -->
                            <button type="button" class="btn btn-sm btn-secondary" disabled 
                                    title="Kategori memiliki {{ $item->barang->count() }} barang. Hapus barang terlebih dahulu!" 
                                    data-bs-toggle="tooltip">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 mb-0">Tidak ada data kategori</p>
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
                    Menampilkan {{ $kategori->firstItem() ?? 0 }} - {{ $kategori->lastItem() ?? 0 }} 
                    dari {{ $kategori->total() }} data
                </small>
            </div>
            <div>
                {{ $kategori->appends(['search' => $search ?? '', 'per_page' => $perPage ?? 10])->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Sweet Alert untuk Delete Confirmation Kategori
    document.querySelectorAll('.btn-delete-kategori').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.delete-form-kategori');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Kategori akan dipindahkan ke sampah!",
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
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
</script>
@endpush
@endsection