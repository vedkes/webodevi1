<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Girişi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #4e73df; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; padding: 2.5rem; border-radius: 15px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .btn-admin { background-color: #e74a3b; border: none; font-weight: bold; width: 100%; color: white; padding: 12px; border-radius: 10px; }
        .btn-admin:hover { background-color: #c0392b; }
    </style>
</head>
<body>
<div class="login-card">
    <h3 class="text-center mb-4 fw-bold text-dark">Yönetici Girişi</h3>
    
    <?php if($this->input->get('hata')): ?>
        <div class="alert alert-danger py-2 small text-center">Hatalı yönetici bilgileri!</div>
    <?php endif; ?>

    <form action="<?= base_url('admin/giris_yap'); ?>" method="post">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Yönetici Adı" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Şifre" required>
        </div>
        <button type="submit" class="btn btn-admin">ADMİN OLARAK GİRİŞ YAP</button>
    </form>
    
    <div class="text-center mt-3">
        <a href="<?= base_url('giris'); ?>" class="small text-decoration-none">← Kullanıcı Girişine Dön</a>
    </div>
</div>
</body>
</html>