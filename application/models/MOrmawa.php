<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MOrmawa extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	var $table = 'organisasi_kemahasiswaan AS a';
	public function getORMAWA($export=false)
	{
		$status = $this->input->post('status');
		$filterdata = array(
			"jenis_ormawa" => $this->input->post('jenis_ormawa'),
			"kategori" => $this->input->post('kategori'),
		);
		if($status=="a"and $status)
		{
			$query = $this->db->where('status_aktif', 1);
		}else if($status=="ta")
		{
			$query = $this->db->where('status_aktif', 0);
		}
		
		if($filterdata["jenis_ormawa"])
		{
			$query = $this->db->where('tipe_organisasi', $filterdata["jenis_ormawa"]);
		}
		if($filterdata["kategori"])
		{
			$query = $this->db->where('kategori', $filterdata["kategori"]);
		}
		
		if($export==true)
		{
			$query = $this->db->select('b.kategori,a.singkatan, a.nama_organisasi,a.id_org_kemahasiswaan as id,a.tahun_berdiri,a.jumlah_anggota, tipe_organisasi, anggota_aktif, alamat_surat, alamat_sekretariat, fasilitas, logo, bentuk_sekretariat, jadwal_kegiatan, tempat_kegiatan, kegiatan_sebelum, rencana_kegiatan, rutin, non_rutin, visi, misi_unit, email_ormawa, website, facebook, instagram, twitter, line, telp, pengurus, pembimbing, a.prestasi, a.lampiran')
				->from($this->table)
				->join('organisasi_kemahasiswaan_kategori as b', 'a.kode_kategori = b.kode_kategori','left')
				->join('tipe_organisasi as c', 'a.id_tipe_org = c.id_tipe_org','left')
				->join('pengurus_ukm p1', 'a.id_org_kemahasiswaan = p1.id_org_kemahasiswaan','left')
				->join('(SELECT id_org_kemahasiswaan, MAX(tanggal) tanggal FROM pengurus_ukm GROUP BY id_org_kemahasiswaan) p2', 'p1.id_org_kemahasiswaan = p2.id_org_kemahasiswaan AND p1.tanggal = p2.tanggal','left')
				->where_not_in('nama_organisasi', '')
				->where('status_aktif', 1)
				->group_by('nama_organisasi')
				->get();
				return $query->result_array();
		}else
        {
			$query = $this->db->select('b.kategori,a.nama_organisasi,a.id_org_kemahasiswaan as id,a.tahun_berdiri,a.jumlah_anggota,a.status_aktif')
				->from($this->table)
				->join('organisasi_kemahasiswaan_kategori as b', 'a.kode_kategori = b.kode_kategori','left')
				->join('tipe_organisasi as c', 'a.id_tipe_org = c.id_tipe_org','left')
				->where_not_in('nama_organisasi', '')
				->where('status_aktif', 1)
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

	public function count_all_nom_bantuan($bantuan, $tahun)
	{
		$query = $this->db->query("select ifnull(sum(a), 0) ab from (select sum(nominal_pengajuan) a from (SELECT judul, nominal_pengajuan FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a
		union all
		select sum(nominal_disetujui) a from (SELECT judul, nominal_disetujui FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a
		) ab");
		return $query->row_array(); 
	}

	public function count_pengajuan_nom_bantuan($bantuan, $tahun)
	{
		$query = $this->db->query("select ifnull(sum(nominal_pengajuan), 0) a from (SELECT judul, nominal_pengajuan FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_disetujui_nom_bantuan($bantuan, $tahun)
	{
		$query = $this->db->query("select ifnull(sum(nominal_disetujui), 0) a from (SELECT judul, nominal_disetujui FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_all_bantuan($bantuan, $tahun)
	{
		$query = $this->db->query("select ifnull(count(*), 0) a from (SELECT judul FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and status in (1,2,3,4,5,6,7,8,9)
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	public function count_status_bantuan($bantuan, $id, $tahun)
	{
		$query = $this->db->query("select ifnull(count(*), 0) a from (SELECT judul FROM `bansos_ormawa` a
		join bansos_ormawa_detail_kegiatan b on a.id_bansos = b.id_bansos
		where YEAR(a.created_date) = {$tahun}
		and status = {$id}
		and jenis_bantuan = {$bantuan}
		order by judul, DATE_FORMAT(a.created_date,'%y-%m-%d')) a");
		return $query->row_array(); 
	}

	var $tabel = 'kegiatan_mahasiswa';

	public function getDataByOrgId($id)
    {	

        $this->db->select("nama_organisasi, tipe_organisasi, jumlah_anggota, anggota_aktif, alamat_surat, alamat_sekretariat, fasilitas, logo, bentuk_sekretariat, jadwal_kegiatan, tempat_kegiatan, kegiatan_sebelum, rencana_kegiatan, rutin, non_rutin, visi, misi_unit, email_ormawa, website, facebook, instagram, twitter, line, tahun_berdiri, telp, pengurus, pembimbing")
				 ->join('tipe_organisasi', "organisasi_kemahasiswaan.id_tipe_org = tipe_organisasi.id_tipe_org","left")
				 ->join('pengurus_ukm', "organisasi_kemahasiswaan.id_org_kemahasiswaan = pengurus_ukm.id_org_kemahasiswaan","left")
				 ->order_by('pengurus_ukm.tanggal','desc');
        return $this->db->get_where("organisasi_kemahasiswaan", ["organisasi_kemahasiswaan.id_org_kemahasiswaan" => $id])->row_array(); 

    }

	public function getDataByOrgKegiatan($id)
    {
		$filterdata = array(
			"tgl_awal" => $this->input->post('tgl_awal'),
			"tgl_akhir" => $this->input->post('tgl_akhir'),
		);

		if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
			if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
			{
				$tgl_awal = "and waktu_kegiatan_event >= '{$filterdata["tgl_akhir"]}'";
				$tgl_akhir = "AND waktu_kegiatan_event <= '{$filterdata["tgl_awal"]}'";

			} else {
				$tgl_awal = "and waktu_kegiatan_event >= '{$filterdata["tgl_awal"]}'";
				$tgl_akhir = "AND waktu_kegiatan_event <= '{$filterdata["tgl_akhir"]}'";
			}

        } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
		{
			$tgl_awal = "and waktu_kegiatan_event >= '{$filterdata["tgl_awal"]}'";
			$tgl_akhir = '';

		} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			$tgl_awal = '';
			$tgl_akhir = "AND waktu_kegiatan_event <= '{$filterdata["tgl_akhir"]}'";
		}
		else
		{
			$tgl_awal = "and waktu_kegiatan_event >= DATE_SUB(curdate(), INTERVAL 1 YEAR)";
			$tgl_akhir = "AND waktu_kegiatan_event <= curdate()";
		}
        $query = $this->db->query("select nama_kegiatan, nama_event, waktu_kegiatan_event FROM `kegiatan_mahasiswa`
		join kegiatan_mahasiswa_event on kegiatan_mahasiswa.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan
		where id_org_kemahasiswaan = {$id} {$tgl_awal} {$tgl_akhir}"); 
		return $query->result_array();

    }

	public function get_list_stats($id,$tipe,$tahun,$status,$export=false)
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
		$query = $this->db->from('bansos_ormawa a')
				 ->join('bansos_ormawa_detail_kegiatan b', "a.id_bansos = b.id_bansos")
				 ->where('YEAR(a.created_date)', $tahun)
				 ->where('a.jenis_bantuan', $tipe);

		if($export==true)
		{	
			$query = $this->db->select('a.created_date, judul, nama_kegiatan, deskripsi, c.status, d.jenis_bantuan, nominal_pengajuan, nominal_disetujui, nama_bank, no_rekening')
				 ->join('bansos_ormawa_status c', "a.status = c.id",'left')
				 ->join('bansos_ormawa_jenis_bantuan d', "a.jenis_bantuan = d.id")
				 ->get();
			
			return $query->result_array();
		}
		else
		{
			return $query->get()->result_array();
		}
	}

	public function get_stat_by_id($id)
	{
		$query = $this->db->from('bansos_ormawa a')
				 ->select('a.created_date, judul, nama_kegiatan, deskripsi, c.status, d.jenis_bantuan, nominal_pengajuan, nominal_disetujui, nama_bank, no_rekening ')
				 ->join('bansos_ormawa_detail_kegiatan b', "a.id_bansos = b.id_bansos")
				 ->join('bansos_ormawa_status c', "a.status = c.id",'left')
				 ->join('bansos_ormawa_jenis_bantuan d', "a.jenis_bantuan = d.id")
				 ->where('id_detail_bansos', $id)
				 ->get();
		return $query->result_array();
	}

}
