<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MBansos extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 't_bansos as a';
    public function getBansos()
    {   
         $filterdata = array(
            "tgl_awal" => $this->input->post('tgl_awal'),
            "tgl_akhir" => $this->input->post('tgl_akhir'),
            "id_bansos_sumber" => $this->input->post('id_bansos_sumber'),
            "status" => $this->input->post('status'),
        );
        if($filterdata["id_bansos_sumber"])
        {
            $query = $this->db->where('a.id_bansos_sumber', $filterdata["id_bansos_sumber"]);
        }
        if($filterdata["status"])
        {
            $query = $this->db->where('a.status', $filterdata["status"]);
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

        $query = $this->db->from('t_bansos as a')
        ->join('t_bansos_status as b', 'a.status = b.id')
        ->get();
		return $query->result_array();

    }

    private function _get_datatables_query()
    {

        $this->db->from('t_bansos');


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
        $query = $this->db->get('t_bansos');
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from('t_bansos');
        return $this->db->count_all_results();
    }

    public function getDataById($id)
    {   
        $this->db->select('a.judul,c.nama_sumber,a.jumlah_dana,a.created_date,d.nama,e.nama_fakultas,a.created_by')
        ->join('t_bansos_sumber as c', 'a.id_bansos_sumber=c.id_bansos_sumber')
        ->join('t_bansos_status as d', 'a.status=d.id')
        ->join('fakultas as e', 'a.kode_fakultas=e.kode_fakultas');
        return $this->db->get_where($this->table, ['a.id_bansos' => $id])->row_array(); 
    }

    public function getDataByIdMhs($id)
    {   
        $this->db->select('*');
        return $this->db->get_where('t_bansos_mhs', ['id_bansos' => $id])->result_array(); 
    }

    public function getSumber(){
        $query = $this->db->query("SELECT B.nama_sumber,COUNT(A.id_bansos_sumber) AS jumlah FROM t_bansos AS A JOIN t_bansos_sumber AS B ON A.id_bansos_sumber = B.id_bansos_sumber WHERE A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.id_bansos_sumber");
        return $query->result_array();
    }
    public function getStatus(){
        $query = $this->db->query("SELECT B.nama,COUNT(A.status) AS jumlah FROM t_bansos AS A JOIN t_bansos_status AS B ON A.status = B.id WHERE A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.status");
        return $query->result_array();
    }

    public function getFakultas(){
        $query = $this->db->query("SELECT B.nama_fakultas,COUNT(A.kode_fakultas) AS jumlah FROM t_bansos AS A JOIN fakultas AS B ON A.kode_fakultas = B.kode_fakultas WHERE A.created_date>DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY A.kode_fakultas");
        return $query->result_array();

    }
    public function getBansos1thn(){
        $query = $this->db->query("SELECT DATE_FORMAT(created_date,'%Y') AS tahun,DATE_FORMAT(created_date,'%m') AS bulan,DATE_FORMAT(created_date,'%M') AS namabulan,Date_format(created_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM t_bansos WHERE created_date>DATE_SUB(NOW(), INTERVAL 1 YEAR)  GROUP BY tahun,bulan,namabulan,tahunbulan");
        return $query->result_array();
    }

    public function getJumlahBansos1thn(){
        $query = $this->db->query("SELECT COUNT(*) as jumlah FROM t_bansos WHERE created_date>DATE_SUB(NOW(), INTERVAL 1 YEAR)");
        return $query->result_array();
    }

    public function getJumlahBansosAll(){
        $query = $this->db->query("SELECT COUNT(*) as jumlah FROM t_bansos");
        return $query->result_array();
    }

	public function count_all_skpjk($tahun)
	{
		$query = $this->db->query("select ifnull(count(jumlah_dana), 0) a from (SELECT judul, jumlah_dana,created_date FROM `t_bansos`
		where YEAR(created_date) = {$tahun}
		GROUP BY judul, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_status_skpjk($id, $tahun)
	{
		$query = $this->db->query("select ifnull(count(jumlah_dana), 0) a from (SELECT judul, jumlah_dana,created_date FROM `t_bansos`
		where YEAR(created_date) = {$tahun}
		and status = {$id}
		GROUP BY judul, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_nom_skpjk($tahun)
	{
		$query = $this->db->query("select ifnull(sum(jumlah_dana), 0) a from (SELECT judul, jumlah_dana,created_date FROM `t_bansos`
		where YEAR(created_date) = {$tahun}
		GROUP BY judul, DATE_FORMAT(`created_date`,'%y-%m-%d'), status) a");
		return $query->row_array(); 
	}

	public function count_status_nom_skpjk($id, $tahun)
	{
		$query = $this->db->query("select ifnull(sum(jumlah_dana), 0) a from (SELECT judul, jumlah_dana,created_date FROM `t_bansos`
		where YEAR(created_date) = {$tahun}
		and status = {$id}
		GROUP BY judul, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_nom_ukm($tahun)
	{
		$query = $this->db->query("select ifnull(sum(a), 0) ab from (select sum(nominal_pengajuan) a from (SELECT judul, nominal_pengajuan FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a
		union all
		select sum(nominal_disetujui) a from (SELECT judul, nominal_disetujui FROM `bansos_ormawa` a
				join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
				where YEAR(a.created_date) = {$tahun}
				order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a
		) ab");
		return $query->row_array(); 
	}

	public function count_pengajuan_nom_ukm($tahun)
	{
		$query = $this->db->query("select ifnull(sum(nominal_pengajuan), 0) a from (SELECT judul, nominal_pengajuan FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_disetujui_nom_ukm($tahun)
	{
		$query = $this->db->query("select ifnull(sum(nominal_disetujui), 0) a from (SELECT judul, nominal_disetujui FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_ukm($tahun)
	{
		$query = $this->db->query("select ifnull(count(*), 0) a from (SELECT judul FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and status in (1,2,3,4,5,6,7,8,9)
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_status_ukm($id, $tahun)
	{
		$query = $this->db->query("select ifnull(count(*), 0) a from (SELECT judul FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and status = {$id}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_nom_kompetisi($tahun)
	{
		$query = $this->db->query("select ifnull(sum(a), 0) a from (SELECT nama_kompetisi, dana_diajukan a FROM `bansos_kompetisi`
		where YEAR(created_date) = {$tahun}
		GROUP BY nama_kompetisi, dana_diajukan, status
		order by nama_kompetisi, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_status_nom_kompetisi($id, $tahun)
	{
		$query = $this->db->query("select ifnull(sum(a), 0) a from (SELECT nama_kompetisi, dana_diajukan a FROM `bansos_kompetisi`
		where YEAR(created_date) = {$tahun}
		and status = {$id}
		GROUP BY nama_kompetisi, dana_diajukan
		order by nama_kompetisi, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_kompetisi($tahun)
	{
		$query = $this->db->query("select ifnull(count(*), 0) a from (SELECT nama_kompetisi, dana_diajukan a FROM `bansos_kompetisi`
		where YEAR(created_date) = {$tahun}
		GROUP BY nama_kompetisi, dana_diajukan, status
		order by nama_kompetisi, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_status_kompetisi($id, $tahun)
	{
		$query = $this->db->query("select ifnull(count(a), 0) a from (SELECT nama_kompetisi, dana_diajukan a FROM `bansos_kompetisi`
		where YEAR(created_date) = {$tahun}
		and status = {$id}
		GROUP BY nama_kompetisi, dana_diajukan
		order by nama_kompetisi, DATE_FORMAT(`created_date`,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function get_list_stats_skpjk($id,$tahun)
	{
		$query = $this->db->from('t_bansos a')
				 ->where('YEAR(created_date)', $tahun)
				 ->where('status', $id)
				 ->group_by(array("judul", "DATE_FORMAT(`created_date`,'%y-%m-%d')"))
				 ->join('t_bansos_status b', 'a.status = b.id')
				 ->get();
		return $query->result_array();
	}

	public function get_list_stats_ukm($id,$tahun,$status,$export=false)
	{
		if($id != '1' && $status=='false')
		{
			$val = array(4,9);
			$this->db->where_in('a.status', $val);
		}
		if($status != 'false')
		{
			$this->db->where('a.status', $status);
		}
		if($export==true)
		{
			$query = $this->db->select('*');
		}
		else
		{
			$query = $this->db->select('id_detail_bansos, judul, nominal_pengajuan, nominal_disetujui, c.status status');
		}
		$query = $this->db->from('bansos_ormawa a')
				 ->join('bansos_ormawa_detail_kegiatan b', "a.id_bansos = b.id_bansos")
				 ->join('bansos_ormawa_status c', "a.status = c.id")
				 ->where('YEAR(a.created_date)', $tahun)
				 ->get();
		return $query->result_array();
	}

	public function get_list_stats_komp($id,$tahun,$export=false)
	{
		if($export==true)
		{
			$query = $this->db->select('*');
		}
		else
		{
			$query = $this->db->select('id_bansos, nama_kompetisi, dana_diajukan, c.status status');
		}
		$query = $this->db->from('bansos_kompetisi a')
				 ->join('bansos_kompetisi_status c', "a.status = c.id")
				 ->where('YEAR(a.created_date)', $tahun)
				 ->where('a.status', $id)
				 ->group_by(array("nama_kompetisi", "dana_diajukan"))
				 ->get();
		return $query->result_array();
	}

	public function get_skpjk_by_id($id)
	{
		$query = $this->db->from('t_bansos a')
				 ->select('a.created_date, judul, jumlah_dana, nama_sumber, nama, nama_fakultas, created_by, created_email')
				 ->join('t_bansos_status b', 'a.status = b.id')
				 ->join('t_bansos_sumber c', 'a.id_bansos_sumber = c.id_bansos_sumber')
				 ->join('fakultas d', 'a.kode_fakultas = d.kode_fakultas')
				 ->where('id_bansos', $id)
				 ->get();
		return $query->result_array();
	}

	public function get_komp_by_id($id)
	{
		$query = $this->db->from('bansos_kompetisi a')
				 ->select('a.created_date, nama_kompetisi, waktu_mulai, waktu_akhir, tempat, nama_lingkup, divisi, deskripsi, penyelenggara,
				 nim_pic, nama_pic, email_pic, namabank_pic, norek_pic, dana_diajukan, dana_disetujui, c.status,
				 diketahui_oleh_jenis, diketahui_oleh_nip_nim, diketahui_oleh_nama, disetujui_oleh_nip,disetujui_oleh_nama')
				 ->join('lingkup_tingkat b', 'a.tingkat = b.no_lingkup')
				 ->join('bansos_kompetisi_status c', 'a.status = c.id')
				 ->where('id_bansos', $id)
				 ->get();
		return $query->result_array();
	}
}
