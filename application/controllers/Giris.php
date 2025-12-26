<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Giris extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        $this->load->model('Randevu_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        $this->load->view('giris_formu');
    }

    
    public function kayit() {
        $this->load->view('kayit_formu');
    }

    
public function kaydet() {
    $veri = array(
        'tc_no'         => $this->input->post('tc_no'),
        'kullanici_adi' => $this->input->post('kullanici_adi'),
        'eposta'        => $this->input->post('eposta'),
        'sifre'         => $this->input->post('sifre') // password_hash kısmını sildik
    );
    $this->Randevu_model->kullanici_kaydet($veri);
    redirect('giris');
}

    
    public function oturum_ac() {
        $kadi = $this->input->post('kullanici_adi');
        $sifre = $this->input->post('sifre');
        $kullanici = $this->Randevu_model->giris_kontrol($kadi, $sifre);

        if ($kullanici) {
            $this->session->set_userdata([
                'kullanici_id'  => $kullanici->id,
                'kullanici_adi' => $kullanici->kullanici_adi,
                'giris_yapildi' => TRUE
            ]);
            redirect('giris/randevu_paneli');
        } else {
            $this->session->set_flashdata('hata', 'Kullanıcı adı veya şifre hatalı!');
            redirect('giris');
        }
    }

    
    public function randevu_paneli() {
        if (!$this->session->userdata('giris_yapildi')) {
            redirect('giris');
        }
        $data['poliklinikler'] = $this->Randevu_model->poliklinikleri_getir();
        $this->load->view('randevu_formu', $data);
    }

    
    public function doktorlari_getir_ajax() {
        $pid = $this->input->post('poliklinik_id');
        $doktorlar = $this->Randevu_model->poliklinik_doktorlarini_getir($pid);
        echo json_encode($doktorlar);
    }

    
    public function müsait_saatleri_getir_ajax() {
        $did = $this->input->post('doktor_id');
        $tarih = $this->input->post('tarih');
        $gun = date('w', strtotime($tarih)); 

        
        $mesai = $this->Randevu_model->doktor_mesai_saatlerini_getir($did, $gun);
        $dolu_randevular = $this->Randevu_model->doktor_randevularini_sorgula($did, $tarih);
        
        
        $dolu_saatler = array_map(function($r){ 
            return substr($r->randevu_saati, 0, 5); 
        }, $dolu_randevular);

        $saat_slotlari = [];
        
        if ($mesai) {
            
            $basla = strtotime($mesai->baslangic_saati);
            $bitis = strtotime($mesai->bitis_saati);
            for ($i = $basla; $i < $bitis; $i += 1800) { 
                $s = date('H:i', $i);
                $saat_slotlari[] = [
                    'saat' => $s,
                    'durum' => in_array($s, $dolu_saatler) ? 'dolu' : 'müsait'
                ];
            }
        } else {
            
            $standart = ['09:00','09:30','10:00','10:30','11:00','11:30','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00'];
            foreach($standart as $s) {
                $saat_slotlari[] = [
                    'saat' => $s, 
                    'durum' => in_array($s, $dolu_saatler) ? 'dolu' : 'müsait'
                ];
            }
        }
        echo json_encode($saat_slotlari);
    }

    
    public function randevu_kaydet() {
        if (!$this->session->userdata('giris_yapildi')) {
            redirect('giris');
        }

        $veri = array(
            'kullanici_id'   => $this->session->userdata('kullanici_id'),
            'poliklinik_id'  => $this->input->post('poliklinik_id'),
            'doktor_id'      => $this->input->post('doktor_id'),
            'randevu_tarihi' => $this->input->post('tarih'),
            'randevu_saati'  => $this->input->post('saat'),
            'aciklama'       => $this->input->post('not')
        );
        
        if ($this->Randevu_model->randevu_ekle($veri)) {
            $this->session->set_flashdata('mesaj', 'Randevunuz başarıyla oluşturuldu!');
            redirect('giris/randevularim');
        } else {
            $this->session->set_flashdata('hata', 'Randevu kaydedilirken bir hata oluştu.');
            redirect('giris/randevu_paneli');
        }
    }

    
    public function randevularim() {
        if (!$this->session->userdata('giris_yapildi')) {
            redirect('giris');
        }
        $kid = $this->session->userdata('kullanici_id');
        $data['randevular'] = $this->Randevu_model->kullanici_randevularini_getir($kid);
        $this->load->view('randevularim_listesi', $data);
    }

    
    public function cikis() {
        $this->session->sess_destroy();
        redirect('giris');
    }
}