<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBeasiswaPermohonan extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'beasiswa_permohonan as a';
    public function getPermohonan($tahun,$list_field=false)
    {
        $filterdata = array(
            "tgl_awal" => $this->input->post('tgl_awal'),
            "tgl_akhir" => $this->input->post('tgl_akhir'),
            "id_status" => $this->input->post('id_status'),
            "id_periode" => $this->input->post('id_periode'),
        );
        if($filterdata["id_status"])
        {
            $query = $this->db->where('a.status', $filterdata["id_status"]);
        }
        if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
            if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
            {
                $query = $this->db->where('a.tgl_input >=', $filterdata["tgl_akhir"]);
                $query = $this->db->where('a.tgl_input <=', $filterdata["tgl_awal"]);
            } else {
                $query = $this->db->where('a.tgl_input >=', $filterdata["tgl_awal"]);
                $query = $this->db->where('a.tgl_input <=', $filterdata["tgl_akhir"]);
            }

        } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
        {
            $query = $this->db->where('a.tgl_input >=', $filterdata["tgl_awal"]);
        } elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
            $query = $this->db->where('a.tgl_input <=', $filterdata["tgl_akhir"]);
        }

        $query = $this->db->from($this->table)
        ->join('default_profiles as b', 'a.userid_pemohon = b.user_id')
        ->join('beasiswa_keterangan_status as c','a.status = c.id')
        ->join('prodi as d','b.id_prodi = d.id_prodi')
        ->join('fakultas as e','d.kode_fakultas=e.kode_fakultas')
        ->where('YEAR(tgl_input)',$tahun)
        ->get();
        if($list_field==true)
		{
			return $query->list_fields();
		}else
        {
			return $query->result_array();
		}

    }

    private function _get_datatables_query()
    {

        $this->db->from('beasiswa_permohonan');


    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($tahun)
    {
        $query = $this->db->from($this->table)->where("DATE_FORMAT(tgl_input,'%Y')",$tahun)->get();
        
        return $query->num_rows();
    }

    public function count_all($tahun)
    {
        $this->db->from($this->table)->where("DATE_FORMAT(tgl_input,'%Y')",$tahun);

        return $this->db->count_all_results();
    }   

    public function getDataById($id)
    {   
        $this->db->select('*')
        ->join('default_profiles as b', 'a.userid_pemohon = b.user_id')
        ->join('beasiswa_keterangan_status as c','a.status = c.id')
        ->join('beasiswa_periode_master as f','a.id_periode = f.id_periode')
        ->join('prodi as d','b.id_prodi = d.id_prodi')
        ->join('fakultas as e','d.kode_fakultas=e.kode_fakultas');

        return $this->db->get_where($this->table, ['id_permohonan' => $id])->row_array(); 
    }

        
    public function getBeasiswa($id)
    {
        $query = $this->db->from('beasiswa_permohonan as a')
        ->join('beasiswa_list_beasiswa as b', 'a.id_beasiswa = b.id_beasiswa')
        ->where('userid_pemohon',$id)->get();
        return $query->result_array();

    }

    function count_permohonan_filtered($id)
    {
        $query = $this->db->from('beasiswa_permohonan as a')->where("userid_pemohon",$id)->get();
        
        return $query->num_rows();
    }

    public function count_permohonan_all($id)
    {
        $this->db->from('beasiswa_permohonan')->where("userid_pemohon",$id);

        return $this->db->count_all_results();
    }

}
