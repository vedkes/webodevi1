<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Randevu Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-primary { background: #4e73df; border: none; border-radius: 8px; padding: 10px; }
        .btn-primary:hover { background: #2e59d9; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h3 class="text-center mb-4 text-primary">Yeni Üye Kaydı</h3>
                <form action="<?= base_url('giris/kaydet'); ?>" method="post">
                    <div class="mb-3">
                      <label class="form-label fw-label">T.C. Kimlik Numarası</label>
                      <input type="text" name="tc_no" class="form-control" maxlength="11" placeholder="" required>
                   </div>
                    <div class="mb-3">
                        <label class="form-label">Kullanıcı Adı</label>
                        <input type="text" name="kullanici_adi" class="form-control" placeholder="" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-posta Adresi</label>
                        <input type="email" name="eposta" class="form-control" placeholder=" " required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Şifre</label>
                        <input type="password" name="sifre" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Hesap Oluştur</button>
                </form>
                <div class="text-center mt-3">
                    <small>Zaten üye misiniz? <a href="<?= base_url('giris'); ?>">Giriş Yap</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>