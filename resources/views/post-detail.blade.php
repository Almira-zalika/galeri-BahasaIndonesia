<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <title>{{ $post->judul }} — SMK Al Hafidz Leuwiliang</title>
    <meta name="description" content="{{ Str::limit(strip_tags($post->isi), 160) }}" />
    <style>
        /* ========== DETAIL PAGE STYLES ========== */
        body { background-color: #F9F9FC; }
        .hero-detail { position: relative; width: 100%; height: 420px; border-radius: 20px; overflow: hidden; }
        .hero-detail img { width: 100%; height: 100%; object-fit: cover; transition: transform 8s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .hero-detail:hover img { transform: scale(1.04); }
        .hero-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(56, 63, 28, 0.9) 0%, rgba(56, 63, 28, 0.3) 40%, rgba(0,0,0,0.05) 100%); z-index: 1; }
        .hero-content { position: absolute; bottom: 0; left: 0; right: 0; z-index: 2; padding: 48px; }
        .breadcrumb { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .breadcrumb a, .breadcrumb span { font-size: 12px; font-weight: 500; color: rgba(248, 243, 225, 0.6); }
        .breadcrumb a:hover { color: #B0BC8F; }
        .meta-row { display: flex; align-items: center; gap: 16px; margin-top: 16px; flex-wrap: wrap; }
        .meta-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: rgba(248, 243, 225, 0.6); }
        .meta-item svg { width: 14px; height: 14px; opacity: 0.6; }
        .content-grid { display: flex; gap: 36px; margin-top: 48px; }
        .content-main { flex: 1; min-width: 0; }
        .content-sidebar { width: 320px; flex-shrink: 0; }
        .article-body { background: #FFFFFF; border-radius: 20px; padding: 40px; border: 1px solid #E7E1C5; box-shadow: 0 4px 20px rgba(56, 63, 28, 0.05); }
        .gallery-section { margin-top: 36px; }
        .gallery-section-title { font-size: 16px; font-weight: 700; color: #383F1C; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .gallery-section-title::before { content: ''; width: 4px; height: 20px; background: #B0BC8F; border-radius: 4px; }
        .photo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .photo-grid-item { position: relative; aspect-ratio: 1; border-radius: 14px; overflow: hidden; cursor: pointer; border: 1px solid #E7E1C5; transition: all 0.3s ease; z-index: 10; }
        .photo-grid-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .photo-grid-item img { width: 100%; height: 100%; object-fit: cover; }
        .sidebar-card { background: #fff; border-radius: 20px; padding: 28px; border: 1px solid #E7E1C5; }
        .sidebar-title { font-size: 15px; font-weight: 700; color: #383F1C; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #F8F3E1; }
        .kategori-tag { display: inline-block; padding: 5px 14px; background: #E7E1C5; color: #383F1C; font-size: 11px; font-weight: 700; border-radius: 50px; text-transform: uppercase; }
        .kategori-tag-white { background: rgba(248, 243, 225, 0.2); color: #F8F3E1; backdrop-filter: blur(6px); border: 1px solid rgba(248, 243, 225, 0.3); }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: #383F1C; padding: 10px 20px; background: #E7E1C5; border-radius: 50px; transition: all 0.3s ease; }
        .back-btn:hover { background: #383F1C; color: #F8F3E1; }
    </style>
</head>
<body class="font-[Poppins]">

    <nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center bg-white rounded-full" style="margin-top: 20px; padding: 10px 12px 10px 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.04);">
        <a href="{{ route('home') }}" class="flex items-center" style="gap: 10px;">
            <img src="{{ asset('assets/images/icons/download.jpg.jpeg') }}" alt="icon" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;" />
            <span class="font-bold" style="font-size: 14px; color: #383F1C;">SMK Al Hafidz Leuwiliang</span>
        </a>
        <div class="flex items-center" style="gap: 4px;">
            <a href="{{ route('home') }}#Galeri-Sekolah" class="nav-link">Galeri</a>
            <a href="{{ route('home') }}#Informasi-Terkini" class="nav-link">Informasi</a>
            <a href="{{ route('home') }}#Pojok-Literasi" class="nav-link">Kutipan</a>
            <a href="{{ route('home') }}#Peta-Sekolah" class="nav-link">Peta</a>
        </div>
    </nav>

    <section class="max-w-[1130px] mx-auto" style="margin-top: 30px;">
        <a href="{{ route('home') }}" class="back-btn" style="margin-bottom: 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            Kembali ke Beranda
        </a>

        <div class="hero-detail">
            @if($heroImage)
                <img src="{{ asset('storage/' . $heroImage) }}" alt="{{ $post->judul }}" />
            @else
                <div style="width: 100%; height: 100%; background: #383F1C;"></div>
            @endif
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span class="separator">›</span>
                    <span>{{ $post->kategori->Judul ?? $post->kategori->judul ?? 'Informasi' }}</span>
                </div>
                <span class="kategori-tag kategori-tag-white">
                    {{ Str::upper($post->kategori->Judul ?? $post->kategori->judul ?? 'Informasi') }}
                </span>
                <h1 class="font-bold text-[#F8F3E1]" style="font-size: 32px; line-height: 1.3; margin-top: 12px; max-width: 720px;">{{ $post->judul }}</h1>
                <div class="meta-row">
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        {{ $post->created_at->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-[1130px] mx-auto content-grid">
        <div class="content-main">
            <div class="article-body">
                <div id="Content-wrapper" style="color: #383F1C; line-height: 1.8;">
                    {!! $post->isi !!}
                </div>
            </div>

            @if($allPhotos->isNotEmpty())
            <div class="gallery-section">
                <div class="article-body" style="padding: 28px;">
                    <h3 class="gallery-section-title">Galeri Foto ({{ $allPhotos->count() }})</h3>
                    <div class="photo-grid">
                        @foreach($allPhotos as $foto)
                            <div class="photo-grid-item" onclick="openLightbox('{{ asset('storage/' . $foto->file) }}')">
                                <img src="{{ asset('storage/' . $foto->file) }}" alt="Galeri" loading="lazy" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="content-sidebar">
            <div class="sidebar-card">
                <div class="sidebar-title">Kategori</div>
                <span class="kategori-tag">
                    {{ $post->kategori->Judul ?? $post->kategori->judul ?? 'Umum' }}
                </span>
            </div>
        </div>
    </section>

    <footer style="margin-top: 80px; background: #383F1C; padding: 40px 0;">
        <div class="max-w-[1130px] mx-auto flex justify-between items-center px-4">
            <div class="flex items-center" style="gap: 12px;">
                <img src="{{ asset('assets/images/icons/download.jpg.jpeg') }}" alt="icon" style="width: 32px; height: 32px; border-radius: 50%;" />
                <p class="footer-copy">&copy; {{ date('Y') }} SMK Al Hafidz Leuwiliang. All rights reserved.</p>
            </div>
            <p class="footer-credit"><strong>PPLG Al-Hafidz</strong> · Uji Kompetensi Keahlian</p>
        </div>
    </footer>

    <div id="lightbox" onclick="closeLightbox()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center; cursor: zoom-out;">
        <img id="lightbox-img" src="" style="max-width: 90%; max-height: 90vh; object-fit: contain; border: 3px solid #E7E1C5; border-radius: 12px;" />
    </div>

    <script>
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').style.display = 'flex';
            document.body.style.overflow = 'hidden'; 
        }
        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
            document.body.style.overflow = ''; 
        }
    </script>
</body>
</html>