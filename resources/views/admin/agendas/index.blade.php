@extends('layouts')
@section('title','Kelola Agenda Kegiatan')
@section('content')
<div class="container py-5">
 <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h1 class="h3 fw-bold mb-1">Kelola Agenda Kegiatan</h1><p class="text-muted mb-0">Daftar agenda kegiatan yang tersimpan.</p></div>
  <div class="d-flex gap-2"><a href="{{ route('admin.agendas.pdf') }}" class="btn btn-outline-danger">Export PDF</a><a href="{{ route('admin.agendas.create') }}" class="btn btn-primary">+ Tambah Agenda</a></div>
 </div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <form method="GET" class="row g-2 mb-3"><div class="col-md-5"><input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kegiatan atau lokasi..."></div><div class="col-auto"><button class="btn btn-secondary">Cari</button> <a class="btn btn-light" href="{{ route('admin.agendas.index') }}">Reset</a></div></form>
 <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped table-hover align-middle mb-0"><thead class="table-dark"><tr><th>No.</th><th>Gambar</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Penyelenggara</th><th>Aksi</th></tr></thead><tbody>
 @forelse($agendas as $agenda)
 @php
 $gambarUrl = null;
 if ($agenda->gambar) {
     $gambarUrl = \Illuminate\Support\Str::startsWith($agenda->gambar, ['http://', 'https://'])
         ? $agenda->gambar
         : (\Illuminate\Support\Str::startsWith($agenda->gambar, ['storage/', '/storage/'])
             ? asset(ltrim($agenda->gambar, '/'))
             : asset('storage/' . ltrim($agenda->gambar, '/')));
 }
 @endphp
 <tr><td>{{ $agendas->firstItem()+$loop->index }}</td><td>@if($gambarUrl)<img src="{{ $gambarUrl }}" alt="{{ $agenda->nama_kegiatan }}" style="width:72px;height:52px;object-fit:cover" class="rounded">@else<span class="text-muted">Tidak ada</span>@endif</td><td class="fw-semibold">{{ $agenda->nama_kegiatan }}</td><td>{{ $agenda->tanggal_kegiatan?->format('d-m-Y') }}</td><td>{{ $agenda->lokasi }}</td><td>{{ $agenda->penyelenggara }}</td><td><div class="d-flex gap-1"><a class="btn btn-sm btn-info" href="{{ route('admin.agendas.show',$agenda) }}">Detail</a><a class="btn btn-sm btn-warning" href="{{ route('admin.agendas.edit',$agenda) }}">Edit</a><form method="POST" action="{{ route('admin.agendas.destroy',$agenda) }}" onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></div></td></tr>
 @empty<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data agenda. Klik Tambah Agenda untuk mengisi data.</td></tr>@endforelse
 </tbody></table></div></div><div class="mt-3">{{ $agendas->links() }}</div>
 <a href="{{ route('home') }}" class="btn btn-link px-0">← Kembali ke halaman publik</a>
</div>
@endsection