<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MCMS extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'cms';
    public function getCMS()
    {
		$filterdata = array(
			"tgl_awal" => $this->input->post('tgl_awal'),
			"tgl_akhir" => $this->input->post('tgl_akhir'),
			"status" => $this->input->post('status'),
			"kategori" => $this->input->post('kategori'),
		);
		if($filterdata["status"])
        {
            $query = $this->db->where('status', $filterdata["status"]);
        }
		if($filterdata["kategori"])
        {
            $query = $this->db->where('nama_kategori', $filterdata["kategori"]);
        }
		if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
			if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
			{
				$query = $this->db->where('tgl_publish >=', $filterdata["tgl_akhir"]);
				$query = $this->db->where('tgl_publish <=', $filterdata["tgl_awal"]);
			} else {
				$query = $this->db->where('tgl_publish >=', $filterdata["tgl_awal"]);
				$query = $this->db->where('tgl_publish <=', $filterdata["tgl_akhir"]);
			}

        } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('tgl_publish >=', $filterdata["tgl_awal"]);
		} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('tgl_publish <=', $filterdata["tgl_akhir"]);
		}

        $query = $this->db->from($this->table)
				 ->join('cms_kategori', 'cms.id_kategori_cms = cms_kategori.id_kategori')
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
		$this->db->join('cms_kategori', 'cms.id_kategori_cms = cms_kategori.id_kategori');
        return $this->db->get_where($this->table, ['id_cms' => $id])->row_array(); 
    }

	
}
