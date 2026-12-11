@extends('layouts')
@section('title','Detail Agenda')
@section('content')
<div class="container py-5"><div class="card border-0 shadow-sm mx-auto" style="max-width:850px"><div class="card-body p-4"><div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">Detail Agenda Kegiatan</h1><a href="{{ route('admin.agendas.index') }}" class="btn btn-outline-secondary">Kembali</a></div>
@if($agenda->gambar)<img src="{{ asset('storage/'.$agenda->gambar) }}" class="img-fluid rounded mb-4" style="max-height:320px" alt="{{ $agenda->nama_kegiatan }}">@endif
<dl class="row"><dt class="col-sm-4">ID Agenda</dt><dd class="col-sm-8">{{ $agenda->id }}</dd><dt class="col-sm-4">Nama Kegiatan</dt><dd class="col-sm-8">{{ $agenda->nama_kegiatan }}</dd><dt class="col-sm-4">Tanggal Kegiatan</dt><dd class="col-sm-8">{{ $agenda->tanggal_kegiatan?->format('d-m-Y') }}</dd><dt class="col-sm-4">Lokasi</dt><dd class="col-sm-8">{{ $agenda->lokasi }}</dd><dt class="col-sm-4">Penyelenggara</dt><dd class="col-sm-8">{{ $agenda->penyelenggara }}</dd></dl><a href="{{ route('admin.agendas.edit',$agenda) }}" class="btn btn-warning">Edit Agenda</a></div></div></div>
@endsection
