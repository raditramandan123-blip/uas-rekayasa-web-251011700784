@extends('layouts')

@section('title', 'Beranda')

@section('content')
<section class="hero mb-4">
  <div class="row align-items-center">
    <div class="col-lg-8">
      <span class="badge bg-info text-dark mb-3">SISTEM INFORMASI AGENDA</span>
      <h1 class="display-5 fw-bold">Agenda Kegiatan</h1>
      <p class="lead">Temukan informasi kegiatan, jadwal, lokasi, dan penyelenggara dalam satu halaman.</p>
      <a href="#daftar" class="btn btn-warning btn-lg">Lihat Agenda</a>
    </div>
    <div class="col-lg-4 text-center d-none d-lg-block">
      <div style="font-size:100px">📅</div>
    </div>
  </div>
</section>

<div id="daftar" class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="fw-bold mb-1">Daftar Kegiatan</h2>
    <p class="text-secondary">Informasi agenda yang tersedia untuk publik.</p>
  </div>
</div>

<div class="row g-4">
  @forelse($agendas as $agenda)
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 p-3">
        @if($agenda->gambar)
          @php
            $gambarUrl = \Illuminate\Support\Str::startsWith($agenda->gambar, ['http://', 'https://'])
              ? $agenda->gambar
              : (\Illuminate\Support\Str::startsWith($agenda->gambar, ['storage/', '/storage/'])
                ? asset(ltrim($agenda->gambar, '/'))
                : asset('storage/' . ltrim($agenda->gambar, '/')));
          @endphp
          <img class="thumb mb-3" src="{{ $gambarUrl }}" alt="{{ $agenda->nama_kegiatan }}">
        @else
          <div class="thumb mb-3 bg-light d-flex align-items-center justify-content-center" style="font-size:64px">📌</div>
        @endif
        <h5 class="fw-bold">{{ $agenda->nama_kegiatan }}</h5>
        <p class="mb-1">📅 {{ $agenda->tanggal_kegiatan->format('d-m-Y') }}</p>
        <p class="mb-1">📍 {{ $agenda->lokasi }}</p>
        <p class="text-secondary mb-0">Penyelenggara: {{ $agenda->penyelenggara }}</p>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-5 text-center">
        <h4>Belum ada agenda</h4>
        <p class="text-secondary mb-0">Silakan login sebagai admin untuk menambahkan data kegiatan.</p>
      </div>
    </div>
  @endforelse
</div>
@endsection   