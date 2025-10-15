@extends('layouts.app')

@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-eye"></i> Detail Informasi Barang</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td width="200" class="fw-bold">Nama Barang</td>
                            <td>: {{ $barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kategori</td>
                            <td>: <span class="badge bg-secondary">{{ $barang->kategori->nama_kategori }}</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Harga</td>
                            <td>: <strong class="text-success">Rp {{ number_format($barang->harga, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Stok</td>
                            <td>: 
                                @if($barang->stok > 10)
                                <span class="badge bg-success fs-6">{{ $barang->stok }} Unit</span>
                                @elseif($barang->stok > 0)
                                <span class="badge bg-warning fs-6">{{ $barang->stok }} Unit</span>
                                @else
                                <span class="badge bg-danger fs-6">Stok Habis</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Deskripsi</td>
                            <td>: {{ $barang->deskripsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Dibuat Pada</td>
                            <td>: {{ $barang->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Terakhir Update</td>
                            <td>: {{ $barang->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline" id="deleteForm">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger" id="btnDelete">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Sweet Alert untuk Delete Confirmation
    document.getElementById('btnDelete').addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Barang '{{ $barang->nama_barang }}' akan dihapus dan tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        });
    });
</script>
@endpush
@endsection