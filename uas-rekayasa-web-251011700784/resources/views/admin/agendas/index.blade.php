@extends('layouts')

@section('title', 'Kelola Agenda Kegiatan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Kelola Agenda Kegiatan</h1>
        <p class="text-secondary mb-0">Kelola seluruh data agenda kegiatan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.agendas.pdf') }}" class="btn btn-outline-danger">Export PDF</a>
        <a href="{{ route('admin.agendas.create') }}" class="btn btn-primary">+ Tambah Agenda</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="agendaTable" class="table table-striped table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>ID Agenda</th>
                        <th>Gambar</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Penyelenggara</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($agendas as $agenda)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $agenda->id }}</td>
                        <td>
                            @if($agenda->gambar)
                                <img src="{{ \Illuminate\Support\Str::startsWith($agenda->gambar, ['http://', 'https://']) ? $agenda->gambar : asset('storage/'.$agenda->gambar) }}"
                                     alt="Gambar {{ $agenda->nama_kegiatan }}"
                                     style="width:72px;height:52px;object-fit:cover"
                                     class="rounded">
                            @else
                                <span class="text-secondary">Tidak ada</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $agenda->nama_kegiatan }}</td>
                        <td data-order="{{ $agenda->tanggal_kegiatan->format('Y-m-d') }}">
                            {{ $agenda->tanggal_kegiatan->format('d-m-Y') }}
                        </td>
                        <td>{{ $agenda->lokasi }}</td>
                        <td>{{ $agenda->penyelenggara }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a class="btn btn-sm btn-info" href="{{ route('admin.agendas.show', $agenda) }}">Detail</a>
                                <a class="btn btn-sm btn-warning" href="{{ route('admin.agendas.edit', $agenda) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.agendas.destroy', $agenda) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($agendas->isEmpty())
            <p class="text-center text-secondary mb-0 py-3">Belum ada data agenda. Klik Tambah Agenda untuk mulai mengisi.</p>
        @endif
    </div>
</div>

<a href="{{ route('home') }}" class="btn btn-link px-0 mt-3">← Kembali ke halaman publik</a>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#agendaTable').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Data yang dicari tidak ditemukan',
                emptyTable: 'Belum ada data agenda',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            },
            pageLength: 10,
            order: [[4, 'desc']],
            columnDefs: [{ orderable: false, searchable: false, targets: [0, 2, 7] }]
        });
    });
</script>
@endpush