<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi Kami - Kebon Sirih 1958</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            /* PALET TEMA GELAP PREMIUM */
            --bg-dark: #0a0a0a; /* Hitam pekat */
            --card-dark: #161616; /* Abu tua buat kartu/sidebar */
            --accent: #e67e22; /* Oranye Kebon Sirih */
            --text-main: #ffffff;
            --text-muted: #aaaaaa;
            --border: #262626;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; scroll-behavior: smooth; }
        
        body { background-color: var(--bg-dark); color: var(--text-main); min-height: 100vh; padding: 60px 5%; overflow-x: hidden; }

        /* HEADER JUDUL */
        .page-header { text-align: center; margin-bottom: 70px; }
        .page-header h1 { font-size: 3rem; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: -1px; }

        /* GRID LOKASI - 2 KOLOM (KIRI DAFTAR, KANAN MAPS) */
        .location-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 Kolom Seimbang */
            gap: 50px;
            max-width: 1400px;
            margin: 0 auto;
            align-items: start;
        }

        /* KOLOM KIRI: DAFTAR CABANG */
        .branch-list { display: flex; flex-direction: column; gap: 20px; }

        .branch-card {
            background: var(--card-dark);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        /* GARIS OREN AKTIF DI PUSAT (REFERENSI) */
        .branch-card.active { border-left: 5px solid var(--accent); border-color: var(--accent); }

        .branch-card:hover { transform: translateY(-5px); border-color: #333; }

        .branch-card h3 { font-size: 1.5rem; color: #fff; font-weight: 700; margin-bottom: 10px; }
        .branch-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
        .branch-card .maps-link { display: inline-block; margin-top: 20px; color: var(--accent); text-decoration: none; font-size: 14px; font-weight: 600; }
        .branch-card .maps-link:hover { color: #fff; }

        /* KOLOM KANAN: MAPS STICKY */
        .maps-column {
            background: var(--card-dark);
            padding: 20px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            /* BIKIN MAPS NEMPEL PAS DISCROLL */
            position: sticky; top: 50px; 
        }

        /* HEADER MAPS - TOMBOL 'OPEN IN MAPS' */
        .maps-header { display: flex; justify-content: flex-start; margin-bottom: 15px; }
        .btn-open-maps { background: #fff; color: #000; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; }
        .btn-open-maps i { margin-left: 10px; }

        /* MAPS IFRAME - SEKARANG ADA GAMBARNYA SOB! */
        .maps-column iframe {
            width: 100%;
            height: 600px;
            border: none;
            border-radius: 15px;
            display: block;
        }

        footer { margin-top: 100px; text-align: center; color: var(--text-muted); font-size: 14px; }

        /* RESPONSIVE: DAFTAR CABANG DI BAWAH MAPS PAS MOBILE */
        @media (max-width: 1100px) {
            .location-grid { grid-template-columns: 1fr; }
            .maps-column { position: static; margin-bottom: 40px; }
            .page-header h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <div class="page-header">
        <h1>Lokasi Kami</h1>
    </div>

    <div class="location-grid">
        
        <div class="branch-list">
            
            <div class="branch-card active">
                <h3>Pusat (Kebon Sirih)</h3>
                <p>Jl. Kebon Sirih No.3, Kec. Menteng, Jakarta Pusat, 10340</p>
                <a href="https://goo.gl/maps/kebonsirihpusat" target="_blank" class="maps-link">Lihat di Google Maps</a>
            </div>

            <div class="branch-card">
                <h3>Cabang Kebon Sirih Barat</h3>
                <p>Jl. Kebon Sirih Barat I Dalam No.9, RT.3/RW.2</p>
            </div>

            <div class="branch-card">
                <h3>Cabang H. Agus Salim</h3>
                <p>Jl. H. Agus Salim No.41B, RT.6/RW.1</p>
            </div>

            <div class="branch-card">
                <h3>Cabang H. Jaman Kecil</h3>
                <p>Jl. H. Jaman Kecil No.21, RT.1/RW.1</p>
            </div>
            
        </div>

        <div class="maps-column">
            <div class="maps-header">
                <a href="https://goo.gl/maps/kebonsirihpusat" target="_blank" class="btn-open-maps">Open in Maps <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
            
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.576882200832!2d106.82736171540864!3d-6.18733229552068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f41a02b8d0e7%3A0x6a55f5fb899046a5!2sNasi%20Goreng%20Kambing%20Kebon%20Sirih!5e0!3m2!1sid!2sid!4v1680500000000!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </div>

    <footer>
        &copy; 2026 Nasi Goreng Kambing Kebon Sirih. All Rights Reserved.
    </footer>

</body>
</html>