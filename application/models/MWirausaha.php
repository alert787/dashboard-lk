<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MWirausaha extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'wirausaha_data as a';
    public function getWirausaha()
    {   
       $filterdata = array(
        "tgl_awal" => $this->input->post('tgl_awal'),
        "tgl_akhir" => $this->input->post('tgl_akhir'),
        "id_kategori_kelompok" => $this->input->post('id_kategori_kelompok'),
        "id_periode" => $this->input->post('id_periode'),
        "id_kategori_produk" => $this->input->post('id_kategori_produk'),
        "id_sub_kategori_produk" => $this->input->post('id_sub_kategori_produk'),
        "id_kondisi_produk" => $this->input->post('id_kondisi_produk'),
        "id_fakultas" => $this->input->post('id_fakultas'),
    );
       if($filterdata["id_kategori_kelompok"])
       {
        $query = $this->db->where('a.id_kategori_kelompok', $filterdata["id_kategori_kelompok"]);
    }
    if($filterdata["id_periode"])
    {
        $query = $this->db->where('a.id_periode', $filterdata["id_periode"]);
    }
    if($filterdata["id_kategori_produk"])
    {
        $query = $this->db->where('a.id_kategori_produk', $filterdata["id_kategori_produk"]);
    }
    if($filterdata["id_sub_kategori_produk"])
    {
        $query = $this->db->where('a.id_sub_kategori_produk', $filterdata["id_sub_kategori_produk"]);
    }
    if($filterdata["id_kondisi_produk"])
    {
        $query = $this->db->where('a.id_kondisi_produk', $filterdata["id_kondisi_produk"]);
    }
    if($filterdata["id_fakultas"])
    {
        $query = $this->db->where('a.id_fakultas', $filterdata["id_fakultas"]);
    }
    if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
    {
        if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
        {
            $query = $this->db->where('a.created_date >=', $filterdata["tgl_akhir"]);
            $query = $this->db->where('a.created_date <=', $filterdata["tgl_awal"]);
        } else {
            $query = $this->db->where('a.created_date >=', $filterdata["tgl_awal"]);
            $query = $this->db->where('a.created_date <=', $filterdata["tgl_akhir"]);
        }

    } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
    {
        $query = $this->db->where('a.created_date >=', $filterdata["tgl_awal"]);
    } elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
    {
        $query = $this->db->where('a.created_date <=', $filterdata["tgl_akhir"]);
    }

    $query = $this->db->from('wirausaha_data as a')
    ->join('wirausaha_kategori_kelompok as b', 'a.id_kategori_kelompok=b.id_kategori_kelompok')
    ->join('wirausaha_periode as c', 'a.id_periode=c.id_periode')
    ->join('wirausaha_kategori_produk as d', 'a.id_kategori_produk=d.id_kategori_produk')
    ->join('wirausaha_sub_kategori_produk as e', 'a.id_sub_kategori_produk=e.id_sub_kategori_produk')
    ->join('wirausaha_kondisi_produk as f', 'a.id_kondisi_produk=f.id_kondisi_produk')
    ->join('fakultas as g', 'a.id_fakultas=g.kode_fakultas')
    ->where('a.is_dummy',0)
    ->get();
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

function count_filtered()
{
    $query = $this->db->get('wirausaha_data');
    return $query->num_rows();
}

public function count_all()
{
    $this->db->from('wirausaha_data');
    return $this->db->count_all_results();
}

public function getDataById($id)
{   
    $this->db->select('*')
    ->join('wirausaha_kategori_kelompok as b', 'a.id_kategori_kelompok=b.id_kategori_kelompok')
    ->join('wirausaha_periode as c', 'a.id_periode=c.id_periode')
    ->join('wirausaha_kategori_produk as d', 'a.id_kategori_produk=d.id_kategori_produk')
    ->join('wirausaha_sub_kategori_produk as e', 'a.id_sub_kategori_produk=e.id_sub_kategori_produk')
    ->join('wirausaha_kondisi_produk as f', 'a.id_kondisi_produk=f.id_kondisi_produk')
    ->join('fakultas as g', 'a.id_fakultas=g.kode_fakultas')
    ->join('default_profiles as h', 'a.user_id=h.user_id');
    return $this->db->get_where($this->table, ['id_wirausaha' => $id])->row_array(); 
}

public function getKategoriKelompok(){
    $query = $this->db->query("SELECT B.nama_kategori_kelompok,COUNT(A.id_kategori_kelompok) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_kategori_kelompok AS B ON A.id_kategori_kelompok = B.id_kategori_kelompok WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_kategori_kelompok");
    return $query->result_array();
}
public function getPeriode(){
    $query = $this->db->query("SELECT B.nama_periode,COUNT(A.id_periode) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_periode AS B ON A.id_periode = B.id_periode WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_periode");
    return $query->result_array();
}

public function getKategoriProduk(){
    $query = $this->db->query("SELECT B.kategori_produk,COUNT(A.id_kategori_produk) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_kategori_produk AS B ON A.id_kategori_produk = B.id_kategori_produk WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_kategori_produk");
    return $query->result_array();

}
public function getKategoriSubProduk(){
    $query = $this->db->query("SELECT B.sub_kategori_produk,COUNT(A.id_sub_kategori_produk) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_sub_kategori_produk AS B ON A.id_sub_kategori_produk = B.id_sub_kategori_produk WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_sub_kategori_produk");
    return $query->result_array();
}
public function getKategoriProdukSubProduk(){
    $query = $this->db->query("SELECT C.kategori_produk,B.sub_kategori_produk,COUNT(A.id_sub_kategori_produk) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_sub_kategori_produk AS B ON A.id_sub_kategori_produk = B.id_sub_kategori_produk JOIN wirausaha_kategori_produk AS C ON A.id_kategori_produk=C.id_kategori_produk WHERE A.is_dummy=0 AND B.id_kategori_produk = C.id_kategori_produk AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_sub_kategori_produk ORDER BY C.kategori_produk");
    return $query->result_array();
}
public function getKondisiProduk(){
    $query = $this->db->query("SELECT B.kondisi_produk,COUNT(A.id_kondisi_produk) AS jumlah FROM wirausaha_data AS A JOIN wirausaha_kondisi_produk AS B ON A.id_kondisi_produk = B.id_kondisi_produk WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_kondisi_produk");
    return $query->result_array();
}
public function getFakultas(){
    $query = $this->db->query("SELECT B.nama_fakultas,COUNT(A.id_fakultas) AS jumlah FROM wirausaha_data AS A JOIN fakultas AS B ON A.id_fakultas = B.kode_fakultas WHERE A.is_dummy=0 AND A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_fakultas");
    return $query->result_array();
}

public function getYear(){
    $query = $this->db->query("SELECT YEAR(created_date) AS years_ready FROM wirausaha_data GROUP BY years_ready;");
    return $query->result_array();
}

public function getWirausahaTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as wirausaha FROM wirausaha_data as A where Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKategoriKelompokStartUpTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kkstartup FROM wirausaha_data as A where   id_kategori_kelompok = 1 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKategoriKelompokScaleUpTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kkscaleup FROM wirausaha_data as A where    id_kategori_kelompok = 2 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getPeriode1Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as periode1 FROM wirausaha_data as A where   id_periode = 1 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getPeriode2Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as periode2 FROM wirausaha_data as A where   id_periode = 2 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKategoriProdukTeknologiTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kpt FROM wirausaha_data as A where  id_kategori_produk = 1 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKategoriProdukNonTeknologiTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kpnt FROM wirausaha_data as A where  id_kategori_produk = 2 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getSubKategoriProdukTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as skp FROM wirausaha_data as A where Year(created_date) = '{$tahun}' GROUP BY id_sub_kategori_produk");
    return $query->row_array();
}

public function getKondisiProduk1Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kp1 FROM wirausaha_data as A where id_kondisi_produk = 1 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKondisiProduk2Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kp2 FROM wirausaha_data as A where id_kondisi_produk = 2 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKondisiProduk3Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kp3 FROM wirausaha_data as A where id_kondisi_produk = 3 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getKondisiProduk4Tahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as kp4 FROM wirausaha_data as A where id_kondisi_produk = 4 AND Year(created_date) = '{$tahun}'");
    return $query->row_array();
}

public function getFakultasTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_wirausaha) as fakultas FROM wirausaha_data as A where Year(created_date) = '{$tahun}' GROUP BY id_fakultas");
    return $query->row_array();
}



}
