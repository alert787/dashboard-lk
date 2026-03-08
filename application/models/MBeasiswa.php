<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBeasiswa extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'beasiswa_list_beasiswa as a';
    public function getBeasiswa($tahun,$list_field=false,$condition)
    {
        $filterdata = array(
            "tgl_awal" => $this->input->post('tgl_awal'),
            "tgl_akhir" => $this->input->post('tgl_akhir'),
            "id_jenis_beasiswa" => $this->input->post('id_jenis_beasiswa'),
            "id_donatur" => $this->input->post('id_donatur'),
        );
        if($filterdata["id_jenis_beasiswa"])
        {
            $query = $this->db->where('a.id_jenis_beasiswa', $filterdata["id_jenis_beasiswa"]);
        }
        if($filterdata["id_donatur"])
        {
            $query = $this->db->where('a.id_donatur', $filterdata["id_donatur"]);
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
        if($condition=="pembukaan"){
            $where = "((YEAR(a.akhir_periode_beasiswa) = '{$tahun}'
            AND YEAR(a.awal_periode_beasiswa) < '{$tahun}') 
            OR (YEAR(a.awal_periode_beasiswa) = '{$tahun}' 
            AND YEAR(a.akhir_periode_beasiswa)= '{$tahun}')
            OR (YEAR(a.awal_periode_beasiswa) = '{$tahun}'
            AND YEAR(a.akhir_periode_beasiswa) > '{$tahun}'))";
        }elseif($condition=="pembiayaan"){
           $where = "((YEAR(a.akhir_periode_pembiayaan) = '{$tahun}'
           AND YEAR(a.awal_periode_pembiayaan) < '{$tahun}') 
           OR (YEAR(a.awal_periode_pembiayaan) = '{$tahun}' 
           AND YEAR(a.akhir_periode_pembiayaan)= '{$tahun}')
           OR (YEAR(a.awal_periode_pembiayaan) = '{$tahun}'
           AND YEAR(a.akhir_periode_pembiayaan) > '{$tahun}'))";
       }
       $query = $this->db->from($this->table)
       ->join('beasiswa_jenis_beasiswa as b', 'a.id_jenis_beasiswa = b.id')
       ->join('beasiswa_donatur as c','a.id_donatur = c.id_donatur')
       ->where($where)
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

    $this->db->from('beasiswa_list_beasiswa');


}

function get_datatables()
{
    $this->_get_datatables_query();
    if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
    $query = $this->db->get();
    return $query->result();
}


function count_filtered($tahun,$condition)
{
    if($condition=="pembukaan"){
        $where = "((YEAR(akhir_periode_beasiswa) = '{$tahun}'
        AND YEAR(awal_periode_beasiswa) < '{$tahun}') 
        OR (YEAR(awal_periode_beasiswa) = '{$tahun}' 
        AND YEAR(akhir_periode_beasiswa)= '{$tahun}')
        OR (YEAR(awal_periode_beasiswa) = '{$tahun}'
        AND YEAR(akhir_periode_beasiswa) > '{$tahun}'))";
    }elseif($condition=="pembiayaan"){
       $where = "((YEAR(akhir_periode_pembiayaan) = '{$tahun}'
       AND YEAR(awal_periode_pembiayaan) < '{$tahun}') 
       OR (YEAR(awal_periode_pembiayaan) = '{$tahun}' 
       AND YEAR(akhir_periode_pembiayaan)= '{$tahun}')
       OR (YEAR(awal_periode_pembiayaan) = '{$tahun}'
       AND YEAR(akhir_periode_pembiayaan) > '{$tahun}'))";
   }

   $query = $this->db->from($this->table)->where($where)->get();

   return $query->num_rows();
}

