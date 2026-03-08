<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SiRajin extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	function __construct(){
		parent::__construct();
		$this->load->model('MUser');
		$this->load->model('MOrmawa','ormawa');
		$this->load->model('MKegiatan','kegiatan');
		$this->load->model('MGraph','graph');
		$this->load->model('MKegiatanEvent','ke');
		$this->load->model('MMaster','master');


	}


	public function index()
	{
		// $sibeasiswa = $this->MBeasiswa->getBeasiswa();
		
		if($this->session->logged_in == FALSE){
			$data = [
			'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{
			$this->sirajin_stats();
		}
	}

	public function sirajin_list(){

		if($this->session->logged_in == FALSE){
			$data = [
			'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		} else {
		
			$kategori_ormawa = $this->master->getKategoriOrmawa();
			$jenis_ormawa = $this->master->getJenisOrmawa();
			$jenis_kegiatan = $this->master->getJeniskegiatan();

			$data['kategori_ormawa'] = $kategori_ormawa;	
			$data['jenis_ormawa'] = $jenis_ormawa;	
			$data['jenis_kegiatan'] = $jenis_kegiatan;	
			$this->template->load('template_app', 'body/sirajin/index',$data);
		}

	}

	//Ormawa
	public function ormawaList(){
		header('Content-Type: application/json');
		$list = $this->ormawa->getOrmawa();
		$data = array();
		$no = $this->input->post('start');
		foreach ($list as $ormawa) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
			$row['id'] = $ormawa['id'];
			$row['nama_organisasi'] = $ormawa['nama_organisasi'];
			$row['tahun_berdiri'] = $ormawa['tahun_berdiri'];
			$row['jumlah_anggota'] = $ormawa['jumlah_anggota'];
			$row['kategori'] = $ormawa['kategori'];
			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"iTotalRecords" => $this->ormawa->count_all(),
			"iTotalDisplayRecords" => $this->ormawa->count_filtered(),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}



	// //Data KEgiatan
	// public function kegiatanList(){
	// 	header('Content-Type: application/json');
	// 	$list = $this->kegiatan->getKegiatan();
	// 	$dataKegiatan = array();
	// 	$no = $this->input->post('start');
	// 	foreach ($list as $kegiatan) {
	// 		$row = array();
    //         //row pertama akan kita gunakan untuk btn edit dan delete
	// 		$row['id_kegiatan'] = $kegiatan['id_kegiatan'];
	// 		$row['nama_kegiatan'] = $kegiatan['nama_kegiatan'];
	// 		$row['venue_name'] = $kegiatan['venue_name'];
	// 		$row['nama_organisasi'] = $kegiatan['nama_organisasi'];
	// 		$row['tgl_input'] = $kegiatan['tgl_input'];
	// 		$row['nama'] = $kegiatan['nama'];
	// 		$dataKegiatan[] = $row;
	// 	}

	// 	$output = array(
	// 		"draw" => $this->input->post('draw'),
	// 		"iTotalRecords" => $this->kegiatan->count_all(),
	// 		"iTotalDisplayRecords" => $this->kegiatan->count_filtered(),
	// 		"data" => $dataKegiatan,
	// 		);
    //     //output to json format
	// 	$this->output->set_output(json_encode($output));

	// }

	// //Data KEgiatan
	// public function kegiataneventList(){
	// 	header('Content-Type: application/json');
	// 	$list = $this->ke->getKegiatanEvent();
		
	// 	$dataKE = array();
	// 	$no = $this->input->post('start');
	// 	foreach ($list as $event) {
	// 		$row = array();
    //         //row pertama akan kita gunakan untuk btn edit dan delete
	// 		$row['id_kegiatan_mahasiswa_event'] = $event['id_kegiatan_mahasiswa_event'];
	// 		$row['nama_event'] = $event['nama_event'];
	// 		$row['tempat_kegiatan_event'] = $event['tempat_kegiatan_event'];
	// 		$row['nama_kegiatan'] = $event['nama_kegiatan'];
	// 		$row['waktu_kegiatan_event'] = $event['waktu_kegiatan_event'];
	// 		$dataKE[] = $row;
	// 	}
	// 	$output = array(
	// 		"draw" => $this->input->post('draw'),
	// 		"iTotalRecords" => $this->kegiatan->count_all(),
	// 		"iTotalDisplayRecords" => $this->kegiatan->count_filtered(),
	// 		"data" => $dataKE,
	// 		);
    //     //output to json format
	// 	$this->output->set_output(json_encode($output));

	// }

	public function getDetailEvent(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['data'] = $this->ke->getDataById($id);
		$this->load->view('body/sirajin/detail/detail-kegiatan-event',$data);
  
  	}

	  public function getKegiatanByTgl(){
		$tgl = $this->input->post("tgl");
		
		
		$data['databytgl'] = $this->kegiatan->getKegiatanByTgl($tgl);
		$this->load->view('body/sirajin/card',$data);
	}

	public function get_Full_data(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->kegiatan->getKegiatanById($id);
		$this->load->view('body/sirajin/detail/detail-kegiatan',$data);
  
  	}

	public function get_org_data(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->ormawa->getDataByOrgId($id);
		$this->load->view('body/sirajin/detail/detail-org',$data);
  
  	}

	public function get_org_kegiatan(){
		
		$this->load->view('body/sirajin/detail/detail-org-kegiatan');
  
  	}

	  public function orgKegiatanList(){
		$id = $this->input->post("org");

		header('Content-Type: application/json');
		$list = $this->ormawa->getDataByOrgKegiatan($id);
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $ormawa) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['waktu_kegiatan_event'] = $ormawa['waktu_kegiatan_event'];
			$row['nama_kegiatan'] = $ormawa['nama_kegiatan'];
			$row['nama_event'] = $ormawa['nama_event'];

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function countKegiatanByTgl(){
		$list = $this->master->getListKegiatan();
		
		foreach ($list as $izin) {
			$row = array();
			$row['badge'] = false;
			$row['title'] = "{$izin['nama_kegiatan']} Kegiatan";
			$row['date'] = date("Y-m-d", strtotime($izin['date']));
			if ($izin['nama_kegiatan'] < 25)
			{
				$row['classname'] = "grade-3";

			} else if ($izin['nama_kegiatan'] >= 25 or $izin['nama_kegiatan'] <= 50)
			{
				$row['classname'] = "grade-2";

			} else
			{
				$row['classname'] = "grade-1";
			}
			

			$data[] = $row;
		}
		$encode_data = json_encode($data);
		echo $encode_data;
	}

	public function sirajin_stats()
	{
		if($this->session->logged_in == FALSE){
			$data = [
			'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}
		$data = [
		'title' => "Statistik Organisasi Kemahasiswaan"
		];
		$graph = $this->graph->getLineKegiatan();
		$pie = $this->graph->getPieKegiatan();
		// $bar = $this->graph->getBarKegiatan();
		
		$data['graph'] = $graph;
		$data['pie'] = $pie;
		// $data['bar'] = $bar;

		$this->template->load('template_app', 'body/sirajin/stats', $data);
	}

	public function get_sirajin_stats(){
		$id = $this->input->post("tahun");
		$data = array();

		$temp = 1;
		for ($i=4;$i<=12;$i++)
		{
			$data["opr{$i}"] = $this->ormawa->count_status_bantuan(1,$temp, $id);
			$temp++;
		}
		$data['opr1'] = $this->ormawa->count_all_nom_bantuan(1,$id);
		$data['opr13'] = $this->ormawa->count_all_bantuan(1,$id);
		$data['opr2'] = $this->ormawa->count_pengajuan_nom_bantuan(1,$id);
		$data['opr3'] = $this->ormawa->count_disetujui_nom_bantuan(1,$id);

		$temp = 1;
		for ($i=4;$i<=12;$i++)
		{
			$data["pengmas{$i}"] = $this->ormawa->count_status_bantuan(2,$temp, $id);
			$temp++;
		}
		$data['pengmas1'] = $this->ormawa->count_all_nom_bantuan(2,$id);
		$data['pengmas13'] = $this->ormawa->count_all_bantuan(2,$id);
		$data['pengmas2'] = $this->ormawa->count_pengajuan_nom_bantuan(2,$id);
		$data['pengmas3'] = $this->ormawa->count_disetujui_nom_bantuan(2,$id);

		$this->output->set_output(json_encode($data));
  
  	}

	  public function get_list_stat(){
		
		$data = array();
		$data['id'] = $this->input->post("id");
		$data['tipe'] = $this->input->post("tipe");
		$data['tahun'] = $this->input->post("tahun");
		$data['status'] = $this->input->post("status");

		$this->load->view('body/sirajin/list-data-stat',$data);
  
  	}

	public function statList(){
		$id = $this->input->post("id");
		$tipe = $this->input->post("tipe");
		$tahun = $this->input->post("tahun");
		$status = $this->input->post("status");

		header('Content-Type: application/json');
		$list = $this->ormawa->get_list_stats($id,$tipe,$tahun,$status);
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $prestasi) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['id'] = $prestasi['id_detail_bansos'];
			$row['judul'] = $prestasi['judul'];
			$row['nama_kegiatan'] = $prestasi['nama_kegiatan'];
			if($id == 1)
			{
				$row['nominal'] = $prestasi['nominal_pengajuan'];
			}else
			{
				$row['nominal'] = $prestasi['nominal_disetujui'];
			}

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function get_full_detail_stat(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->ormawa->get_stat_by_id($id);
		$this->load->view('body/sirajin/detail/detail-stat',$data);
  
  	}

	public function get_list_graph(){
		
		$data = array();
		$data['date'] = $this->input->post("date");

		$this->load->view('body/sirajin/list-data-graph',$data);
  
  	}

	  public function graphList(){
		$date = $this->input->post("date");
		$ukm = $this->input->post("ukm");

		header('Content-Type: application/json');
		if($date == '1970-01-01' && $ukm !== null)
		{
			$list = $this->graph->getListPieKegiatan($ukm);
		}else
		{
			$list = $this->graph->getListLineKegiatan($date);
		}
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $ormawa) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['id'] = $ormawa['id'];
			$row['nama_kegiatan'] = $ormawa['nama_kegiatan'];
			$row['nama_event'] = $ormawa['nama_event'];
			$row['waktu_kegiatan_event'] = $ormawa['waktu_kegiatan_event'];
			$row['singkatan'] = $ormawa['singkatan'];

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function sirajin_kalender()
	{
		if($this->session->logged_in == FALSE){
			$data = [
			'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		} else {
		
			$data = [
			'title' => "Kalender Kegiatan Organisasi Kemahasiswaan"
			];
			
			$this->template->load('template_app', 'body/sirajin/kalender', $data);
		}
	}

	public function exportData(){
		$ormawa = $this->ormawa->getOrmawa(true);
		$dataname = 'Ormawa';

		$this->export($ormawa,$dataname);
	}

	public function exportDatabyFilter(){
		$id = $this->input->post("id");
		$tipe = $this->input->post("tipe");
		$tahun = $this->input->post("tahun");
		$status = $this->input->post("status");

		$ormawa = $this->ormawa->get_list_stats($id,$tipe,$tahun,$status,true);
		$dataname = 'Bansos Ormawa';

		$this->export($ormawa,$dataname);
	}

	public function exportDataGraph(){
		$date = $this->input->post("date");
		$ukm = $this->input->post("ukm");
		$dataname = 'Kegiatan Ormawa';

		if($date == '1970-01-01' && $ukm !== null)
		{
			$ormawa = $this->graph->getListPieKegiatan($ukm,true);
		}else
		{
			$ormawa = $this->graph->getListLineKegiatan($date,true);
		}

		$this->export($ormawa,$dataname);
	}

	public function export($export,$dataname){    
		 
		include APPPATH.'third_party/PHPExcel.php'; 
 
		$excel = new PHPExcel();    
		 
		$excel->getProperties()
			  ->setCreator('ITB')
			  ->setLastModifiedBy('ITB')
			  ->setTitle("Data ".$dataname)
			  ->setSubject($dataname)
			  ->setDescription("Laporan Data ".$dataname)
			  ->setKeywords("Data ".$dataname);

			    
		$style_col = array(
			'font' => array('bold' => true), 
			
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER
			),
			'borders' => array(
				'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
			)
		);

		$style_row = array(
			'alignment' => array(
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER 
			),
			'borders' => array(
				'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), 
				'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
			)
		);

		// Header
		$excel->setActiveSheetIndex(0)->setCellValue('A1', "NO"); 
		$excel->getActiveSheet()->getStyle('A1')->applyFromArray($style_col);
		$column = 'B';
		foreach(array_slice($export, 0, 1) as $data){
			foreach($data as $key=>$val){
				$excel->setActiveSheetIndex(0)->setCellValue($column.'1', $key); 
				$excel->getActiveSheet()->getStyle($column.'1')->applyFromArray($style_col);
				$excel->getActiveSheet()->getColumnDimension($column)->setWidth(15); 
				$column++;
			}
		}

		// $excel->setActiveSheetIndex(0)->setCellValue('B1', "TANGGAL");
		
		// // Apply style header    
		// $excel->getActiveSheet()->getStyle('C1')->applyFromArray($style_col);

		//Data
		$no = 1; 
		$numrow = 2; 
		$column = 'B';
		$currency = array('nominal_pengajuan', 'nominal_taksiran', 'nominal_disetujui');
		foreach($export as $data){ 
			$excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, $no);
			foreach($data as $key=>$val){

				if (in_array($key,$currency))
				{
					$excel->getActiveSheet()->getStyle($column.$numrow)->getNumberFormat()->setFormatCode("Rp\. #,##0");
				}
				$excel->setActiveSheetIndex(0)->setCellValue($column.$numrow, $val);
				$column++;
			}
			// Apply style row      
			// $excel->getActiveSheet()->getStyle('A'.$numrow)->applyFromArray($style_row);  
			$no++;
			$numrow++; 
			$column = 'B';

		}

		// Set width column
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5); 
		
		// Set height auto
		$excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);

		// Set LANDSCAPE
		$excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);

		// Set Title
		$excel->getActiveSheet(0)->setTitle("Laporan .$dataname");
		$excel->setActiveSheetIndex(0);
		
		// file excel
		$date = new DateTime("now", new DateTimeZone('Asia/Jakarta') );
		$filename = "Data {$dataname}_".$date->format('Y-m-d_H.i.s').".xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');    header('Content-Disposition: attachment; filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$write->save('php://output');
	}
}
