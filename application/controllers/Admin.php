<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Randevu_model'); // Modeldeki ParseError'u düzeltmiş olmanız gerekir
        $this->load->library('session');
    }

    public function index() {
        $this->load->view('admin_giris');
    }

    public function giris_yap() {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        // VERİTABANI OLMADAN STATİK KONTROL
        if ($user == 'admin' && $pass == '123456') {
            $this->session->set_userdata('admin_giris', TRUE);
            redirect('admin/randevu_listesi');
        } else {
            redirect('admin?hata=1');
        }
    }

    public function randevu_listesi() {
        if (!$this->session->userdata('admin_giris')) redirect('admin');

        // BURADAKİ HATA İÇİN MODELDE tum_randevulari_getir() OLMALIDIR
        $data['randevular'] = $this->Randevu_model->tum_randevulari_getir(); 
        $this->load->view('admin_randevu_yonetimi', $data);
    }
    public function durum_degistir($id, $islem) {
    // Admin oturum kontrolü
    if (!$this->session->userdata('admin_giris')) redirect('admin');

    // İşlem tipine göre yeni durumu belirliyoruz
    $yeni_durum = ($islem == 'onay') ? 'Onaylandı' : 'Reddedildi';

    // Veritabanını güncelliyoruz
    if ($this->Randevu_model->randevu_durum_guncelle($id, $yeni_durum)) {
        $this->session->set_flashdata('mesaj', 'Durum güncellendi.');
    }
    
    // Listeye geri dönüyoruz
    redirect('admin/randevu_listesi');
}

    public function cikis() {
        $this->session->unset_userdata('admin_giris');
        // Giriş sayfasına yönlendirir
        redirect('giris'); 
    }
}