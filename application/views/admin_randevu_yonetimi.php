<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli - Randevu Yönetimi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7fc; font-family: 'Segoe UI', sans-serif; }
        .admin-container { margin-top: 50px; margin-bottom: 50px; }
        .table-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; }
        .card-header { background: #4e73df; color: white; padding: 1.5rem; border: none; }
        .badge-pending { background-color: #f6c23e; color: #fff; }
        .badge-approved { background-color: #1cc88a; color: #fff; }
        .badge-rejected { background-color: #e74a3b; color: #fff; }
        .btn-action { border-radius: 8px; transition: 0.3s; }
    </style>
</head>
<body>

<div class="container admin-container">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="fw-bold text-dark">Randevu Yönetim Paneli</h2>
            <p class="text-muted">Sistemdeki randevuları buradan yönetebilirsiniz.</p>
        </div>
        <div class="col-auto">
            <a href="<?= base_url('admin/cikis'); ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4">
                <i class="bi bi-box-arrow-right me-2"></i>Güvenli Çıkış
            </a>
        </div>
    </div>

    <?php if($this->session->flashdata('mesaj')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?= $this->session->flashdata('mesaj'); ?></div>
    <?php endif; ?>

    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-list-stars me-2"></i>Randevu Listesi</h5>
            <span class="badge bg-light text-primary"><?= count($randevular); ?> Kayıt Bulundu</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Hasta Adı</th>
                        <th>Bölüm / Doktor</th>
                        <th>Tarih & Saat</th>
                        <th>Durum</th>
                        <th class="text-center">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($randevular)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Henüz randevu kaydı bulunmuyor.</td></tr>
                    <?php else: ?>
                        <?php foreach($randevular as $r): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= $r->kullanici_adi; ?></div> <small class="text-muted text-uppercase">Hasta ID: #<?= $r->kullanici_id; ?></small> </td>
                            <td>
                                <div class="fw-bold text-primary small text-uppercase"><?= $r->poliklinik_adi; ?></div>
                                <div class="small text-muted"><?= $r->doktor_adi; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= date('d.m.Y', strtotime($r->randevu_tarihi)); ?></div> <div class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i><?= substr($r->randevu_saati, 0, 5); ?></div> </td>
                            <td>
                                <?php 
                                    $statusClass = 'badge-pending';
                                    if($r->durum == 'Onaylandı') $statusClass = 'badge-approved';
                                    if($r->durum == 'Reddedildi') $statusClass = 'badge-rejected';
                                ?>
                                <span class="badge <?= $statusClass; ?> py-2 px-3"><?= $r->durum; ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="<?= base_url('admin/durum_degistir/'.$r->id.'/onay'); ?>" class="btn btn-sm btn-success btn-action" title="Onayla">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <a href="<?= base_url('admin/durum_degistir/'.$r->id.'/red'); ?>" class="btn btn-sm btn-danger btn-action" title="Reddet">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>