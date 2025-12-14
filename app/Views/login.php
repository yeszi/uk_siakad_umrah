<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD FTTK</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Background Biru Glossy Gelap */
            background: radial-gradient(circle at 10% 20%, rgb(0, 50, 100) 0%, rgb(0, 0, 30) 90%);
            overflow: hidden;
        }

        /* Container Utama */
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            position: relative;
            z-index: 10;
            
            /* Efek Kaca */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.4);
            border-left: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .login-header h2 {
            color: #fff;
            margin-bottom: 5px;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
            margin-left: 10px;
        }

        .input-group {
            position: relative;
        }

        /* SVG Icon Styling */
        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            fill: #333; /* Warna Ikon Gelap */
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px; /* Space untuk ikon */
            border-radius: 50px;
            border: none;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            
            /* FIX MASALAH WARNA: */
            /* Kita buat background agak putih supaya teks hitam terbaca jelas */
            background: rgba(255, 255, 255, 0.9); 
            color: #333; /* Warna Teks Hitam (Pasti kelihatan) */
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: #ffffff;
            box-shadow: 0 0 15px rgba(0, 198, 255, 0.6); /* Glow Biru saat aktif */
            transform: scale(1.02);
        }

        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 114, 255, 0.4);
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 198, 255, 0.6);
        }

        .error-message {
            background: rgba(255, 50, 50, 0.8);
            color: white;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        /* Dekorasi Bola Cahaya */
        .shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            z-index: 1;
        }
        .shape-1 { top: -60px; left: -60px; width: 200px; height: 200px; background: #00c6ff; opacity: 0.6; }
        .shape-2 { bottom: -60px; right: -60px; width: 200px; height: 200px; background: #0072ff; opacity: 0.6; }

    </style>
</head>
<body>

    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <div class="login-container">
        <div class="login-header">
            <h2>SIAKAD FTTK</h2>
            <p>Silakan Login</p>
        </div>
        
        <?php 
        $session = session();
        $error = $session->getFlashdata('error');
        if($error){
            echo '<div class="error-message">' . esc($error) . '</div>';
        }
        ?>

        <form action="<?= base_url('/login') ?>" method="POST"> 
            <?= csrf_field(); ?>
            
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-group">
                    <svg class="input-icon" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    
                    <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan Username" required autocomplete="off">
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <svg class="input-icon" viewBox="0 0 24 24">
                        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                    </svg>

                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
            </div>
            
            <button type="submit" class="btn">LOGIN MASUK</button>
            
            <div style="margin-top: 20px; font-size: 0.8rem; color: rgba(255,255,255,0.5);">
                &copy; <?= date('Y'); ?> FTTK Secured
            </div>
        </form>
    </div>

</body>
</html>