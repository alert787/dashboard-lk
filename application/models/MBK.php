<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBK extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'bk_hasil_konseling';
    public function getBK($tahun,$export=false)
    {
        $filterdata = array(
            "spesialis" => $this->input->post('spesialis'),
            "kategori" => $this->input->post('kategori'),
        );
        if($filterdata["spesialis"])
        {
            $query = $this->db->where('spesialis', $filterdata["spesialis"]);
        }
        if($filterdata["kategori"])
        {
            $query = $this->db->where('nama_kategori', $filterdata["kategori"]);
        }

        $query = $this->db->from($this->table)
        ->join('bk_data_konseling', 'bk_hasil_konseling.id_konseling = bk_data_konseling.id_konseling')
        ->join('bk_users', 'bk_hasil_konseling.created_by = bk_users.id_user')
        ->join('default_profiles','bk_data_konseling.user_id = default_profiles.user_id')
        ->join('prodi', 'default_profiles.id_prodi = prodi.id_prodi')
        ->join('fakultas', 'prodi.kode_fakultas = fakultas.kode_fakultas')
        ->where('kesimpulan','selesai')
        ->where("DATE_FORMAT(bk_hasil_konseling.created_date,'%Y')",$tahun);

        if($export==true)
		{
			$query = $this->db->select("waktu_mulai_konseling, waktu_akhir_konseling, nama_fakultas, nama_prodi, concat(nama_lengkap,',',gelar_belakang) Ditangani, penugasan, REPLACE(REPLACE(REPLACE(kategori_kasus, '\"', ''),'[',''),']','') kategori_kasus, level_kasus, media_konsultasi, kesimpulan")
			->get();
			return $query->result_array();
		}else
        {
			$query = $this->db->select('*')
			->get();
			return $query->result_array();
		}
        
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

    function count_filtered($tahun)
    {
        $query = $this->db->from($this->table)->where("DATE_FORMAT(created_date,'%Y')",$tahun)->get();
        return $query->num_rows();
    }

    public function count_all($tahun)
    {
        $this->db->from($this->table)
        ->where("DATE_FORMAT(created_date,'%Y')",$tahun);
        return $this->db->count_all_results();
    }

    public function getDataById($id)
    {   
        $this->db->join('bk_data_konseling', 'bk_hasil_konseling.id_konseling = bk_data_konseling.id_konseling')
        ->join('bk_users', 'bk_hasil_konseling.created_by = bk_users.id_user')
        ->join('default_profiles', 'bk_data_konseling.user_id = default_profiles.user_id')
        ->join('prodi', 'default_profiles.id_prodi = prodi.id_prodi')
        ->join('fakultas', 'prodi.kode_fakultas = fakultas.kode_fakultas');
        return $this->db->get_where($this->table, ['id_hasil_konseling' => $id])->row_array(); 
    }

    public function getKonselingStatusSelesai($tahun)
    {   
        $query = $this->db->query("SELECT count(a.id_hasil_konseling) as bimbingan_selesai FROM bk_hasil_konseling AS a JOIN bk_data_konseling AS b ON a.id_konseling = b.id_konseling JOIN default_profiles AS c ON b.user_id = c.user_id WHERE YEAR(a.created_date) = '{$tahun}' AND kesimpulan = 'selesai'");
        return $query->row_array(); 
    }
    

    public function getJadwalKonseling($tahun){
        $query = $this->db->query("SELECT COUNT(a.id_konseling) AS jadwal_bimbingan FROM  bk_data_konseling AS a JOIN default_profiles AS c ON a.user_id = c.user_id WHERE YEAR(a.created_date) = '{$tahun}'");
        return $query->row_array();
    }


    public function getLevelKasus(){
        $query = $this->db->query("SELECT level_kasus,COUNT(level_kasus) as jumlahkasus FROM bk_hasil_konseling WHERE  DATE_format(created_date,'%Y')=DATE_FORMAT(NOW(),'%Y') GROUP BY level_kasus ORDER BY created_date" );
        return $query->result_array();
    }
    public function getGrafik(){
        $query = $this->db->query("SELECT DATE_FORMAT(created_date, '%Y-%M') AS BulanTahun, COUNT(level_kasus) AS jumlahkasus FROM bk_hasil_konseling WHERE DATE(created_date) >= '2022-01-01' AND DATE(created_date) <= NOW() GROUP BY BulanTahun ORDER BY created_date");
        return $query->result_array();
    }
    public function getGrafikLevel(){
        $query = $this->db->query("SELECT Date_format(created_date,'%Y-%M') as tahunbulan,level_kasus,COUNT(*) as jumlah FROM bk_hasil_konseling  WHERE DATe_format(created_date,'%Y')=date_format(NOW(),'%Y') AND level_kasus IS NOT NULL GROUP BY tahunbulan,level_kasus ORDER BY level_kasus"); 
        return $query->result_array();

    }
}
