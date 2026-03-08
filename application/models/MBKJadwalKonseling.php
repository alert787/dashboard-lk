<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBKJadwalKonseling extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'bk_data_konseling';
    public function getAll(){
        $sql = $this->db->from($this->table)->get();

        return $sql->result_array();
    }

    public function getJK()
    {
        $filterdata = array(
            "tgl_awal" => $this->input->post('tgl_awal'),
            "tgl_akhir" => $this->input->post('tgl_akhir'),
            "status" => $this->input->post('status'),
        );
        if($filterdata["status"])
        {
            $query = $this->db->where('status', $filterdata["status"]);
        }
        if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
            if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
            {
                $query = $this->db->where('created_date >=', $filterdata["tgl_akhir"]);
                $query = $this->db->where('created_date <=', $filterdata["tgl_awal"]);
            } else {
                $query = $this->db->where('created_date >=', $filterdata["tgl_awal"]);
                $query = $this->db->where('created_date <=', $filterdata["tgl_akhir"]);
            }

        }

        $query = $this->db->select(
            'bk_data_konseling.id_konseling,
            bk_status_konseling.status,
            default_profiles.display_name,
            bk_data_konseling.tanggal_diajukan,
            bk_data_konseling.venue
            ')->from($this->table)
        ->join('bk_status_konseling', 'bk_data_konseling.id_status_konseling = bk_status_konseling.id_status_konseling')
        ->join('default_profiles', 'bk_data_konseling.user_id = default_profiles.user_id')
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
        // $this->db->join('cms_kategori', 'cms.id_kategori_cms = cms_kategori.id_kategori');
        // return $this->db->get_where($this->table, ['id_cms' => $id])->row_array(); 
    }

    public function getKegiatanByTgl($tgl)
    {
        $query = $this->db->select('*')->from($this->table)
        ->join('bk_users', "bk_data_konseling.ditangani_oleh = bk_users.id_user")
        ->join('bk_status_konseling', "bk_data_konseling.id_status_konseling = bk_status_konseling.id_status_konseling")
        ->join('bk_jadwal_piket', "bk_data_konseling.id_jadwal_book = bk_jadwal_piket.id_jadwal_piket")
        ->where('tanggal_diajukan =', $tgl)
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
    
    public function getListPengajuan()
    {
        $query = $this->db->select('count(id_konseling) as date, tanggal_diajukan')
        ->from($this->table)
        ->group_by("DATE_FORMAT(`tanggal_diajukan`,'%Y-%m-%d')")
        ->order_by('tanggal_diajukan', 'DESC')
        ->get();
        return $query->result_array();
        
    }

}