<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MPrestasi extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    var $table = 'default_prestasi_mahasiswa_penghargaan a';
    public function getPrestasi($export=false)
    {
		$filterdata = array(
			"ligkup" => $this->input->post('lingkup'),
			"tgl_awal" => $this->input->post('tgl_awal'),
			"tgl_akhir" => $this->input->post('tgl_akhir'),
			"juara" => $this->input->post('juara'),
			"status" => $this->input->post('status'),
		);
		if($filterdata["juara"])
		{
			$query = $this->db->where_in('penghargaan_jenis_penghargaan', $filterdata["juara"]);
		}
		if($filterdata["status"])
		{
			$query = $this->db->where_in('b.penghargaan_status', $filterdata["status"]);
		}
		if($filterdata["ligkup"])
		{
			$query = $this->db->where_in('nama_lingkup', $filterdata["ligkup"]);
		}
		if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
			if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
			{
				$query = $this->db->where('penghargaan_tanggal_berakhir >=', $filterdata["tgl_akhir"]);
				$query = $this->db->where('penghargaan_tanggal_berakhir <=', $filterdata["tgl_awal"]);
			} else {
				$query = $this->db->where('penghargaan_tanggal_berakhir >=', $filterdata["tgl_awal"]);
				$query = $this->db->where('penghargaan_tanggal_berakhir <=', $filterdata["tgl_akhir"]);
			}

        } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('penghargaan_tanggal_berakhir >=', $filterdata["tgl_awal"]);
		} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('penghargaan_tanggal_berakhir <=', $filterdata["tgl_akhir"]);
		}

		$query = $this->db->from($this->table)
			->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
			->join('default_profiles c', 'b.created_by = c.user_id')
			->join('kaprodi d', 'd.id_prodi = c.id_prodi')
			->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
			->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
			->join('status_penghargaan g', 'b.penghargaan_status = g.id_status');

        if($export==true)
		{
			$query = $this->db->select("a.id, jenis_penghargaan_ganesha, nama_peserta, nim_peserta, nama_prodi, nama_ekui, penghargaan_event, penghargaan_penyelenggara, penghargaan_tempat, penghargaan_tanggal_berakhir, nama_lingkup, status_name, 
			(CASE
				WHEN penghargaan_kategori = 1 THEN 'Tim'
				WHEN penghargaan_kategori = 2 THEN 'Individu'
				WHEN penghargaan_kategori = 'Individu' THEN 'Individu'
			ELSE ''
			END) kategori, dosen_pembimbing_nip, dosen_pembimbing_nama, IF(foto_kegiatan = '', '', concat('https://kemahasiswaan.itb.ac.id/assets/berkas_penghargaan/',a.id,'/',foto_kegiatan)) foto")
			->get();

			return $query->result_array();
		}else
        {
			$query = $this->db->select("a.id, a.created, penghargaan_penyelenggara, penghargaan_event, penghargaan_tanggal_berakhir, penghargaan_tempat, nama_lingkup")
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
        $this->db->from($this->table)
				->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				->join('default_profiles c', 'b.created_by = c.user_id')
				->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
				->where_in('b.penghargaan_status', array('0','1','2'));
        return $this->db->count_all_results();
    }

	public function count_belum_disetujui()
    {
        $this->db->from($this->table)
				->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				->join('default_profiles c', 'b.created_by = c.user_id')
				->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
				->where('b.penghargaan_status','0');
        return $this->db->count_all_results();
    }

	public function count_disetujui()
    {
        $this->db->from($this->table)
				->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				->join('default_profiles c', 'b.created_by = c.user_id')
				->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
				->where('b.penghargaan_status','1');
        return $this->db->count_all_results();
    }

	public function count_ditolak()
    {
        $this->db->from($this->table)
				->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				->join('default_profiles c', 'b.created_by = c.user_id')
				->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
				->where('b.penghargaan_status','2');
        return $this->db->count_all_results();
    }

	public function count_jenis_penghargaan()
    {
        $query = $this->db->query("select a,b from (select count(*) a, penghargaan_jenis_penghargaan b from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where penghargaan_jenis_penghargaan in (1,2,3,4,5)
		GROUP BY penghargaan_jenis_penghargaan
		union all
		select count(*), penghargaan_jenis_penghargaan from default_prestasi_mahasiswa_penghargaan a 
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where not penghargaan_jenis_penghargaan in (1,2,3,4,5)) a");
		return $query->result_array(); 
    }

	public function get_list_stats($id,$lingkup,$tipe,$export=false)
	{
		if($tipe == 'juara' and $id != 'null')
		{
			$eq = array(1,2,3,4,5);
			if(!in_array($id, $eq)){
				
				$this->db->where_not_in('penghargaan_jenis_penghargaan', $eq);
			}else
			{
				$this->db->where('penghargaan_jenis_penghargaan',$id);
			}
		}
		elseif($tipe == 'status' and $id != 'null')
		{
			$this->db->where('b.penghargaan_status',$id);
		}
		else
		{
			$eq = array(0,1,2);
			$this->db->where_in('b.penghargaan_status', $eq);
		}

		if($lingkup != 'null')
		{
			$this->db->where('nama_lingkup',$lingkup);
		}
		$query = $this->db->from($this->table)
				 ->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				 ->join('default_profiles c', 'b.created_by = c.user_id')
				 ->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				 ->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				 ->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				 ->join('status_penghargaan g', 'b.penghargaan_status = g.id_status');

		if($export==true)
		{
			$query = $this->db->select("a.id, jenis_penghargaan_ganesha, nama_peserta, nim_peserta, nama_prodi, nama_ekui, penghargaan_event, penghargaan_penyelenggara, penghargaan_tempat, penghargaan_tanggal_berakhir, nama_lingkup, status_name, 
			(CASE
				WHEN penghargaan_kategori = 1 THEN 'Tim'
				WHEN penghargaan_kategori = 2 THEN 'Individu'
				WHEN penghargaan_kategori = 'Individu' THEN 'Individu'
			ELSE ''
			END) kategori, dosen_pembimbing_nip, dosen_pembimbing_nama, IF(foto_kegiatan = '', '', concat('https://kemahasiswaan.itb.ac.id/assets/berkas_penghargaan/',a.id,'/',foto_kegiatan)) foto")
				->get();
			return $query->result_array();
		}
		else
		{
			$query = $this->db->select("a.id, a.created, penghargaan_penyelenggara, penghargaan_event, penghargaan_tanggal_berakhir, penghargaan_tempat")
				 ->get();
			return $query->result_array();
		}
	}


	public function count_by_level($lingkup)
	{
		$query = $this->db->query("select a, b from (select count(*) a, b.penghargaan_status b from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where nama_lingkup = '{$lingkup}'
		and b.penghargaan_status in ('0','1','2')
		union all
		select count(*) a, b.penghargaan_status b from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where nama_lingkup = '{$lingkup}'
		and b.penghargaan_status in ('0','1','2')
		GROUP BY b.penghargaan_status
		union all
		select count(*) a, penghargaan_jenis_penghargaan b from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where nama_lingkup = '{$lingkup}'
		and penghargaan_jenis_penghargaan in (1,2,3,4,5)
		GROUP BY penghargaan_jenis_penghargaan
		union all
		select count(*) a, penghargaan_jenis_penghargaan b from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		where nama_lingkup = '{$lingkup}'
		and not penghargaan_jenis_penghargaan in (1,2,3,4,5)) a");
		return $query->result_array();  
    }

	public function getDataById($id)
    {	
		$this->db->select("a.id, a.created, penghargaan_nama, penghargaan_penyelenggara, penghargaan_event, penghargaan_tempat, a.penghargaan_jenis_penghargaan, is_ketua, penghargaan_jenis_equivalensi, nama_ekui, nama_peserta, nim_peserta, status_name, nama_lingkup, penghargaan_tanggal_berakhir")
				->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				->join('default_profiles c', 'b.created_by = c.user_id')
				->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				->join('status_penghargaan g', 'b.penghargaan_status = g.id_status');
        return $this->db->get_where($this->table, ['a.id' => $id])->result_array(); 
    }

	public function getLampiranById($id)
    {	
		$this->db->select("concat('https://kemahasiswaan.itb.ac.id/assets/berkas_penghargaan/',a.id,'/',foto_kegiatan) foto, concat('https://kemahasiswaan.itb.ac.id/assets/berkas_penghargaan/',a.id,'/',original_name) lampiran, foto_kegiatan, original_name")
		->join('lampiran_penghargaan b', 'a.id = b.id_penghargaan','left')
		->limit(1);
		return $this->db->get_where("default_prestasi_mahasiswa_penghargaan a", ['a.id' => $id])->result_array();
	}

	public function getPesertaById($id)
	{
		$this->db->select("concat(nim_peserta,'-',nama_peserta) peserta")
				 ->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan','left');
        return $this->db->get_where($this->table, ['id' => $id])->result_array();
	}


	public function getPrestasiToExcel($list_field=false)
    {
		$filterdata = array(
			"ligkup" => $this->input->post('lingkup'),
			"tgl_awal" => $this->input->post('tgl_awal'),
			"tgl_akhir" => $this->input->post('tgl_akhir'),
			"juara" => $this->input->post('juara'),
			"status" => $this->input->post('status'),
		);
		if($filterdata["juara"])
		{
			$query = $this->db->where_in('penghargaan_jenis_penghargaan', $filterdata["juara"]);
		}
		if($filterdata["status"])
		{
			$query = $this->db->where_in('penghargaan_status', $filterdata["status"]);
		}
		if($filterdata["ligkup"])
		{
			$query = $this->db->where_in('nama_lingkup', $filterdata["ligkup"]);
		}
		if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
        {
			if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
			{
				$query = $this->db->where('penghargaan_tanggal >=', $filterdata["tgl_akhir"]);
				$query = $this->db->where('penghargaan_tanggal <=', $filterdata["tgl_awal"]);
			} else {
				$query = $this->db->where('penghargaan_tanggal >=', $filterdata["tgl_awal"]);
				$query = $this->db->where('penghargaan_tanggal <=', $filterdata["tgl_akhir"]);
			}

        } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('penghargaan_tanggal >=', $filterdata["tgl_awal"]);
		} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
		{
			$query = $this->db->where('penghargaan_tanggal <=', $filterdata["tgl_akhir"]);
		}

        
		if($list_field==true)
		{
			return $query->list_fields();
		}else
        {
			return $query->result_array();
		}
    }
}