public function count_all($tahun,$condition)
{       
   if($condition=="pembukaan"){
    $where = "((YEAR(akhir_periode_beasiswa) = '{$tahun}'
    AND YEAR(awal_periode_beasiswa) < '{$tahun}') 
    OR (YEAR(awal_periode_beasiswa) = '{$tahun}' 
    AND YEAR(akhir_periode_beasiswa)= '{$tahun}')
    OR (YEAR(awal_periode_beasiswa) = '{$tahun}'
    AND YEAR(akhir_periode_beasiswa) > '{$tahun}'))";
}elseif($condition=="pembiayaan"){
   $where = "((YEAR(akhir_periode_pembiayaan) = '{$tahun}'
   AND YEAR(awal_periode_pembiayaan) < '{$tahun}') 
   OR (YEAR(awal_periode_pembiayaan) = '{$tahun}' 
   AND YEAR(akhir_periode_pembiayaan)= '{$tahun}')
   OR (YEAR(awal_periode_pembiayaan) = '{$tahun}'
   AND YEAR(akhir_periode_pembiayaan) > '{$tahun}'))";
}

$this->db->from('beasiswa_list_beasiswa')->where($where);

return $this->db->count_all_results();
}   


public function getPenerimaBeasiswaTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(A.userid_pemohon) as permohonan FROM beasiswa_permohonan as A JOIN beasiswa_list_beasiswa as B ON A.id_beasiswa = B.id_beasiswa where A.status = 2 AND 
        ((YEAR(B.akhir_periode_pembiayaan) = '{$tahun}'
            AND YEAR(B.awal_periode_pembiayaan) <'{$tahun}') 
        OR (YEAR(B.awal_periode_pembiayaan) = '{$tahun}' 
            AND YEAR(B.akhir_periode_pembiayaan)='{$tahun}')
        OR (YEAR(B.awal_periode_pembiayaan) = '{$tahun}'
            AND YEAR(B.akhir_periode_pembiayaan) > '{$tahun}'))");
    return $query->row_array();
}

public function getBeasiswaOpenTahun($tahun)
{   
    $query = $this->db->query("SELECT COUNT(id_beasiswa) as beasiswaOpen FROM beasiswa_list_beasiswa as A where 
       (YEAR(akhir_periode_beasiswa) = '{$tahun}'
        AND YEAR(awal_periode_beasiswa) <'{$tahun}') 
       OR (YEAR(awal_periode_beasiswa) = '{$tahun}' 
        AND YEAR(akhir_periode_beasiswa)='{$tahun}')
       OR (YEAR(awal_periode_beasiswa) = '{$tahun}'
        AND YEAR(akhir_periode_beasiswa) >'{$tahun}')");
    return $query->row_array();
}

public function getPermohonanDaftarTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(A.userid_pemohon) as permohonanOpen FROM beasiswa_permohonan as A 
        JOIN beasiswa_list_beasiswa as B ON A.id_beasiswa = B.id_beasiswa where 
        ((YEAR(B.akhir_periode_beasiswa) = '{$tahun}'
            AND YEAR(B.awal_periode_beasiswa) < '{$tahun}') 
        OR (YEAR(B.awal_periode_beasiswa) = '{$tahun}' 
            AND YEAR(B.akhir_periode_beasiswa)= '{$tahun}')
        OR (YEAR(B.awal_periode_beasiswa) = '{$tahun}'
            AND YEAR(B.akhir_periode_beasiswa) > '{$tahun}'))");
    return $query->row_array();
}

public function getBeasiswaAktifTahun($tahun)
{   
    $query = $this->db->query("SELECT COUNT(id_beasiswa) as beasiswa FROM beasiswa_list_beasiswa as A where (YEAR(akhir_periode_pembiayaan) = '{$tahun}'
        AND YEAR(awal_periode_pembiayaan) <'{$tahun}') 
    OR (YEAR(awal_periode_pembiayaan) = '{$tahun}' 
        AND YEAR(akhir_periode_pembiayaan)='{$tahun}')
    OR (YEAR(awal_periode_pembiayaan) = '{$tahun}'
        AND YEAR(akhir_periode_pembiayaan) > '{$tahun}')");
    return $query->row_array();
}


public function getDataById($id)
{   
    $this->db->select('*')
    ->join('beasiswa_donatur as b', 'a.id_donatur=b.id_donatur')
    ->join('beasiswa_jenis_beasiswa as c', 'a.id_jenis_beasiswa=c.id');

    return $this->db->get_where($this->table, ['id_beasiswa' => $id])->row_array(); 
}

