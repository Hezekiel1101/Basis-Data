<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kebon Sirih 1958 - Legenda Kuliner Jakarta</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        :root {

            /* WARNA DISESUAIKAN DASHBOARD */

            --primary: #f97316; /* Orange dashboard */

            --primary-hover: #ea580c;

            --dark-bg: #2d241e; /* Cokelat sidebar dashboard */

            --darker-bg: #fdfaf3; /* Krem body dashboard */

            --card-bg: #ffffff;

            --border: #e7e2d8;

            --text-dark: #1c1917;

            --text-light: #fdfaf3;

        }



        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }

        body { background-color: var(--darker-bg); color: var(--text-dark); line-height: 1.6; }



        /* NAVBAR */

        nav {

            position: fixed; top: 0; width: 100%; padding: 15px 5%;

            display: flex; justify-content: space-between; align-items: center;

            background: rgba(253, 250, 243, 0.9); backdrop-filter: blur(12px); z-index: 1000;

            border-bottom: 1px solid var(--border);

        }

        .nav-logo img {

            height: 55px; /* Ukuran logo diatur di sini */

            width: auto;

            border-radius: 12px;

            object-fit: contain;

        }

        .nav-links a { color: var(--text-dark); text-decoration: none; margin-left: 30px; font-size: 14px; font-weight: 700; transition: 0.3s; }

        .nav-links a:hover { color: var(--primary); }

        .btn-order { background: var(--primary); padding: 12px 24px; border-radius: 50px; font-weight: 800; transition: 0.3s; text-decoration: none; color: #fff; }

        .btn-order:hover { background: var(--primary-hover); transform: scale(1.05); }



        /* HERO SECTION */

        .hero {

            height: 100vh;

            background: linear-gradient(rgba(45, 36, 30, 0.6), rgba(45, 36, 30, 0.85)),

                        url('https://asset.kompas.com/crops/dX69KC8EfuV-5VDiDFlSjR4CQgI=/0x346:1000x1013/1200x800/data/photo/2020/04/03/5e863ae043415.jpg');

            background-size: cover; background-position: center;

            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;

            color: var(--text-light);

        }

        .hero h1 { font-size: clamp(3rem, 8vw, 6rem); font-weight: 800; text-transform: uppercase; line-height: 0.9; }

        .hero h1 span { color: var(--primary); }

        .hero p { max-width: 700px; margin: 20px 0 40px; opacity: 0.9; font-size: 1.1rem; }



        /* SECTION STYLING */

        section { padding: 100px 10%; }

        .section-title { text-align: center; margin-bottom: 60px; }

        .section-title h2 { font-size: 2.5rem; font-weight: 800; margin-bottom: 10px; color: var(--text-dark); }

        .section-title h2 span { color: var(--primary); }

        .section-title .line { width: 80px; height: 4px; background: var(--primary); margin: 0 auto; border-radius: 2px; }



        /* ABOUT SECTION */

        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center; }

        .about-content h3 { font-size: 2rem; color: var(--primary); margin-bottom: 20px; }

        .about-content p { color: #d1d5db; }

        .stats { display: flex; gap: 40px; margin-top: 30px; }

        .stat-item h4 { font-size: 2.5rem; color: var(--primary); }

        .stat-item p { color: var(--text-light); opacity: 0.8; }



        /* MENU SECTION */

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }

        .menu-card { background: var(--card-bg); padding: 40px; border-radius: 24px; border: 1px solid var(--border); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

        .menu-card:hover { border-color: var(--primary); transform: translateY(-5px); }

        .menu-item { display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px dashed var(--border); padding-bottom: 10px; color: var(--text-dark); }

        .price { color: var(--primary); font-weight: 800; }



        /* LOKASI SECTION */

        .lokasi-container {

            display: grid; grid-template-columns: 1fr 1.5fr;

            background: var(--card-bg); border-radius: 30px; overflow: hidden;

            border: 1px solid var(--border); margin-top: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);

        }

        .lokasi-text { padding: 50px; display: flex; flex-direction: column; justify-content: center; color: var(--text-light); }

        .lokasi-map { min-height: 450px; background: #eee; position: relative; }

        .lokasi-map iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }



        /* FOOTER */

        footer { background: var(--dark-bg); padding: 80px 10% 40px; color: var(--text-light); }

        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 50px; margin-bottom: 50px; }

       

        /* LOGIN FLOATING BUTTON */

        .login-float { position: fixed; bottom: 30px; right: 30px; background: var(--dark-bg); color: #fff; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 800; box-shadow: 0 10px 25px rgba(0,0,0,0.2); z-index: 999; transition: 0.3s; border: 2px solid var(--primary); }

        .login-float:hover { background: var(--primary); transform: translateY(-5px); }



        @media (max-width: 992px) {

            .about-grid, .lokasi-container { grid-template-columns: 1fr; }

            .nav-links { display: none; }

        }

    </style>

</head>

<body>



    <nav>

        <div class="nav-logo">

            <img src="Screenshot.png" alt="Logo Kebon Sirih 1958">

        </div>

        <div class="nav-links">

            <a href="#home">Home</a>

            <a href="#about">Tentang</a>

            <a href="#menu">Menu</a>

            <a href="#lokasi">Lokasi</a>

            <a href="login.php" class="btn-order">Login Petugas</a>

        </div>

    </nav>



    <section id="home" class="hero">

        <p style="letter-spacing: 4px; font-weight: 700; color: var(--primary);">Didirikan 1958</p>

        <h1>LEGENDA<span> KULINER</span></h1>

        <p>Pelopor nasi goreng kambing legendaris sejak 1958. Menggunakan resep warisan keluarga yang kaya rempah, menghasilkan aroma khas nan kuat. Daging kambing pilihan dimasak empuk dan bebas bau, diolah dengan teknik memasak wajan jumbo yang menjadi tradisi ikonik.</p>

        <div style="display:flex; gap:20px;">

            <a href="#menu" class="btn-order" style="padding: 18px 45px;">Lihat Menu</a>

            <a href="login.php" style="text-decoration:none; color:#fff; border: 2px solid var(--primary); padding: 18px 45px; border-radius:50px; font-weight: 700; transition: 0.3s;">Login Petugas</a>

        </div>

    </section>



    <section id="about" style="background: var(--dark-bg);">

        <div class="about-grid">

            <div class="about-content">

                <h3>Warisan Haji Nein</h3>

                <p>Didirikan pada tahun 1958, kami memulai perjalanan dari sebuah kedai sederhana di Jalan Sabang sebelum menetap di Kebon Sirih. Kekuatan kami terletak pada resep keluarga warisan sejak 1958 yang kaya akan bumbu rempah. Cita rasa khas kami yang menghasilkan aroma dan rasa 'medok' yang otentik.

                <br><br>

                Kami menjaga tradisi memasak massal dalam wajan super jumbo, memastikan setiap butir nasi terbalut bumbu yang kaya (medok) dan daging kambing kualitas nomor satu yang diolah segar setiap hari.</p>

                <div class="stats">

                    <div class="stat-item"><h4>600+</h4><p>Porsi / Hari</p></div>

                </div>

            </div>

            <div class="about-img">

                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c4/Nasi_Goreng_Kambing_Kebon_Sirih_Jakarta_1.jpg" style="width:100%; border-radius:30px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">

            </div>

        </div>

    </section>



    <section id="menu">

        <div class="section-title">

            <h2>Daftar <span>Menu</span></h2>

            <div class="line"></div>

        </div>

        <div class="menu-grid">

            <div class="menu-card">

                <h3 style="color:var(--primary)">Menu Andalan</h3><br>

                <div class="menu-item"><span>Nasi Goreng Kambing</span><span class="price">38K</span></div>

                <div class="menu-item"><span>Nasi Goreng Sosis + Bakso</span><span class="price">45K</span></div>

                <div class="menu-item"><span>Nasi Goreng Original </span><span class="price">29K</span></div>

            </div>

            <div class="menu-card">

                <h3 style="color:var(--primary)">Sate & Lainnya</h3><br>

                <div class="menu-item"><span>Sop Kambing </span><span class="price">50K</span></div>

                <div class="menu-item"><span>Sate Kambing</span><span class="price">55K</span></div>

                <div class="menu-item"><span>Sate Hati Kambing</span><span class="price">55K</span></div>

            </div>

        </div>

    </section>



    <section id="lokasi" style="background: var(--dark-bg);">

        <div class="section-title">

            <h2 style="color: #fff;">Lokasi <span>Kami</span></h2>

            <div class="line"></div>

        </div>

        <div class="lokasi-container">

            <div class="lokasi-text" style="background: var(--dark-bg);">

                <h3 style="color:var(--primary); margin-bottom: 15px;">Pusat Menteng</h3>

                <p style="margin-bottom: 20px; opacity: 0.8;">Nikmati pengalaman otentik melihat langsung proses masak di wajan raksasa kami.</p>

                <p><strong>Alamat:</strong><br>Jl. Kebon Sirih No.3, Menteng, Jakarta Pusat.</p><br>

                <p><strong>Operasional:</strong><br>10.00 – 00.00 WIB</p><br>

                <a href="https://maps.google.com" target="_blank" class="btn-order">Buka di Maps</a>

            </div>

            <div class="lokasi-map">

                <iframe

                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6573787711466!2d106.8248356!3d-6.1765997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f428d087b7a5%3A0x6e262102f9012a64!2sNasi%20Goreng%20Kambing%20Kebon%20Sirih!5e0!3m2!1sid!2sid!4v1712560000000!5m2!1sid!2sid"

                    allowfullscreen=""

                    loading="lazy"

                    referrerpolicy="no-referrer-when-downgrade">

                </iframe>

            </div>

        </div>

    </section>



    <footer>

        <div class="footer-grid">

            <div class="footer-logo">

                <img src="Screenshot.png" style="height: 60px; margin-bottom: 20px; border-radius: 10px;">

                <p style="opacity: 0.6;">Melestarikan cita rasa kuliner nusantara dengan dedikasi dan rempah terbaik sejak 1958.</p>

            </div>

            <div>

                <h4 style="color:var(--primary)">Kontak</h4><br>

                <p>WA: +62 811-1907-75</p>

                <p>Jl. Kebon Sirih No.3, Menteng</p>

            </div>

            <div>

                <h4 style="color:var(--primary)">Social Media</h4><br>

                <p>Instagram: @nasgorkebonsirih</p>

                <p>TikTok: @nasgorkebonsirih</p>

            </div>

        </div>

        <p style="text-align: center; opacity: 0.3; font-size: 12px; padding-top: 40px;">&copy; 2026 Kebon Sirih 1958. All rights reserved.</p>

    </footer>



</body>

</html> 

