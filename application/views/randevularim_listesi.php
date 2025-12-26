<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Geçmişim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7fc; font-family: 'Segoe UI', sans-serif; }
        .header-section { background-color: #3b5bdb; color: white; padding: 40px 0 80px 0; }
        .content-card { 
            background: white; 
            border-radius: 20px; 
            margin-top: -50px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: none;
        }
        .table thead th { 
            border-bottom: 2px solid #f8f9fa; 
            text-transform: uppercase; 
            font-size: 0.85rem; 
            letter-spacing: 1px;
            color: #6c757d;
        }
        /* Durum Rozetleri - Görseldeki Tasarım */
        .status-badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .bg-success-light { background-color: #e6fffa; color: #059669; border: 1px solid #34d399; }
        .bg-warning-light { background-color: #fffbeb; color: #d97706; border: 1px solid #fbbf24; }
        .bg-danger-light { background-color: #fef2f2; color: #dc2626; border: 1px solid #f87171; }
        
        .btn-action { border-radius: 12px; font-weight: 600; transition: 0.3s; }
    </style>
</head>
<body>

<div class="header-section">
    <div class="container">
        <h1 class="fw-bold">Randevu Geçmişim</h1> <p class="opacity-75">Tüm randevularınızı buradan takip edebilirsiniz.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="card content-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="<?= base_url('giris/randevu_paneli'); ?>" class="btn btn-primary btn-action px-4">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Randevu
                </a>
                <a href="<?= base_url('giris/cikis'); ?>" class="btn btn-outline-danger btn-action px-4">
                    <i class="bi bi-box-arrow-right me-2"></i>Çıkış
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tarih & Saat</th>
                            <th>Poliklinik / Doktor</th>
                            <th>Notlar</th>
                            <th class="text-center">Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($randevular)): ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">Henüz bir randevu kaydınız bulunmuyor.</td></tr>
                        <?php else: ?>
                            <?php foreach($randevular as $r): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= date('d.m.Y', strtotime($r->randevu_tarihi)); ?></div> <small class="text-muted"><i class="bi bi-clock me-1"></i><?= substr($r->randevu_saati, 0, 5); ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary small text-uppercase"><?= $r->poliklinik_adi; ?></div>
                                    <div class="text-muted small"><?= $r->doktor_adi; ?></div>
                                </td>
                                <td class="text-muted small italic">
                                    <?= !empty($r->notlar) ? $r->notlar : '<i>Not eklenmedi.</i>'; ?> </td>
                                <td class="text-center">
                                    <?php if($r->durum == 'Onaylandı'): ?>
                                        <div class="status-badge bg-success-light">
                                            <i class="bi bi-check2-circle"></i> Onaylandı
                                        </div>
                                    <?php elseif($r->durum == 'Reddedildi'): ?>
                                        <div class="status-badge bg-danger-light">
                                            <i class="bi bi-x-circle"></i> Reddedildi
                                        </div>
                                    <?php else: ?>
                                        <div class="status-badge bg-warning-light">
                                            <i class="bi bi-hourglass-split"></i> Bekliyor
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>