public function getBeasiswaAll(){
    $query = $this->db->query("SELECT DATE_FORMAT(A.tgl_input,'%Y') AS tahun,DATE_FORMAT(A.tgl_input,'%m') AS bulan,DATE_FORMAT(A.tgl_input,'%M') AS namabulan, COUNT(*) as jumlah FROM beasiswa_list_beasiswa as A  GROUP BY tahun,bulan ORDER BY tahun,bulan");
    return $query->result_array();
}
public function getJenisBeasiswa(){
    $query = $this->db->query("SELECT B.jenis_beasiswa,COUNT(A.id_jenis_beasiswa) AS jumlah FROM beasiswa_list_beasiswa AS A JOIN beasiswa_jenis_beasiswa AS B ON A.id_jenis_beasiswa = B.id WHERE  A.tgl_input>DATE_SUB(now(),INTERVAL 1 YEAR) GROUP BY A.id_jenis_beasiswa"); 
    return $query->result_array();   
}

public function getDonaturBeasiswa()
{
    $query = $this->db->query("SELECT B.nama_donatur,COUNT(A.id_donatur) as jumlah FROM beasiswa_list_beasiswa AS A JOIN beasiswa_donatur AS B ON A.id_donatur = B.id_donatur WHERE A.tgl_input>DATE_SUB(now(),INTERVAL 1 YEAR) GROUP BY A.id_donatur");
    return $query->result_array();
}

public function getJumlahBeasiswa1thn()
{
    $query = $this->db->query("SELECT DATE_FORMAT(A.tgl_input,'%Y') AS tahun,DATE_FORMAT(A.tgl_input,'%m') AS bulan,DATE_FORMAT(A.tgl_input,'%M') AS namabulan,Date_format(A.tgl_input,'%Y-%M') as tahunbulan, COUNT(*) as jumlah FROM beasiswa_list_beasiswa as A  WHERE A.tgl_input>DATE_SUB(now(), interval 1 year)  GROUP BY tahun,bulan,namabulan,tahunbulan ORDER BY tahun,bulan");
    return $query->result_array();
}

public function getJumlahPermohonanBeasiswa1thn()
{
    $query = $this->db->query("SELECT COUNT(*) AS jumlah FROM beasiswa_permohonan WHERE  tgl_input>DATE_SUB(now(),INTERVAL 1 YEAR)");
    return $query->result_array();
}

public function getBeasiswaPermohonan1thn(){
    $query = $this->db->query("SELECT B.nama_beasiswa,count(A.id_beasiswa) AS jumlah FROM beasiswa_permohonan AS A JOIN beasiswa_list_beasiswa AS B ON A.id_beasiswa = B.id_beasiswa WHERE A.tgl_input>DATE_SUB(now(),INTERVAL 1 YEAR) group by A.id_beasiswa");
    return $query->result_array();
}

public function getBeasiswaTahun($tahun)
{   
    $query = $this->db->query("SELECT COUNT(id_beasiswa) as beasiswa FROM beasiswa_list_beasiswa as A where Year(tgl_input) = '{$tahun}'");
    return $query->row_array();
}

public function getPermohonanTahun($tahun)
{
    $query = $this->db->query("SELECT COUNT(id_permohonan) as permohonan FROM beasiswa_permohonan as A where Year(tgl_input) = '{$tahun}'");
    return $query->row_array();
}

public function getPermohonanBeasiswa($id)
{
    $query = $this->db->from('beasiswa_permohonan as a')
    ->join('default_profiles as b', 'a.userid_pemohon = b.user_id')
    ->join('beasiswa_keterangan_status as c','a.status = c.id')
    ->join('prodi as d','b.id_prodi = d.id_prodi')
    ->join('fakultas as e','d.kode_fakultas=e.kode_fakultas')
    ->where('id_beasiswa',$id)->get();
    return $query->result_array();

}

function count_permohonan_filtered($id)
{
    $query = $this->db->from('beasiswa_permohonan as a')->where("id_beasiswa",$id)->get();

    return $query->num_rows();
}

public function count_permohonan_all($id)
{
    $this->db->from('beasiswa_permohonan')->where("id_beasiswa",$id);

    return $this->db->count_all_results();
}

}
