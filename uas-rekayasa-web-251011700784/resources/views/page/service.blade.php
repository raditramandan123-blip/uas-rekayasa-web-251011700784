<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $service->title }} — Flip</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <style>
        body{background:#f3f8ff;color:#172b4d;font-family:Arial,sans-serif}
        .top{background:#fff}.brand{font-size:30px;font-weight:800;color:#1459d9;text-decoration:none}
        .panel{max-width:900px;margin:55px auto;background:#fff;border-radius:24px;padding:42px;box-shadow:0 12px 35px #16345b12}
        .eyebrow{color:#1459d9;font-weight:800;letter-spacing:2px;font-size:12px}
        .body-copy{line-height:1.9;color:#52647b;white-space:pre-line}
        .btn-primary{background:#1459d9;border-color:#1459d9;border-radius:10px;padding:12px 20px}
        @media(max-width:600px){.panel{margin:25px 12px;padding:25px}}
    </style>
</head>
<body>
<nav class="top shadow-sm py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="brand" href="{{ route('home') }}">flip.</a>
        <a href="{{ route('home') }}#layanan" class="text-decoration-none">← Kembali ke Layanan</a>
    </div>
</nav>
<main class="container">
    <article class="panel">
        <div class="eyebrow">LAYANAN FLIP</div>
        <h1 class="fw-bold mt-2 mb-4">{{ $service->title }}</h1>
        @if(!empty($service->image))
            <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}" class="img-fluid rounded-4 w-100 mb-4" style="max-height:360px;object-fit:cover">
        @endif
        @if(!empty($service->excerpt))
            <p class="lead">{{ $service->excerpt }}</p>
        @endif
        <div class="body-copy">{{ $service->body }}</div>
        <div class="mt-4 d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}#layanan" class="btn btn-primary">Kembali ke Layanan</a>
            <a href="{{ route('home') }}#tim-kami" class="btn btn-outline-primary rounded-3 px-4 py-3">Lihat Tim Kami</a>
        </div>
    </article>
</main>
</body>
</html>
