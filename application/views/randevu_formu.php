<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Al - Randevu Sistemi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .appointment-card { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .card-header { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; border-radius: 25px 25px 0 0 !important; border: none; }
        
        /* Modern Saat Butonları */
        .time-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 12px; }
        .time-item {
            padding: 12px; border: 2px solid #edf2f7; border-radius: 12px;
            text-align: center; cursor: pointer; font-weight: 600; transition: all 0.2s; background: white;
        }
        .time-item:hover:not(.disabled) { border-color: #4e73df; color: #4e73df; transform: scale(1.05); }
        .time-item.selected { background: #1cc88a !important; border-color: #1cc88a !important; color: white !important; box-shadow: 0 4px 10px rgba(28,200,138,0.3); }
        .time-item.disabled { background-color: #fee2e2; color: #ef4444; opacity: 0.6; cursor: not-allowed; border-color: #fecaca; }
        
        .form-label { font-weight: 700; color: #4e73df; margin-bottom: 10px; display: block; }
        .input-group-text { border-radius: 12px 0 0 12px; }
        .form-control, .form-select { border-radius: 12px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex justify-content-between mb-4">
                <a href="<?= base_url('giris/randevularim'); ?>" class="btn btn-white shadow-sm rounded-pill px-4 fw-bold">
                    <i class="bi bi-calendar3 text-primary me-2"></i> Randevularım
                </a>
                <a href="<?= base_url('giris/cikis'); ?>" class="btn btn-outline-danger rounded-pill px-4 fw-bold">Çıkış Yap</a>
            </div>

            <div class="card appointment-card">
                <div class="card-header text-center py-5">
                    <h2 class="fw-bold mb-0">Hızlı Randevu Sistemi</h2>
                    <p class="mb-0 opacity-75">Doktorunuzu ve size uygun zamanı seçin</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <form action="<?= base_url('giris/randevu_kaydet'); ?>" method="post" id="appointmentForm">
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-hospital me-1"></i> Poliklinik</label>
                                <select name="poliklinik_id" id="poliklinik" class="form-select form-select-lg shadow-sm" required>
                                    <option value="">Seçiniz...</option>
                                    <?php foreach($poliklinikler as $p): ?>
                                        <option value="<?= $p->id; ?>"><?= $p->poliklinik_adi; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-person-badge me-1"></i> Doktor</label>
                                <select name="doktor_id" id="doktor" class="form-select form-select-lg shadow-sm" required disabled>
                                    <option value="">Önce Poliklinik Seçin</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-calendar-event me-1"></i> Randevu Tarihi</label>
                            <div class="input-group input-group-lg shadow-sm">
                                <span class="input-group-text bg-white text-primary border-end-0"><i class="bi bi-calendar-date"></i></span>
                                <input type="text" name="tarih" id="tarihSecici" class="form-control bg-white border-start-0" placeholder="Tarih seçmek için tıklayın..." readonly required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-clock me-1"></i> Müsait Saatler</label>
                            <div class="time-grid" id="timePicker">
                                <?php 
                                $saatler = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'];
                                foreach($saatler as $s): 
                                ?>
                                <div class="time-item shadow-sm" data-time="<?= $s ?>"><?= $s ?></div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" name="saat" id="input_saat" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-chat-left-text me-1"></i> Ek Not (Opsiyonel)</label>
                            <textarea name="not" class="form-control shadow-sm" rows="2" placeholder="Belirtmek istediğiniz bir detay var mı?"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-lg fw-bold py-3 mt-3">
                            RANDEVUYU ONAYLA <i class="bi bi-chevron-right ms-2"></i>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/tr.js"></script>

<script>
$(document).ready(function() {
    // 1. Takvim Başlatma
    const fp = flatpickr("#tarihSecici", {
        locale: "tr",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "j F Y, l",
        minDate: "today",
        disable: [function(date) { return (date.getDay() === 0); }], // Pazar kapalı
        onChange: function() { saatleriGuncelle(); }
    });

    // 2. Poliklinik -> Doktor AJAX
    $('#poliklinik').on('change', function() {
        var pid = $(this).val();
        if(pid) {
            $.ajax({
                url: "<?= base_url('giris/doktorlari_getir_ajax'); ?>",
                type: "POST",
                data: {poliklinik_id: pid},
                dataType: "json",
                success: function(res) {
                    $('#doktor').empty().append('<option value="">Doktor Seçin</option>').prop('disabled', false);
                    $.each(res, function(k, v) {
                        $('#doktor').append('<option value="'+v.id+'">'+v.doktor_adi+'</option>');
                    });
                }
            });
        }
    });

    // 3. Doktor Değişince Saatleri Kontrol Et
    $('#doktor').on('change', function() { saatleriGuncelle(); });

    // 4. Saat Tıklama İşlemi
    $(document).on('click', '.time-item:not(.disabled)', function() {
        $('.time-item').removeClass('selected');
        $(this).addClass('selected');
        $('#input_saat').val($(this).data('time'));
    });

    // 5. Dolu Saatleri Sorgulama Fonksiyonu
    function saatleriGuncelle() {
        var drID = $('#doktor').val();
        var tarih = $('#tarihSecici').val();

        if(drID && tarih) {
            $.ajax({
                url: "<?= base_url('giris/dolu_saatleri_getir_ajax'); ?>",
                type: "POST",
                data: {doktor_id: drID, tarih: tarih},
                dataType: "json",
                success: function(doluSaatler) {
                    $('.time-item').each(function() {
                        var saat = $(this).data('time');
                        if(doluSaatler.includes(saat)) {
                            $(this).addClass('disabled').html(saat + '<br><small style="font-size:9px">DOLU</small>');
                        } else {
                            $(this).removeClass('disabled').removeClass('selected').html(saat);
                        }
                    });
                }
            });
        }
    }

    // 6. Form Doğrulama
    $('#appointmentForm').on('submit', function(e) {
        if($('#input_saat').val() == "") {
            alert("Lütfen müsait bir saat seçiniz.");
            e.preventDefault();
        }
    });
});
</script>

</body>
</html>