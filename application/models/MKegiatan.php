<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MKegiatan extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	var $table = 'kegiatan_mahasiswa a';
	public function getKegiatan()
	{
		$filterdata = array(
			"jenis_ormawa" => $this->input->post('jenis'),
		);
		if($filterdata["jenis_ormawa"])
		{
			$query = $this->db->where('c.nama', $filterdata["jenis_ormawa"]);
		}

		$query = $this->db->select('
			a.id_kegiatan,a.tgl_input,a.nama_kegiatan,b.venue_name,a.venue,a.responsible_name,d.nama_organisasi,c.nama')
		->from($this->table)
		->join('venue_kegiatan as b', 'a.id_venue = b.id_venue', 'left')
		->join('jenis_kegiatan as c', 'a.jenis_kegiatan_id = c.id')
		->join('organisasi_kemahasiswaan as d', 'a.id_org_kemahasiswaan = d.id_org_kemahasiswaan')
		->get();
		return $query->result_array();
		
	}

	private function _get_datatables_query()
	{

		$this->db->from($this->table);
		

	}

	function get_datatables()
	{
		$this->_get_datatables_query();
		if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered()
	{
		$query = $this->db->get($this->table);
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function getDataById($id)
	{	
		$this->db->join('venue_kegiatan as b', 'a.id_venue = b.id_venue')
		->join('jenis_kegiatan as c', 'a.jenis_kegiatan_id = c.id')
		->join('organisasi_kemahasiswaan as d', 'a.id_org_kemahasiswaan = d.id_org_kemahasiswaan');
		return $this->db->get_where($this->table, ['id_kegiatan' => $id])->row_array(); 
	}

	var $tabel = 'kegiatan_mahasiswa';
	
	public function getKegiatanByTgl($tgl)
	{
		$query = $this->db->select("nama_kegiatan, singkatan, waktu_kegiatan_event, logo, {$this->tabel}.id_kegiatan as id, {$this->tabel}.id_org_kemahasiswaan as id_org")
				 ->from($this->tabel)
				 ->join('organisasi_kemahasiswaan', "{$this->tabel}.id_org_kemahasiswaan = organisasi_kemahasiswaan.id_org_kemahasiswaan")
				 ->join('kegiatan_mahasiswa_event', "{$this->tabel}.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan")
				 ->where('waktu_kegiatan_event =', $tgl)
				 ->group_by('nama_kegiatan')
				 ->get();
        return $query->result_array();
	}
	
	public function getKegiatanById($id)
    {	

        $query = $this->db->query("(SELECT nama_kegiatan, tujuan, deskripsi_k, responsible_name, responsible_nim, IF(nama_event = '', nama_kegiatan, nama_event) as nama_event, waktu_kegiatan_event, waktu_kegiatan_event_akhir, waktu_mulai_event, waktu_akhir_event, tempat_kegiatan_event 
		FROM kegiatan_mahasiswa 
		join kegiatan_mahasiswa_event on kegiatan_mahasiswa.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan 
		WHERE kegiatan_mahasiswa.id_kegiatan = {$id} and 
		EXISTS (SELECT 1 FROM kegiatan_mahasiswa_event WHERE id_kegiatan = {$id})
		ORDER BY waktu_kegiatan_event) 
		UNION 
		(SELECT 'data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan','data tidak ditemukan' 
		from kegiatan_mahasiswa_event 
		where not EXISTS (SELECT 1 FROM kegiatan_mahasiswa_event WHERE id_kegiatan = {$id}))
		order by waktu_kegiatan_event;"); 
		return $query->result_array();

    }
	
}
