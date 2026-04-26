<div id="Informasi-Terkini" style="flex: 0 0 66.6%; display: flex; flex-direction: column; gap: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <span class="section-badge" style="background: #E7E1C5; color: #383F1C; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;">INFORMASI TERKINI</span>
            <h2 style="color: #383F1C; font-size: 22px; font-weight: 700; margin-top: 8px;">Berita & Prestasi Terbaru</h2>
        </div>
        <a href="{{ route('post.index') }}" style="color: #383F1C; font-weight: 600; text-decoration: none; font-size: 14px;" class="view-all-link">Lihat Semua →</a>
    </div>

    <div style="display: flex; gap: 20px;">
        @forelse($posts->take(2) as $post)
            @php
                $thumbnail = null;
                if ($post->galeris->isNotEmpty() && $post->galeris->first()->fotos->isNotEmpty()) {
                    $thumbnail = $post->galeris->first()->fotos->first()->file;
                }
            @endphp

            <a href="{{ route('post.show', $post) }}" class="card-news" style="width: 50%; text-decoration: none; color: inherit;">
                
                <div class="news-card-inner">
                    
                    <div class="news-thumb">
                        <span class="card-badge">
                            {{ $post->kategori->Judul ?? $post->kategori->judul ?? 'UMUM' }}
                        </span>
                        
                        <img src="{{ $thumbnail ? asset('storage/' . $thumbnail) : asset('assets/images/thumbnails/th-building.png') }}" 
                             class="news-img" 
                             style="width: 100%; height: 100%; object-fit: cover;" />
                    </div>

                    <div style="padding: 0 4px;">
                        <h3 style="font-size: 15px; font-weight: 700; margin: 0; color: #383F1C; line-height: 1.4;">
                            {{ $post->judul }}
                        </h3>
                        <p style="color: #A3A6AE; font-size: 12px; margin-top: 8px; display: flex; align-items: center; gap: 6px;">
                            <i class="far fa-calendar"></i> {{ $post->created_at->translatedFormat('d M, Y') }}
                        </p>
                    </div>
                </div>
            </a>
        @empty
            <div style="width: 100%; padding: 40px; text-align: center; color: #A3A6AE;">Belum ada informasi terbaru</div>
        @endforelse
    </div>
</div>