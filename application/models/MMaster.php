<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MMaster extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		        $this->dbkarir = $this->load->database("dbkarir", TRUE);

	}

	public function getBidang()
	{
		$sql = "wirausaha_bidang";
		$query = $this->db->get($sql);
		return $query->result_array();
	}

	public function getKategoriKelompok(){
		$sql = "wirausaha_kategori_kelompok";
		$query = $this->db->get($sql);
		return $query->result_array();

	}
	public function getPeriode(){
		$sql = "wirausaha_periode";
		$query = $this->db->get($sql);
		return $query->result_array();

	}
	public function getKategoriProduk(){
		$sql = "wirausaha_kategori_produk";
		$query = $this->db->get($sql);
		return $query->result_array();

	}
	public function getSubKategoriproduk(){
		$sql = "wirausaha_sub_kategori_produk";
		$query = $this->db->get($sql);
		return $query->result_array();

	}
	public function getKlasifikasi(){
		$sql = "wirausaha_klasifikasi_produk";
		$query = $this->db->get($sql);
		return $query->result_array();

	}
	public function getKondisiProduk(){
		$sql = "wirausaha_kondisi_produk";
		$query = $this->db->get($sql);
		return $query->result_array();

	}

	//query CMS
	var $cms = "cms";
	public function getCMS(){
		$query = $this->db->get($this->cms);
		return $query->result_array();
	}
	
	public function getStatusCMS(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('status');
		$this->db->order_by('status','asc');
		$records = $this->db->from($this->cms)->get()->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->status;
		}

		return $data;
	}

	public function getKategoriCMS(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('nama_kategori');
		$this->db->order_by('nama_kategori','asc');
		$records = $this->db->get('cms_kategori')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->nama_kategori;
		}

		return $data;
	}

	//query kegiatan mahasiswa
	var $perizinan = "kegiatan_mahasiswa";

	public function getListKegiatan()
	{
		$query = $this->db->select('count(distinct nama_kegiatan) as nama_kegiatan, cast(waktu_kegiatan_event as date) as date')
		->from($this->perizinan)
		->join('kegiatan_mahasiswa_event', "{$this->perizinan}.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan")
		->group_by("DATE_FORMAT(`waktu_kegiatan_event`,'%Y-%m-%d')")
		->order_by('waktu_kegiatan_event', 'DESC')
		->get();
		return $query->result_array();
		
	}

	//Beasiswa Jenis Beasiswa
	public function getJenisBeasiswa(){

		## Fetch records
		$sql = 'beasiswa_jenis_beasiswa';
		$query = $this->db->get($sql);
		return $query->result_array();
	}
	//Beasiswa Donatur
	public function getDonatur(){

		## Fetch records
		$sql = 'beasiswa_donatur';
		$query = $this->db->get($sql);
		return $query->result_array();
	}
	//Beasiswa Keterangan Status
	public function getStatusBeasiswa(){

		## Fetch records
		$sql = 'beasiswa_keterangan_status';
		$query = $this->db->get($sql);
		return $query->result_array();
	}
	//Beasiswa Periode
	public function getPeriodeBeasiswa(){

		## Fetch records
		$sql = 'beasiswa_periode_master';
		$query = $this->db->get($sql);
		return $query->result_array();
	}

	public function getKategoriOrmawa(){

		## Fetch records
		$this->db->select('kategori');
		$this->db->order_by('kategori','asc');
		$records = $this->db->get('organisasi_kemahasiswaan_kategori')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->kategori;
		}

		return $data;
	}

	public function getJenisOrmawa(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('tipe_organisasi');
		$this->db->order_by('tipe_organisasi','asc');
		$records = $this->db->get('tipe_organisasi')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->tipe_organisasi;
		}

		return $data;
	}

	public function getJenisKegiatan(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('nama');
		$this->db->order_by('nama','asc');
		$records = $this->db->get('jenis_kegiatan')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->nama;
		}

		return $data;
	}

	//query SiPrestasi
	public function getLingkupPrestasi(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('nama_lingkup');
		$this->db->order_by('no_lingkup','asc');
		$this->db->limit(6); 
		$records = $this->db->get('lingkup_tingkat')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->nama_lingkup;
		}

		return $data;
	}

	//Bansos
	public function getBansosSumber(){

		## Fetch records
		$sql = 't_bansos_sumber';
		$query = $this->db->get($sql);
		return $query->result_array();
	}

	public function getBansosStatus(){

		## Fetch records
		$sql = 't_bansos_status';
		$query = $this->db->get($sql);
		return $query->result_array();
	}

	//fakultas
	public function getFakultas(){
		$sql = "fakultas";
		$query = $this->db->get($sql);
		return $query->result_array();

	}

	public function getTingkatPrestasi(){

		## Fetch records
		$this->db->distinct();
		$this->db->select('nama_fakultas');
		$this->db->order_by('kode_fakultas','asc');
		$this->db->limit(16); 
		$records = $this->db->get('fakultas')->result();

		$data = array();

		foreach($records as $record ){
			$data[] = $record->nama_fakultas;
		}

		return $data;
	}

	function getKategoriMasalahBK()
	{
		return $this->db->get('bk_kategori_masalah')->result_array();
	}

	public function getJobCategory($id)
	{
		$sql = "job_category";
		$query =  $this->dbkarir->from($sql)->where('category_id',$id)->get();
		return $query->row_array();
	
	}
}
