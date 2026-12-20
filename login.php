<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kebon Sirih System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --accent: #f97316; 
            --dark-wood: #2d241e; 
            --text-main: #1c1917;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: url('https://asset.kompas.com/crops/9Mv3lH9pW-4Tz_D-X9o0_z6o-0=/0x0:1000x1000/780x390/data/photo/2020/04/03/5e863ae043415.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 30px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.5);
            position: relative;
            z-index: 10;
        }

        .logo-img {
            height: 60px;
            margin-bottom: 20px;
            object-fit: contain;
        }

        .login-box h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark-wood);
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .login-box h2 span { color: var(--accent); }

        .login-box p {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--dark-wood);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 18px;
            color: var(--accent);
        }

        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            outline: none;
            transition: 0.3s;
            background: #fff;
        }

        .input-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: var(--accent);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: var(--dark-wood);
            transform: translateY(-2px);
        }

        /* FIX: Menambahkan display block dan cursor pointer */
        .back-link {
            display: inline-block;
            margin-top: 25px;
            font-size: 13px;
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            transition: 0.3s;
            cursor: pointer;
            position: relative;
            z-index: 20;
        }

        .back-link:hover { color: var(--accent); }
        .back-link i { margin-right: 5px; }
    </style>
</head>
<body>

<div class="login-box">
    <img src="Screenshot.png" class="logo-img" alt="Logo">
    
    <h2>Login <span>Sistem</span></h2>
    <p>Petugas Kebon Sirih</p>

    <form action="dashboard.php" method="POST">
        <div class="input-group">
            <label>Nama Petugas</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-user-circle"></i>
                <input type="text" name="username" placeholder="Masukkan ID Petugas" required>
            </div>
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="input-wrapper">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn-login">Masuk</button>
    </form>

    <a href="index.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>
</div>

</body>
</html>