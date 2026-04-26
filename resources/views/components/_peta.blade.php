<section id="Peta-Sekolah" class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
    <div class="text-center" style="margin-bottom: 28px;">
        <span class="section-badge">Update Lokasi</span>
        <h2 class="section-title">Lokasi SMK Al-Hafidz <br>Leuwiliang</h2>
    </div>

    <div class="bg-white overflow-hidden flex" style="border-radius: 24px; box-shadow: 0 8px 30px rgba(56, 63, 28, 0.08); border: 1px solid #E7E1C5;">
        
        <div class="flex flex-col justify-center" style="width: 40%; padding: 48px 40px; gap: 16px; background: #FFFFFF; border-radius: 24px 0 0 24px;">
            <h3 class="font-bold" style="font-size: 20px; color: #383F1C;">Kunjungi Kami</h3>
            <p style="font-size: 13px; line-height: 1.7; color: #383F1C;">
                 Jelajahi denah sekolah kami untuk menemukan ruang kelas, laboratorium komputer, perpustakaan, hingga fasilitas olahraga dengan mudah.
            </p>
            
            <a href="https://www.google.com/maps/search/?api=1&query=SMK+Al+Hafidz+Leuwiliang&query_place_id=ChIJY4slmlLXaS4R5IRVAkHp1CU" target="_blank" 
               class="peta-btn"
               style="width: fit-content; margin-top: 8px; display: inline-flex; align-items: center; gap: 8px; background: #383F1C; color: #B0BC8F; padding: 10px 24px; border-radius: 30px; text-decoration: none; font-weight: 700; transition: all 0.3s ease; font-size: 13px;">
                Buka di Google Maps ↗
            </a>
        </div>
        
        <div style="width: 60%; height: 380px; overflow: hidden; position: relative; background: #E7E1C5;">
            <img src="{{ asset('assets/images/peta-smk-alhafidz.png') }}" 
                 alt="Peta Lokasi SMK Al Hafidz Leuwiliang" 
                 style="width: 100%; height: 100%; object-fit: cover;">
            
            
            </div>
        </div>
    </div>
</section>

<style>
    /* Hover Effect sesuai palet Forest & Gold */
    .peta-btn:hover {
        background: #B0BC8F !important;
        color: #383F1C !important;
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(56, 63, 28, 0.2);
    }
</style>