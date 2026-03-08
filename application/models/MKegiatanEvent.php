<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MKegiatanEvent extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	var $table = 'kegiatan_mahasiswa_event a';
	public function getKegiatanEvent()
	{
		$filterdata = array(
			"tgl_awal" => $this->input->post('tgl_awal'),
			"tgl_akhir" => $this->input->post('tgl_akhir'),
		);
		if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
			{
				$query = $this->db->where('waktu_kegiatan_event >=', $filterdata["tgl_akhir"]);
				$query = $this->db->where('waktu_kegiatan_event <=', $filterdata["tgl_awal"]);
			} else {
				$query = $this->db->where('waktu_kegiatan_event >=', $filterdata["tgl_awal"]);
				$query = $this->db->where('waktu_kegiatan_event <=', $filterdata["tgl_akhir"]);
			}

		} elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('waktu_kegiatan_event >=', $filterdata["tgl_awal"]);
		} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('waktu_kegiatan_event <=', $filterdata["tgl_akhir"]);
		}

		$query = $this->db->select('
			a.id_kegiatan_mahasiswa_event,
			a.nama_event,
			a.tempat_kegiatan_event,
			b.venue_name,
			c.nama_kegiatan,
			a.waktu_kegiatan_event')
		->from($this->table)
		->join('venue_kegiatan as b', 'a.id_venue = b.id_venue')
		->join('kegiatan_mahasiswa as c', 'a.id_kegiatan = c.id_kegiatan', 'left')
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
	{	$this->db->select('
		a.nama_event,
		a.tempat_kegiatan_event,
		b.venue_name,
		d.nama_kegiatan,
		a.waktu_kegiatan_event,
		a.waktu_mulai_event,
		a.waktu_akhir_event,
		o.nama_organisasi');
		$this->db->join('venue_kegiatan as b', 'a.id_venue = b.id_venue')
				 ->join('kegiatan_mahasiswa as d', 'a.id_kegiatan = d.id_kegiatan')
				 ->join('organisasi_kemahasiswaan as o', 'd.id_org_kemahasiswaan = o.id_org_kemahasiswaan');
		return $this->db->get_where($this->table, ['id_kegiatan_mahasiswa_event' => $id])->row_array(); 
	}

	


}
