<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->title }} — Flip</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
</head>
<body class="bg-light">
<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">flip.</a>
        <a href="{{ route('home') }}#artikel" class="text-decoration-none">← Kembali ke Beranda</a>
    </div>
</nav>
<main class="container py-5" style="max-width:850px">
    <article class="bg-white rounded-4 shadow-sm p-4 p-md-5">
        <div class="text-primary fw-bold small">ARTIKEL & BERITA</div>
        <h1 class="fw-bold mt-2">{{ $article->title }}</h1>
        <div class="text-secondary mb-4">{{ optional($article->published_at)->format('d M Y') ?? $article->created_at->format('d M Y') }}</div>
        @if(!empty($article->image))
            <img class="img-fluid rounded-4 mb-4 w-100" src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}">
        @endif
        @if(!empty($article->excerpt))
            <p class="lead">{{ $article->excerpt }}</p>
        @endif
        <div style="line-height:1.9">{!! nl2br(e($article->body)) !!}</div>
        <a href="{{ route('home') }}#artikel" class="btn btn-primary mt-4">Kembali ke Artikel</a>
    </article>
</main>
</body>
</html>
