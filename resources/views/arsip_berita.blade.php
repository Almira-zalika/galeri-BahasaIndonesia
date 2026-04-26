<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <title>Arsip Informasi — SMK Al Hafidz Leuwiliang</title>
</head>
<body class="font-[Poppins] bg-[#F9F9FC]"> @include('components._navbar')

    <div style="padding: 60px 0;">
        <div class="container mx-auto" style="max-width: 1130px; padding: 0 20px;">

            <div style="text-align: center; margin-bottom: 50px;">
                <span class="section-badge">ARSIP INFORMASI</span>
                <h1 class="section-title" style="font-size: 32px;">Semua Berita & Prestasi</h1>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 24px;">
                @forelse($posts as $post)
                    @php
                        $thumbnail = null;
                        if ($post->galeris->isNotEmpty() && $post->galeris->first()->fotos->isNotEmpty()) {
                            $thumbnail = $post->galeris->first()->fotos->first()->file;
                        }
                    @endphp
                    
                    <div style="flex: 1 1 calc(33.333% - 16px); min-width: 300px;">
                        <a href="{{ route('post.show', $post) }}" class="card-news">
                            <div class="news-card-inner">
                                <div class="news-thumb">
                                    <img src="{{ $thumbnail ? asset('storage/' . $thumbnail) : asset('assets/images/thumbnails/th-building.png') }}" 
                                         class="news-img w-full h-full object-cover" 
                                         alt="{{ $post->judul }}" />
                                    
                                    <span class="card-badge">
                                        {{ $post->kategori->Judul ?? $post->kategori->judul ?? 'Umum' }}
                                    </span>
                                </div>

                                <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 4px;">
                                    <h3 style="font-size: 16px; font-weight: 700; color: #383F1C; line-height: 1.4;" class="two-lines">
                                        {{ $post->judul }}
                                    </h3>
                                    <p style="color: rgba(56, 63, 28, 0.5); font-size: 13px;">
                                        {{ $post->created_at->translatedFormat('d M, Y') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div style="width: 100%; text-align: center; padding: 40px;">
                        <p style="color: #383F1C; opacity: 0.5;">Belum ada postingan yang diterbitkan.</p>
                    </div>
                @endforelse
            </div>

            <hr style="margin: 60px 0 40px; border: 0; border-top: 1px solid #E7E1C5;">

            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="nav-cta" style="padding: 12px 32px;">
                    <span>←</span> Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    @include('components._footer')

</body>
</html>