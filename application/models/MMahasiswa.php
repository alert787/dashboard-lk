<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MMahasiswa extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->db       = $this->load->database("default",true);
        $this->dbkarir  = $this->load->database("dbkarir", TRUE);

    }
    var $table = 'default_profiles as a';

    public function getProfile($nim)
    {
        $query = $this->db->from("default_profiles")->where("(nim_tpb='{$nim}' OR nim='{$nim}')")->get();
        return $query->result_array();
    }

    public function getBansosKompetisi($nim){
        $query = $this->db->from("bansos_kompetisi_anggota_tim as a")
        ->join("bansos_kompetisi as b","a.id_bansos = b.id_bansos")
        ->join("bansos_kompetisi_status as c","b.status = c.id")
        ->join("default_prestasi_mahasiswa_mst_prestasi_tingkat as d","b.tingkat = d.id")
        ->where("nim='{$nim}'")->get();
        return $query->result_array();
    }
    public function getBansosOrmawa($nim){
        $query = $this->db->from("bansos_ormawa_detail_mahasiswa as a")
        ->join("bansos_ormawa as b","a.id_bansos = b.id_bansos")
        ->join("bansos_ormawa_status as c","b.status = c.id")
        ->join("bansos_ormawa_jenis_bantuan as d","b.jenis_bantuan = d.id")
        ->where("a.nim='{$nim}'")->get();
        return $query->result_array();
    }


    public function getPrestasi($nim,$export=false){
		if($export == true)
		{
			$query = $this->db->select("a.id, jenis_penghargaan_ganesha, nama_peserta, nim_peserta, nama_prodi, nama_ekui, penghargaan_event, penghargaan_penyelenggara, penghargaan_tempat, penghargaan_tanggal_berakhir, nama_lingkup, status_name, 
			(CASE
				WHEN penghargaan_kategori = 1 THEN 'Tim'
				WHEN penghargaan_kategori = 2 THEN 'Individu'
				WHEN penghargaan_kategori = 'Individu' THEN 'Individu'
			ELSE ''
			END) kategori, dosen_pembimbing_nip, dosen_pembimbing_nama, IF(foto_kegiatan = '', '', concat('https://kemahasiswaan.itb.ac.id/assets/berkas_penghargaan/',a.id,'/',foto_kegiatan)) foto");
		}
		else
		{
			$query = $this->db->select("penghargaan_event, penghargaan_penyelenggara, nama_lingkup, nama_ekui, status_name");
		}
		
        $query = $this->db->from("default_prestasi_mahasiswa_penghargaan as a")
        	->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
			->join('default_profiles c', 'b.created_by = c.user_id')
			->join('kaprodi d', 'd.id_prodi = c.id_prodi')
			->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
			->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
			->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
        	->where("b.nim_peserta='{$nim}'")->get();
        return $query->result_array();
    }

    public function getBeasiswaBatam($nim){
        $query = $this->db->from("beasiswa_penerima_batam")->where("nim='{$nim}'")->get();
        return $query->result_array();
    }

    public function getBeasiswaUmum($nim){
        $query = $this->db->from("beasiswa_permohonan as a")
        ->join("beasiswa_list_beasiswa as c","a.id_beasiswa = c.id_beasiswa")
        ->join("beasiswa_keterangan_status as d","a.status = d.id")
        ->join("default_profiles as b","a.userid_pemohon = b.user_id")
        ->where("(b.nim_tpb='{$nim}' OR b.nim='{$nim}')")->get();
        return $query->result_array();
    }

    public function getBK($nim){
        $query = $this->db->from("bk_data_konseling as a")
        ->join("default_profiles as b","a.user_id = b.user_id")
        ->join("bk_hasil_konseling as c","a.id_konseling = c.id_konseling")
        ->where("(b.nim_tpb='{$nim}' OR b.nim='{$nim}')")->get();
        return $query->result_array();
    }

    public function getKewirausahaan($nim){
        $query = $this->db->from("wirausaha_data_mhs as a")
        ->join("wirausaha_data as b","a.id_wirausaha = b.id_wirausaha")->where("a.nim='{$nim}'")->get();
        return $query->result_array();
    }

    public function getKarir($nim){
        $query = $this->dbkarir->from("jobseeker_cv_profile as a")->where("a.nim='{$nim}'")->get();
        return $query->result_array();
    }


    // NIM jurusan/tpb/no reg
    // // bansos_kompetisi
    // bansos_kompetisi_anggota_tim
    // bansos_ormawa_detail_mahasiswa
    // beasiswa_penerima_batam
    // bk_form_pengaduan_mhs_bermasalah

    // pendaftaran_event
    // sg_absen
    // surat_keterangan_mhs
    // surat_tugas_mhs 
    // tampung_datamhs
    // tampung_nim
    // tampung_nim_update
    // t_bansos_mhs
    // t_kirim_email
    // t_tiket
    // whatsapp
    // wirausaha_data_mhs
    // wisudawan_2018

    // karir_live.jobseeker_cv_profile

    // IDUSER/USERID/pesertaby
    // wirausaha_data
    // wirausaha_data_laporan
    // wirausaha_tugasAkhir
    // quotes_pilihan
    // default_profiles_data_beasiswa

    // bk_data_konseling

    // peserta
    // simkatmawa_prestasi
    
    // useridpemohon
    // beasiswa_permohonan
}
