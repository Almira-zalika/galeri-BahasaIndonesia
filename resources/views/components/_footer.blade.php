<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-card">

        {{-- Top Section --}}
        <div class="footer-top">

            {{-- Left: Brand + Description --}}
            <div class="footer-brand-col">
                <a href="{{ route('home') }}" class="footer-brand">
                    <img src="{{ asset('assets/images/icons/download.jpg.jpeg') }}" alt="SMK Al Hafidz Leuwiliang" class="footer-brand-logo" />
                    <span class="footer-brand-name">GALERI BAHASA INDONESIA</span>
                </a>

                <p class="footer-description">
                    Galeri Pembelajaran Bahasa Indonesia — tempat dokumentasi karya, informasi, dan kegiatan siswa SMK Al Hafidz Leuwiliang.
                </p>

                <blockquote class="footer-quote">
                    "Menulis adalah bekerja untuk keabadian."
                    <cite>— Pramoedya Ananta Toer</cite>
                </blockquote>
            </div>

            {{-- Right: Link Columns --}}
            <div class="footer-nav-columns">
                <div class="footer-nav-col">
                    <h4 class="footer-nav-heading">Navigasi</h4>
                    <a href="{{ route('home') }}#Galeri-Sekolah" class="footer-nav-link">Galeri Sekolah</a>
                    <a href="{{ route('home') }}#Informasi-Terkini" class="footer-nav-link">Informasi</a>
                    <a href="{{ route('home') }}#Pojok-Literasi" class="footer-nav-link">kutipan</a>
                    <a href="{{ route('home') }}#Peta-Sekolah" class="footer-nav-link">Peta Sekolah</a>
                </div>

            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="footer-bottom">
            <p class="footer-copy">&copy; {{ date('Y') }} SMK Al Hafidz Leuwiliang. All rights reserved.</p>
            <p class="footer-credit"><strong>PPLG Al-Hafidz</strong> · Uji Kompetensi Keahlian</p>
        </div>

    </div>
</footer>