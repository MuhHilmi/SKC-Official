@extends('layout.app')

@section('title', 'Kelola Galeri')

@section('content')
    <section class="content pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h1 class="h4 mb-0">Kelola Galeri</h1>
                                <a href="{{ route('dashboard.galeri.create') }}" class="btn btn-primary">
                                    &plus; Unggah Gambar
                                </a>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <table id="galeriTable" class="table table-bordered table-striped" style="white-space: nowrap;">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Gambar</th>
                                        <th>Deskripsi</th>
                                        <th>Link</th>
                                        <th>Tanggal Unggah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($galeri as $item)
                                        <tr>
                                            <td>{{ $loop->iteration + ($galeri->currentPage() - 1) * $galeri->perPage() }}</td>
                                            <td>
                                                <a href="{{ asset('storage/' . $item->gambar) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="Preview" style="max-width: 80px; max-height: 80px;" class="img-thumbnail">
                                                </a>
                                            </td>
                                            <td>{{ $item->deskripsi }}</td>
                                            <td>
                                                @if ($item->link)
                                                    <a href="{{ $item->link }}" target="_blank" class="btn btn-xs btn-outline-primary">{{ $item->link }}</a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ optional($item->created_at)->format('d-m-Y H:i') }}</td>
                                            <td>
                                                <a href="{{ route('dashboard.galeri.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('dashboard.galeri.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gambar ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-muted" colspan="6">
                                                Belum ada gambar galeri. Klik "Unggah Gambar" untuk menambah yang pertama.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $galeri->links() }}
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

@stop

@push('scripts')
<script>
    $(function () {
        $('#galeriTable').DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#galeriTable_wrapper .col-md-6:eq(0)');
    });
</script>
@endpush
