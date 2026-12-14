<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flip — Solusi Keuangan Digital</title>
    <meta name="description" content="Company profile Flip untuk proyek akademik.">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #102b4e;
            --blue: #1769df;
            --cyan: #8de4f4;
            --ink: #172b4d;
            --muted: #68788d;
            --pale: #f4f7fb;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'DM Sans', Arial, sans-serif;
            color: var(--ink);
        }
        .site-nav {
            background: #102b4e;
            min-height: 92px;
            border-bottom: 3px solid #2385dc;
            box-shadow: 0 8px 24px #0b23451a;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .brand img {
            width: 112px;
            height: auto;
            display: block;
        }
        .nav-link {
            color: #d6e1ef !important;
            font-weight: 700;
            padding: 14px 16px !important;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
        }
        .nav-link.active {
            background: #1769df;
            border-radius: 10px;
        }
        .hero {
            min-height: 620px;
            background: radial-gradient(circle at 82% 45%, #1b6eb2 0, #174c80 30%, #102b4e 70%);
            color: #fff;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
        }
        .hero:after {
            content: '';
            position: absolute;
            width: 520px;
            height: 520px;
            border: 1px solid #ffffff20;
            border-radius: 50%;
            right: -110px;
            top: -150px;
        }
        .hero .container {
            position: relative;
            z-index: 1;
            padding-top: 75px;
            padding-bottom: 75px;
        }
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #8de4f455;
            background: #ffffff12;
            color: var(--cyan);
            padding: 11px 20px;
            border-radius: 40px;
            font-size: 13px;
            letter-spacing: 1.5px;
            font-weight: 800;
        }
        .hero h1 {
            font-size: clamp(42px, 5.5vw, 70px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -2px;
            max-width: 720px;
            margin: 34px 0 22px;
        }
        .hero h1 span { color: var(--cyan); }
        .hero p {
            font-size: 18px;
            line-height: 1.9;
            color: #d2dfef;
            max-width: 650px;
        }
        .hero-art {
            min-height: 370px;
            display: grid;
            place-items: center;
            position: relative;
        }
        .hero-orb {
            width: min(360px, 90%);
            aspect-ratio: 1;
            border-radius: 34% 66% 58% 42% / 42% 39% 61% 58%;
            background: linear-gradient(145deg, #67d4e9, #1676d6);
            display: grid;
            place-items: center;
            transform: rotate(-8deg);
            box-shadow: 0 30px 80px #071a3d66;
        }
        .hero-orb-inner {
            width: 66%;
            height: 66%;
            border-radius: 28px;
            background: #fff;
            transform: rotate(8deg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--navy);
            box-shadow: 0 20px 40px #071a3d35;
        }
        .hero-orb-inner img {
            width: 100px;
            margin-bottom: 20px;
        }
        .hero-orb-inner strong { font-size: 22px; }
        .float-note {
            position: absolute;
            bottom: 22px;
            left: 0;
            background: #fff;
            color: var(--navy);
            padding: 16px 20px;
            border-radius: 15px;
            font-weight: 800;
            box-shadow: 0 15px 35px #071a3d40;
        }
        .section { padding: 88px 0; }
        .section-soft { background: var(--pale); }
        .eyebrow {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--blue);
            font-weight: 800;
        }
        .section h2 {
            font-size: clamp(30px, 3.5vw, 43px);
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--navy);
        }
        .lead-copy {
            color: var(--muted);
            line-height: 1.9;
            max-width: 720px;
        }
        .service-card, .feature-card {
            height: 100%;
            padding: 0;
            border: 1px solid #e6edf5;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 35px #102b4e0b;
            transition: .2s;
            overflow: hidden;
        }
        .service-card:hover, .team-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px #102b4e18;
        }
        .service-content { padding: 26px 28px 30px; }
        .service-photo {
            height: 210px;
            width: 100%;
            object-fit: cover;
            display: block;
        }
        .service-icon {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            background: #eaf3ff;
            color: var(--blue);
            display: grid;
            place-items: center;
            font-size: 27px;
            margin-bottom: 20px;
        }
        .service-card h3, .feature-card h3 {
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
        }
        .service-card p, .feature-card p {
            color: var(--muted);
            line-height: 1.8;
        }
        .read-more {
            font-weight: 800;
            color: var(--blue);
            text-decoration: none;
        }
        .read-more:hover { text-decoration: underline; }
        .team-card {
            height: 100%;
            background: #fff;
            border: 1px solid #e7edf5;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 32px #102b4e0b;
            transition: .2s;
        }
        .team-cover {
            height: 190px;
            background: linear-gradient(130deg, #102b4e, #1769df, #27a9d7);
            display: grid;
            place-items: center;
            color: white;
            font-size: 52px;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .team-body { padding: 24px; }
        .team-body h3 {
            font-size: 19px;
            font-weight: 800;
            color: #222;
            margin-bottom: 6px;
        }
        .team-role {
            color: var(--blue);
            font-weight: 700;
            margin-bottom: 15px;
        }
        .team-detail {
            color: #637286;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        .btn-profile {
            border: 1px solid var(--blue);
            color: var(--blue);
            border-radius: 30px;
            padding: 9px 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            width: 100%;
            background: #fff;
        }
        .btn-profile:hover, .btn-wa:hover {
            background: var(--blue);
            color: #fff;
        }
        .feature-card {
            background: #f7faff;
            border: 0;
            padding: 30px;
        }
        .cta {
            background: linear-gradient(120deg, #102b4e, #1769c8);
            border-radius: 26px;
            padding: 52px;
            color: #fff;
        }
        .cta h2 { color: #fff; }
        .cta p {
            color: #d7e5f6;
            line-height: 1.8;
        }
        .footer {
            background: #0b203c;
            color: #c9d7e8;
            padding: 58px 0 25px;
        }
        .footer h5 {
            color: #fff;
            font-weight: 800;
        }
        .footer a {
            color: #c9d7e8;
            text-decoration: none;
        }
        .footer a:hover { color: #fff; }
        .footer-logo {
            width: 112px;
            height: auto;
        }
        .article-mini {
            background: #fff;
            border: 1px solid #e6edf5;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
        }
        .article-mini h3 {
            font-size: 18px;
            font-weight: 800;
        }
        .article-mini p {
            color: var(--muted);
            line-height: 1.7;
        }
        @media (max-width: 991px) {
            .site-nav { padding: 12px 0; }
            .navbar-collapse { padding: 15px 0; }
            .hero { min-height: auto; }
            .hero-art { margin-top: 35px; }
            .hero .container {
                padding-top: 60px;
                padding-bottom: 60px;
            }
        }
        @media (max-width: 575px) {
            .section { padding: 62px 0; }
            .hero h1 { letter-spacing: -1px; }
            .hero p { font-size: 16px; }
            .hero-art { min-height: 300px; }
            .float-note {
                left: 2px;
                bottom: 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="brand" href="{{ route('home') }}" aria-label="Beranda Flip">
            <img src="{{ asset('images/flip-wordmark.svg') }}" alt="Logo Flip">
        </a>
        <button class="navbar-toggler border-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a>
                <a class="nav-link" href="{{ route('home') }}#layanan">Layanan</a>
                <a class="nav-link" href="{{ route('home') }}#tim-kami">Tim Kami</a>
            </div>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-tag">✦ &nbsp; SOLUSI KEUANGAN DIGITAL</div>
                <h1>Urusan keuangan jadi lebih mudah, <span>praktis bersama Flip.</span></h1>
                <p>Flip hadir membantu kebutuhan transaksi keuangan sehari-hari dan bisnis. Nikmati pengalaman transfer, pembayaran, serta pengelolaan keuangan yang praktis dan mudah diakses.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#layanan" class="btn btn-primary btn-lg rounded-3 px-4 fw-bold">Jelajahi Layanan&nbsp; →</a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg rounded-3 px-4 fw-bold">Tentang Kami</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-art">
                    <div class="hero-orb">
                        <div class="hero-orb-inner">
                            <img src="{{ asset('images/flip-wordmark.svg') }}" alt="Flip">
                            <strong>Transaksi Praktis</strong>
                            <span class="text-secondary small mt-2">Personal &amp; Bisnis</span>
                        </div>
                    </div>
                    <div class="float-note">✦ &nbsp; Solusi digital lebih mudah</div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="section" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="eyebrow mb-3">Tentang Kami</div>
                <h2>{{ $profile->title ?? 'Membuat transaksi keuangan lebih sederhana' }}</h2>
                <p class="lead-copy mt-3">{{ $profile->body ?? 'Flip merupakan perusahaan teknologi finansial Indonesia yang berfokus menghadirkan solusi transaksi keuangan digital. Melalui teknologi, Flip membantu pengguna melakukan berbagai kebutuhan transaksi secara praktis, mudah, dan efisien.' }}</p>
                <a href="#layanan" class="btn btn-primary rounded-3 px-4 py-3 fw-bold mt-2">Kenali Layanan Kami</a>
            </div>
            <div class="col-lg-6">
                <div class="rounded-5 p-5 text-center" style="background:linear-gradient(140deg,#eaf4ff,#d8f3fa)">
                    <div class="display-1 fw-bold" style="color:#1769df">flip.</div>
                    <h3 class="fw-bold mt-3" style="color:#102b4e">Lebih dari sekadar transaksi</h3>
                    <p class="lead-copy mx-auto mb-0">Mendukung kebutuhan finansial personal dan bisnis melalui layanan digital.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft" id="layanan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Layanan Kami</div>
            <h2 class="mt-2">Temukan layanan yang kamu butuhkan</h2>
            <p class="lead-copy mx-auto">Solusi transaksi untuk kebutuhan sehari-hari maupun aktivitas bisnis.</p>
        </div>

        <div class="row g-4">
            @php
                $servicePhotos = [
                    'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1526304640581-d334cdbbf45e?auto=format&fit=crop&w=1000&q=85',
                    'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=85',
                ];
            @endphp

            @forelse($services as $service)
                @php
                    $serviceImg = $servicePhotos[($loop->index) % count($servicePhotos)];
                    if ($service->image) {
                        $serviceImg = \Illuminate\Support\Str::startsWith($service->image, ['http://', 'https://'])
                            ? $service->image
                            : (\Illuminate\Support\Str::startsWith($service->image, ['storage/', '/storage/', 'images/', '/images/', 'assets/', '/assets/'])
                                ? asset(ltrim($service->image, '/'))
                                : asset('storage/' . ltrim($service->image, '/')));
                    }
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="{{ $serviceImg }}" alt="{{ $service->title }}" class="service-photo">
                        <div class="service-content">
                            <span class="badge bg-primary mb-3">Aktif</span>
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($service->body), 120) }}</p>
                            <a class="btn-profile" href="{{ route('service.show', $service->slug) }}">Lihat Detail&nbsp; →</a>
                        </div>
                    </div>
                </div>
            @empty
                @php
                    $defaultServices = [
                        [
                            'title' => 'Transfer Antarbank',
                            'slug' => 'transfer-antarbank',
                            'description' => 'Kirim uang ke berbagai rekening bank dengan proses yang praktis dan mudah melalui aplikasi Flip.',
                        ],
                        [
                            'title' => 'Flip Globe',
                            'slug' => 'flip-globe',
                            'description' => 'Layanan transfer uang ke luar negeri untuk berbagai kebutuhan personal dan bisnis.',
                        ],
                        [
                            'title' => 'Flip for Business',
                            'slug' => 'flip-for-business',
                            'description' => 'Solusi transaksi dan pengelolaan pembayaran untuk mendukung operasional bisnis.',
                        ],
                    ];
                @endphp
                @foreach($defaultServices as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card">
                            <img src="{{ $servicePhotos[$loop->index] }}" alt="{{ $item['title'] }}" class="service-photo">
                            <div class="service-content">
                                <span class="badge bg-primary mb-3">Aktif</span>
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['description'] }}</p>
                                <a class="btn-profile" href="{{ route('service.show', $item['slug']) }}">Lihat Detail&nbsp; →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

<section class="section" id="keunggulan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Keunggulan</div>
            <h2 class="mt-2">Mengapa mengenal layanan Flip?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="service-icon">⚡</div>
                    <h3>Praktis dan efisien</h3>
                    <p>Proses transaksi dirancang agar mudah dilakukan melalui platform digital.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="service-icon">▣</div>
                    <h3>Beragam kebutuhan</h3>
                    <p>Mendukung transfer, pembayaran, dan kebutuhan transaksi lainnya.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="service-icon">◉</div>
                    <h3>Untuk personal &amp; bisnis</h3>
                    <p>Solusi digital untuk membantu aktivitas finansial sehari-hari maupun bisnis.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft" id="tim-kami">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Our Team — Flip</div>
            <h2 class="mt-2">Daftar Tim &amp; Profesional Kami</h2>
            <p class="lead-copy mx-auto">Kenali tim sales dan team leader yang siap membantu memberikan informasi.</p>
        </div>

        @php
            $team = [
                [
                    'name' => 'Adya Didaya Putra',
                    'role' => 'Sales',
                    'initial' => 'AD',
                    'description' => 'Membantu memberikan informasi mengenai layanan dan solusi transaksi Flip.',
                ],
                [
                    'name' => 'Albert Imanuel Pongoh',
                    'role' => 'Sales',
                    'initial' => 'AI',
                    'description' => 'Membantu kebutuhan informasi layanan untuk pengguna personal maupun bisnis.',
                ],
                [
                    'name' => 'Hambali',
                    'role' => 'Sales',
                    'initial' => 'H',
                    'description' => 'Mendukung pengguna dalam memperoleh informasi mengenai layanan Flip.',
                ],
                [
                    'name' => 'Radit Ramanda',
                    'role' => 'Sales',
                    'initial' => 'RR',
                    'description' => 'Membantu memberikan informasi mengenai layanan dan solusi transaksi Flip.',
                ],
                [
                    'name' => 'Anwar Baihaki',
                    'role' => 'Sales',
                    'initial' => 'AB',
                    'description' => 'Membantu kebutuhan informasi layanan untuk pengguna personal maupun bisnis.',
                ],
                [
                    'name' => 'Ryan',
                    'role' => 'Team Leader',
                    'initial' => 'R',
                    'description' => 'Mengoordinasikan tim dan memastikan pelayanan informasi berjalan dengan baik.',
                ],
            ];
        @endphp

        <div class="row g-4">
            @foreach($team as $person)
                <div class="col-md-6 col-lg-4">
                    <div class="team-card">
                        <div class="team-cover">{{ $person['initial'] }}</div>
                        <div class="team-body">
                            <h3>{{ $person['name'] }}</h3>
                            <div class="team-role">{{ $person['role'] }}</div>
                            <div class="team-detail">{{ $person['description'] }}</div>
                            <button class="btn-profile" type="button" data-bs-toggle="modal" data-bs-target="#profile-{{ $loop->index }}">
                                Lihat Detail Profil
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @foreach($team as $person)
            <div class="modal fade" id="profile-{{ $loop->index }}" tabindex="-1" aria-labelledby="profile-title-{{ $loop->index }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 overflow-hidden">
                        <div class="team-cover">{{ $person['initial'] }}</div>
                        <div class="modal-body p-4">
                            <h3 class="fw-bold" id="profile-title-{{ $loop->index }}">{{ $person['name'] }}</h3>
                            <p class="text-primary fw-bold mb-2">{{ $person['role'] }}</p>
                            <p class="text-secondary mb-0">{{ $person['description'] }}</p>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@if($articles->count())
    <section class="section" id="artikel">
        <div class="container">
            <div class="text-center mb-5">
                <div class="eyebrow">Informasi</div>
                <h2 class="mt-2">Artikel &amp; Berita</h2>
            </div>
            <div class="row g-4">
                @foreach($articles as $article)
                    <div class="col-md-4">
                        <div class="article-mini">
                            <small class="text-primary fw-bold">{{ optional($article->published_at)->format('d M Y') ?? $article->created_at->format('d M Y') }}</small>
                            <h3 class="mt-2">{{ $article->title }}</h3>
                            <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 110) }}</p>
                            <a class="read-more" href="{{ route('article.show', $article->slug) }}">Lihat Detail →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="section">
    <div class="container">
        <div class="cta">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="eyebrow text-white-50">INFORMASI KONTAK</div>
                    <h2 class="mt-2">Hubungi Kami</h2>
                    <p class="mb-2">Arkadia Green Office Park, Tower F Lantai 3, Jl. T.B. Simatupang Kav. 88, Kebagusan, Pasar Minggu, Jakarta Selatan, 12520.</p>
                    <p class="mb-0"><strong>Call Center Flip:</strong> <a href="tel:02130002424" class="text-white">021 3000 2424</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <img class="footer-logo" src="{{ asset('images/flip-wordmark.svg') }}" alt="Flip">
                <p class="mt-3" style="max-width:390px">Company profile Flip untuk proyek akademik Rekayasa Web. Informasi layanan disajikan untuk tujuan pengenalan.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Navigasi</h5>
                <div class="d-flex flex-column gap-2 mt-3">
                    <a href="#">Beranda</a>
                    <a href="#tentang">Tentang Kami</a>
                    <a href="#layanan">Layanan</a>
                    <a href="#tim-kami">Tim Kami</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5>Hubungi Kami</h5>
                <div class="mt-3 d-flex flex-column gap-2">
                    <p class="mb-1">Arkadia Green Office Park, Tower F Lantai 3, Jl. T.B. Simatupang Kav. 88, Kebagusan, Pasar Minggu, Jakarta Selatan, 12520.</p>
                    <a href="tel:02130002424">Call Center Flip: 021 3000 2424</a>
                </div>
            </div>
        </div>
        <hr class="border-secondary mt-5">
        <div class="d-flex flex-wrap justify-content-between gap-2 small">
            <span>© {{ date('Y') }} Company Profile Flip — Project Rekayasa Web.</span>
            <span>Website proyek akademik.</span>
        </div>
    </div>
</footer>

<script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
</body>
</html>