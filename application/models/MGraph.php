<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MGraph extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function getPieKegiatan()
	{
		$query = $this->db->query("select singkatan, count(a) as jumlah from 
			(SELECT singkatan, kegiatan_mahasiswa.nama_kegiatan a FROM `kegiatan_mahasiswa`
			join kegiatan_mahasiswa_event on kegiatan_mahasiswa.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan
			join organisasi_kemahasiswaan on kegiatan_mahasiswa.id_org_kemahasiswaan = organisasi_kemahasiswaan.id_org_kemahasiswaan
			WHERE DATE_FORMAT(waktu_kegiatan_event, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')
			GROUP BY waktu_kegiatan_event, nama_kegiatan, singkatan) as a
		GROUP BY singkatan
		order by jumlah desc
		limit 5"); 
		return $query->result_array();
	}

	public function getLineKegiatan()
    {	
		$query = $this->db->query("select count(*) jumlah,DATE_FORMAT(waktu_kegiatan_event,'%m-%Y') bulan from (SELECT nama_kegiatan, kegiatan_mahasiswa.id_kegiatan, nama_event, waktu_kegiatan_event
		FROM kegiatan_mahasiswa
		join kegiatan_mahasiswa_event on kegiatan_mahasiswa.id_kegiatan = kegiatan_mahasiswa_event.id_kegiatan
		where waktu_kegiatan_event >= (CURDATE() + INTERVAL (1 - DAY(CURDATE())) DAY) - INTERVAL 12 MONTH AND
		waktu_kegiatan_event < (CURDATE() + INTERVAL (1 - DAY(CURDATE())) DAY) + INTERVAL 1 MONTH    
		GROUP BY nama_kegiatan, waktu_kegiatan_event) as a
		GROUP BY DATE_FORMAT(`waktu_kegiatan_event`,'%Y-%m')"); 
		return $query->result_array();
    }

	// public function getBarKegiatan()
	// {
	// 	$query = $this->db->query("select sum(ab) jumlah, DATE_FORMAT(`waktu_kegiatan_event`,'%b-%Y') bulan 
	// 	from (select nama_kegiatan,waktu_kegiatan_event, cast(replace(replace(TRIM(TRAILING '.50' from TRIM(TRAILING '.00' from TRIM(TRAILING ',00' from replace(replace(replace(replace(replace(replace(replace(dana,'Rp. ',''),'Rp ',''),'RP',''),'Rp',''),'-',''),' ',''),'\t','')))),'.',''),',','') as UNSIGNED) as ab from kegiatan_mahasiswa a
	// 	join kegiatan_mahasiswa_event b on a.id_kegiatan = b.id_kegiatan
	// 	join venue_kegiatan c on b.id_venue = c.id_venue
	// 	where waktu_kegiatan_event >= (CURDATE() + INTERVAL (1 - DAY(CURDATE())) DAY) - INTERVAL 12 MONTH AND
	// 			waktu_kegiatan_event < (CURDATE() + INTERVAL (1 - DAY(CURDATE())) DAY) + INTERVAL 1 MONTH 
	// 	GROUP BY nama_kegiatan
	// 	order by waktu_kegiatan_event) a
	// 	GROUP BY DATE_FORMAT(`waktu_kegiatan_event`,'%y-%m')"); 
	// 	return $query->result_array();
	// }

	public function getListLineKegiatan($date,$export=false)
	{
		$query = $this->db->from("kegiatan_mahasiswa a")
				->join("kegiatan_mahasiswa_event b","a.id_kegiatan = b.id_kegiatan") 
				->join("organisasi_kemahasiswaan c","a.id_org_kemahasiswaan = c.id_org_kemahasiswaan")
				->where("DATE_FORMAT(waktu_kegiatan_event,'%m-%y') = DATE_FORMAT('{$date}','%m-%y')")
				->GROUP_BY(array("nama_kegiatan", "waktu_kegiatan_event")); 

		if($export==true)
		{
			$query = $this->db->select("nama_organisasi, nama_kegiatan, tujuan, deskripsi_k, responsible_nim, responsible_name, IF(nama_event = '', nama_kegiatan, nama_event) as nama_event, waktu_kegiatan_event, waktu_kegiatan_event_akhir, waktu_mulai_event, waktu_akhir_event, tempat_kegiatan_event")
			->order_by("waktu_kegiatan_event, waktu_mulai_event")
			->get();
			return $query->result_array();
		}
		else
		{
			$query = $this->db->select("nama_kegiatan, a.id_kegiatan id, nama_event, waktu_kegiatan_event, singkatan")
			->get();
			return $query->result_array();
		}
	}

	public function getListPieKegiatan($ukm,$export=false)
	{
		$query = $this->db->from("kegiatan_mahasiswa a")
				->join("kegiatan_mahasiswa_event b","a.id_kegiatan = b.id_kegiatan") 
				->join("organisasi_kemahasiswaan c","a.id_org_kemahasiswaan = c.id_org_kemahasiswaan")
				->where("DATE_FORMAT(waktu_kegiatan_event, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")
				->where("singkatan = '{$ukm}'")
				->GROUP_BY(array("waktu_kegiatan_event", "nama_kegiatan")); 

		if($export==true)
		{
			$query = $this->db->select("nama_organisasi, nama_kegiatan, tujuan, deskripsi_k, responsible_name, responsible_nim, IF(nama_event = '', nama_kegiatan, nama_event) as nama_event, waktu_kegiatan_event, waktu_kegiatan_event_akhir, waktu_mulai_event, waktu_akhir_event, tempat_kegiatan_event")
			->order_by("waktu_kegiatan_event, waktu_mulai_event")
			->get();
			return $query->result_array();
		}
		else
		{
			$query = $this->db->select("nama_kegiatan, a.id_kegiatan id, nama_event, waktu_kegiatan_event, singkatan")
			->get();
			return $query->result_array();
		}
	}

	// public function getBarPrestasiInt($level)
	// {	
	// 	$query = "select * from (select distinct fakultas, count(penghargaan_event) jumlah from  kaprodi e
	// 	left join
	// 	(SELECT distinct penghargaan_event,id_prodi,penghargaan_jenis_penghargaan FROM default_prestasi_mahasiswa_penghargaan a
	// 			join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
	// 			join default_profiles d on b.nim_peserta = d.nim
	// 			where penghargaan_jenis_penghargaan in (5)
	// 			and penghargaan_level = {$level}
	// 			and not a.penghargaan_status = 2
	// 			and penghargaan_tanggal_berakhir >= curdate() - interval 1 year) a
	// 			on a.id_prodi = e.id_prodi
	// 			GROUP BY fakultas";
		
	// 	for ($x = 4; $x >= 1; $x--) {
	// 		$query .= " union all
	// 		select distinct fakultas, count(penghargaan_event) from  kaprodi e
	// 		left join
	// 		(SELECT distinct penghargaan_event,id_prodi,penghargaan_jenis_penghargaan FROM default_prestasi_mahasiswa_penghargaan a
	// 				join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
	// 				join default_profiles d on b.nim_peserta = d.nim
	// 				where penghargaan_jenis_penghargaan in ({$x})
	// 				and penghargaan_level = {$level}
	// 				and not a.penghargaan_status = 2
	// 				and penghargaan_tanggal_berakhir >= curdate() - interval 1 year) a
	// 				on a.id_prodi = e.id_prodi
	// 				GROUP BY fakultas";
	// 	}
				
	// 	$query.=") a
	// 	where not fakultas in ('NONFS','SPS')";
		
	// 	$result = $this->db->query($query);
   	// 	return $result->result_array();
	// }

	public function getBarPrestasiSelectedFakultas($fakultas)
	{
		$query = "select penghargaan_jenis_penghargaan, 
		sum(CASE WHEN yp = YEAR(curdate()) - 5 THEN 1
			 else 0
		END) y0,
		sum(CASE WHEN yp = YEAR(curdate()) - 4 THEN 1
			 else 0
		END) y1,
		sum(CASE WHEN yp = YEAR(curdate()) - 3 THEN 1
				 else 0
		END) y2,
		sum(CASE WHEN yp = YEAR(curdate()) - 2 THEN 1
				 else 0
		END) y3,
		sum(CASE WHEN yp = YEAR(curdate()) - 1 THEN 1
				 else 0
		END) y4,
		sum(CASE WHEN yp = YEAR(curdate()) THEN 1
				 else 0
		END) y5 
		from (select YEAR(penghargaan_tanggal_berakhir) yp, penghargaan_jenis_penghargaan
				FROM default_prestasi_mahasiswa_penghargaan a
				join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
				join default_profiles c on b.nim_peserta = c.nim
				join kaprodi d on c.id_prodi = d.id_prodi
				where penghargaan_jenis_penghargaan in (1,2,3,4,5)
				and not a.penghargaan_status = 2
				and YEAR(penghargaan_tanggal_berakhir) >= YEAR(curdate()) - 5
				and fakultas = '{$fakultas}'
				GROUP BY penghargaan_event) a
		GROUP BY penghargaan_jenis_penghargaan
		ORDER BY penghargaan_jenis_penghargaan
		";
		$result = $this->db->query($query);
   		return $result->result_array();
	}

	public function getLinePrestasi($id)
	{
		$query = "select * from
		(
		SELECT DATE_FORMAT(CURDATE() - interval 12 month, '%b - %y') mon,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 1 THEN 1
				else 0
				END),0) j1,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 2 THEN 1
				else 0
				END),0) j2,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 3 THEN 1
				else 0
				END),0) j3,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 4 THEN 1
				else 0
				END),0) j4,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 5 THEN 1
				else 0
				END),0) j5
		from default_prestasi_mahasiswa_penghargaan a
		join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
		join default_profiles c on b.created_by = c.user_id
		join kaprodi d on d.id_prodi = c.id_prodi
		join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
		join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
		join status_penghargaan g on b.penghargaan_status = g.id_status
		WHERE penghargaan_level = {$id}
		and b.penghargaan_status = 1
		and penghargaan_jenis_penghargaan in (1,2,3,4,5)
		and DATE_FORMAT(penghargaan_tanggal_berakhir, '%m-%y') = DATE_FORMAT(CURDATE() - interval 12 month, '%m-%y')";

		for ($x = 11; $x >= 0; $x--) {
		$query .= " union all
		SELECT DATE_FORMAT(CURDATE() - interval {$x} month, '%b - %y') mon,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 1 THEN 1
				else 0
				END),0) j1,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 2 THEN 1
				else 0
				END),0) j2,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 3 THEN 1
				else 0
				END),0) j3,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 4 THEN 1
				else 0
				END),0) j4,
			ifnull(sum(CASE WHEN penghargaan_jenis_penghargaan = 5 THEN 1
				else 0
				END),0) j5
			from default_prestasi_mahasiswa_penghargaan a
			join default_prestasi_mahasiswa_penghargaan_peserta b on a.id = b.id_penghargaan
			join default_profiles c on b.created_by = c.user_id
			join kaprodi d on d.id_prodi = c.id_prodi
			join ekuivalensi e on a.penghargaan_jenis_penghargaan = e.id_ekui
			join lingkup_tingkat f on a.penghargaan_level = f.no_lingkup
			join status_penghargaan g on b.penghargaan_status = g.id_status
			WHERE penghargaan_level = {$id}
			and b.penghargaan_status = 1
			and penghargaan_jenis_penghargaan in (1,2,3,4,5)
			and DATE_FORMAT(penghargaan_tanggal_berakhir, '%m-%y') = DATE_FORMAT(CURDATE() - interval {$x} month, '%m-%y')";
		}
					
		$query.=") a";
			$result = $this->db->query($query);
   			return $result->result_array();
	}

	public function getListLinePrestasi($lingkup,$date,$ekuivalensi,$export=false)
	{
		$query = $this->db->from('default_prestasi_mahasiswa_penghargaan a')
				 ->join('default_prestasi_mahasiswa_penghargaan_peserta b', 'a.id = b.id_penghargaan')
				 ->join('default_profiles c', 'b.created_by = c.user_id')
				 ->join('kaprodi d', 'd.id_prodi = c.id_prodi')
				 ->join('ekuivalensi e', 'a.penghargaan_jenis_penghargaan = e.id_ekui')
				 ->join('lingkup_tingkat f', 'a.penghargaan_level = f.no_lingkup')
				 ->join('status_penghargaan g', 'b.penghargaan_status = g.id_status')
				 ->where('nama_lingkup',$lingkup)
				 ->where('b.penghargaan_status','1')
				 ->where("DATE_FORMAT(penghargaan_tanggal_berakhir, '%b - %y') = '{$date}'")
				 ->where_in('penghargaan_jenis_penghargaan', $ekuivalensi);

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
			$query = $this->db->select("a.id, a.created, penghargaan_penyelenggara, penghargaan_event, penghargaan_tanggal_berakhir, penghargaan_tempat, nama_lingkup")
				->get();
			return $query->result_array();
		}
        
	}

	public function getLineCMS()
	{
		$query = "select * from
		(
		select DATE_FORMAT(CURDATE() - interval 12 month, '%b - %y') mon,
			ifnull(sum(CASE WHEN id_kategori_cms = 0 THEN 1
				else 0
				END),0) b0,
			ifnull(sum(CASE WHEN id_kategori_cms = 1 THEN 1
				else 0
				END),0) b1,
			ifnull(sum(CASE WHEN id_kategori_cms = 2 THEN 1
				else 0
				END),0) b2,
			ifnull(sum(CASE WHEN id_kategori_cms = 3 THEN 1
				else 0
				END),0) b3,
			ifnull(sum(CASE WHEN id_kategori_cms = 4 THEN 1
				else 0
				END),0) b4,
			ifnull(sum(CASE WHEN id_kategori_cms = 5 THEN 1
				else 0
				END),0) b5,
			ifnull(sum(CASE WHEN id_kategori_cms = 6 THEN 1
				else 0
				END),0) b6
		from cms a
		join cms_kategori b on a.id_kategori_cms = b.id_kategori
		where DATE_FORMAT(tgl_publish, '%m-%y') = DATE_FORMAT(CURDATE() - interval 12 month, '%m-%y')";

		for ($x = 11; $x >= 0; $x--) {
		$query .= " union all
		select DATE_FORMAT(CURDATE() - interval {$x} month, '%b - %y') mon,
			ifnull(sum(CASE WHEN id_kategori_cms = 0 THEN 1
				else 0
				END),0) b0,
			ifnull(sum(CASE WHEN id_kategori_cms = 1 THEN 1
				else 0
				END),0) b1,
			ifnull(sum(CASE WHEN id_kategori_cms = 2 THEN 1
				else 0
				END),0) b2,
			ifnull(sum(CASE WHEN id_kategori_cms = 3 THEN 1
				else 0
				END),0) b3,
			ifnull(sum(CASE WHEN id_kategori_cms = 4 THEN 1
				else 0
				END),0) b4,
			ifnull(sum(CASE WHEN id_kategori_cms = 5 THEN 1
				else 0
				END),0) b5,
			ifnull(sum(CASE WHEN id_kategori_cms = 6 THEN 1
				else 0
				END),0) b6
 		from cms a
		join cms_kategori b on a.id_kategori_cms = b.id_kategori
		where DATE_FORMAT(tgl_publish, '%m-%y') = DATE_FORMAT(CURDATE() - interval {$x} month, '%m-%y')";
		}
					
		$query.=") a";
		$result = $this->db->query($query);
		return $result->result_array();
	}

	public function getListLineCMS($date,$category)
	{
		$query = $this->db->from('cms')
				 ->join('cms_kategori', 'cms.id_kategori_cms = cms_kategori.id_kategori')
				 ->where("DATE_FORMAT(tgl_publish, '%b - %y') = '{$date}'")
				 ->where_in('id_kategori_cms', $category)
				 ->get();
        return $query->result_array();
	}
}
