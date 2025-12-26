<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Randevu_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    
    public function kullanici_kaydet($veri) {
        return $this->db->insert('kullanicilar', $veri);
    }

    
   public function giris_kontrol($kadi, $sifre) {
    // Şifreyi doğrudan veritabanındakiyle karşılaştırıyoruz
    $this->db->where('kullanici_adi', $kadi);
    $this->db->where('sifre', $sifre); 
    $sorgu = $this->db->get('kullanicilar');
    
    return $sorgu->row(); // Eğer eşleşirse kullanıcı verisini döndürür
}

    
    public function poliklinikleri_getir() {
        return $this->db->get('poliklinikler')->result();
    }

    
    public function poliklinik_doktorlarini_getir($pid) {
        return $this->db->get_where('doktorlar', ['poliklinik_id' => $pid])->result();
    }

    
    public function doktor_mesai_saatlerini_getir($did, $gun) {
        return $this->db->get_where('doktor_calisma_saatleri', ['doktor_id' => $did, 'gun_indeksi' => $gun])->row();
    }

    
    public function doktor_randevularini_sorgula($did, $tarih) {
        return $this->db->get_where('randevular', ['doktor_id' => $did, 'randevu_tarihi' => $tarih])->result();
    }

    
    public function randevu_ekle($veri) {
        return $this->db->insert('randevular', $veri);
    }

    
    public function kullanici_randevularini_getir($kid) {
        $this->db->select('r.*, p.poliklinik_adi, d.doktor_adi');
        $this->db->from('randevular r');
        $this->db->join('poliklinikler p', 'p.id = r.poliklinik_id');
        $this->db->join('doktorlar d', 'd.id = r.doktor_id');
        $this->db->where('r.kullanici_id', $kid);
        $this->db->order_by('r.randevu_tarihi', 'DESC');
        return $this->db->get()->result();
    }
    
    public function randevu_durum_guncelle($id, $durum) {
    $this->db->where('id', $id);
    return $this->db->update('randevular', ['durum' => $durum]);
}
    // Admin panelinde randevuları listelemek için gerekli olan fonksiyon
public function tum_randevulari_getir() {
    $this->db->select('r.*, k.kullanici_adi, d.doktor_adi, p.poliklinik_adi');
    $this->db->from('randevular r');
    // Tabloları birbirine bağlıyoruz
    $this->db->join('kullanicilar k', 'k.id = r.kullanici_id');
    $this->db->join('doktorlar d', 'd.id = r.doktor_id');
    $this->db->join('poliklinikler p', 'p.id = r.poliklinik_id');
    $this->db->order_by('r.randevu_tarihi', 'DESC');
    return $this->db->get()->result();
}



}