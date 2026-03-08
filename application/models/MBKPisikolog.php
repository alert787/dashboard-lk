<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBKPisikolog extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'bk_users';
    public function getAll()
    {
        $query = $this->db->from($this->table)->where('id_role','3')->get();
        return $query->result_array();
    }
    public function getPisikolog()
    {
        $query = $this->db->from($this->table)
        ->where('bk_users.id_role','3')
        ->order_by('bk_users.created_date','DESC')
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
        $query = $this->db->where('id_role','3')->get($this->table);
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table)->where('id_role','3');
        return $this->db->count_all_results();
    }

    public function getDataById($id)
    {   
        return $this->db->get_where($this->table, ['id_user' => $id])->row_array(); 
    }
    public function getDataByTabel($id,$table)
    {   
        return $this->db->get_where($table, ['id_user' => $id])->result_array(); 
    }

    public function getGroupByPenugasan(){
        $query = $this->db->query("SELECT penugasan,COUNT(penugasan) AS jumlah FROM  bk_users WHERE id_role=3 GROUP BY penugasan");
        return $query->result_array();
    }

    public function getKonselorTerfavorit(){
        $query = $this->db->query("SELECT b.nama_lengkap,COUNT(a.userid_konselor_favorit) AS favorit FROM bk_konselor_favorit AS a JOIN bk_users AS b ON a.userid_konselor_favorit=b.id_user GROUP BY a.userid_konselor_favorit ORDER BY favorit DESC ");
        return $query->result_array();

    }
}
