<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Randevu Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #4e73df; /* Görseldeki mavi arka plan */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 3rem;
            border-radius: 30px; /* Yumuşatılmış köşeler */
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .login-title {
            color: #333;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
        }
        .btn-login {
            background-color: #0d6efd; /* Görseldeki mavi buton */
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-weight: bold;
            width: 100%;
            color: white;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #0b5ed7;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }
        .footer-links {
            margin-top: 25px;
            color: #666;
            font-size: 0.95rem;
        }
        .admin-access {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .admin-link {
            color: #e74a3b; /* Admin için dikkat çekici kırmızı tonu */
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .admin-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <h1 class="login-title">Hoş Geldiniz</h1> <?php if($this->input->get('hata')): ?>
        <div class="alert alert-danger py-2 small">Kullanıcı adı veya şifre hatalı!</div>
    <?php endif; ?>

    <?php if($this->input->get('kayit') == 'basarili'): ?>
        <div class="alert alert-success py-2 small">Kayıt başarılı! Giriş yapabilirsiniz.</div>
    <?php endif; ?>

    <form action="<?= base_url('giris/oturum_ac'); ?>" method="post">
        <div class="mb-3 text-start">
            <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı Adı" required>
        </div>
        <div class="mb-3 text-start">
            <input type="password" name="sifre" class="form-control" placeholder="Şifre" required>
        </div>
        
        <button type="submit" class="btn btn-login">GİRİŞ YAP</button>
    </form>

    <div class="footer-links">
        <p>Henüz hesabınız yok mu? <a href="<?= base_url('giris/kayit'); ?>" class="text-decoration-none fw-bold">Kayıt Olun</a></p> </div>

    <div class="admin-access">
        <a href="<?= base_url('admin'); ?>" class="admin-link">
            <i class="bi bi-shield-lock-fill me-1"></i> Yönetici Paneli Girişi
        </a>
    </div>
</div>

</body>
</html>