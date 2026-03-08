
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MTiket extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	var $table = 't_tiket as a';
	public function getTiket($id,$tahun)
	{   
		$query = $this->db
		->query("SELECT a.perihal FROM t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = '{$id}'");
		return $query->result_array();

	}

	private function _get_datatables_query()
	{

		$this->db->from('wirausaha_data');


	}

	function get_datatables()
	{
		$this->_get_datatables_query();
		if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered($id,$tahun)
	{
		$query = $this->db->query("SELECT a.perihal FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = '{$id}'");
		return $query->num_rows();
	}

	public function count_all($id,$tahun)
	{
		$query = $this->db->query("SELECT a.perihal FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = '{$id}'");
		return $query->result_array();
	}

	public function getDataById($id,$tahun)
	{   
		$query = $this->db->query("SELECT a.perihal FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = '{$id}'");
		return $query->result_array(); 
	}


	public function getTiket0($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 0");
		return $query->result_array();
	}

	public function getTiket1($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 1");
		return $query->result_array();
	}

	public function getTiket2($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 2");
		return $query->result_array();
	}

	public function getTiket3($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 3");
		return $query->result_array();
	}

	public function getTiket4($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 4");
		return $query->result_array();
	}

	public function getTiket5($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 5");
		return $query->result_array();
	}
	public function getTiket6($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket HAVING MAX(b.id_tiket_status) = 6");
		return $query->result_array();
	}
	public function getTiketTotal($tahun)
	{
		$query = $this->db->query("SELECT a.id_tiket,MAX(b.id_tiket_status) FROM  t_tiket AS a JOIN t_tiket_history AS b ON a.id_tiket = b.id_tiket WHERE YEAR(a.created_date) = '{$tahun}' GROUP BY b.id_tiket ");
		return $query->result_array();
	}

	// LKQUEUE
	public function getQueue0($tahun)
	{
		$query = $this->db->query("SELECT count(a.id) as beasiswa FROM  lkqueue_queue AS a WHERE YEAR(a.date) = '{$tahun}' AND status = 'done' AND kategori = 'Beasiswa' ");
		return $query->row_array();
	}

	public function getQueue1($tahun)
	{
		$query = $this->db->query("SELECT count(a.id) as kegiatan FROM  lkqueue_queue AS a WHERE YEAR(a.date) = '{$tahun}' AND status = 'done' AND kategori = 'Kegiatan Kemahasiswaan dan Kompetisi' ");
		return $query->row_array();
	}

	public function getQueue2($tahun)
	{
		$query = $this->db->query("SELECT count(a.id) as lainlain FROM  lkqueue_queue AS a WHERE YEAR(a.date) = '{$tahun}' AND status = 'done' AND kategori != 'Beasiswa' AND kategori != 'Kegiatan Kemahasiswaan dan Kompetisi'");
		return $query->row_array();
	}

	public function getQueueTotal($tahun)
	{
		$query = $this->db->query("SELECT count(a.id) as total FROM  lkqueue_queue AS a WHERE YEAR(a.date) = '{$tahun}' AND status = 'done'");
		return $query->row_array();
	}

	public function getGrafikQueue($category,$date)
	{
		if($category == "Beasiswa"){
			$query = $this->db->query("SELECT count(a.id) as total FROM  lkqueue_queue AS a WHERE DATE(a.date) = '{$date}' AND status = 'done' AND kategori = 'Beasiswa'");

		}elseif($category == "Kegiatan"){
			$query = $this->db->query("SELECT count(a.id) as total FROM  lkqueue_queue AS a WHERE Date(a.date) = '{$date}' AND status = 'done' AND kategori = 'Kegiatan Kemahasiswaan dan Kompetisi' ");
		}elseif($category == "Lain"){
			$query = $this->db->query("SELECT count(a.id) as total FROM  lkqueue_queue AS a WHERE Date(a.date) = '{$date}' AND status = 'done' AND kategori != 'Beasiswa' AND kategori != 'Kegiatan Kemahasiswaan dan Kompetisi'");
		}
		return $query->row();
	}

	public function getGrafikTicket($date)
	{	
		$query = $this->db->query("SELECT  count(a.id_tiket) as total FROM  t_tiket AS a WHERE DATE(a.created_date) = '{$date}'");
		return $query->row();
	}


}
