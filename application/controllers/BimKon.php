<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BimKon extends CI_Controller {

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
		$this->load->model('MBKPisikolog','bkp');
		$this->load->model('MBK','bk');
		$this->load->model('MBKJadwalKonseling','bkjk');
		$this->load->model('MMaster','master');
		// $this->load->model('MDonatur','donatur');	
		// $this->load->model('MJenisBeasiswa','jenisbeasiswa');	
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
			$this->bk_list();
		}
	}

	public function bk_list(){
		$pisiAll = count($this->bkp->getPisikolog());
		$pisiPenugasan = $this->bkp->getGroupByPenugasan();
		if(count($pisiPenugasan)=='2'){
			$stylePP = "col-lg-6";
		}elseif(count($pisiPenugasan)=='3'){
			$stylePP = "col-lg-4";
		}elseif(count($pisiPenugasan)=='4'){
			$stylePP = "col-lg-3";
		}else{
			$stylePP = "col-lg-12";
		}
		$pisiFavorit = $this->bkp->getKonselorTerfavorit();
		$bkLevelKasus = $this->bk->getLevelKasus();
		$bkGrafik = $this->bk->getGrafik();
		$bkGrafikDetail = $this->bk->getGrafikLevel();

		$data = [
			'title' => "Bimbingan Konseling",
			'pisiAll' => $pisiAll,
			'pisiPenugasan' => $pisiPenugasan,
			'stylePP' => $stylePP,
			'pisiFavorit' => $pisiFavorit,
			'bkLevelKasus' => $bkLevelKasus,
			'bkGrafik' => $bkGrafik,
			'bkGrafikDetail' => $bkGrafikDetail

		];
		$this->template->load('template_app', 'body/bk/index',$data);

	}

	public function bk(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "Bimbingan Konseling"
			];

			$this->template->load('template_app', 'body/bk/bk',$data);

		}
	}

	public function jk(){

		$this->load->view('body/bk/jk');

	}

	public function pisikolog(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [
				'title' => "Bimbingan Konseling"
			];

			$this->template->load('template_app', 'body/bk/pisikolog',$data);
		}
	}
	//Pisikolog
	public function pisikologList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$list = $this->bkp->getPisikolog();

			$data = array();
			$row = array();

			$no = $this->input->post('start');
			foreach ($list as $pisikolog) {
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row=$pisikolog;
				$data[] = $row;
			}

			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->bkp->count_all(),
				"iTotalDisplayRecords" => $this->bkp->count_filtered(),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}



	//Bimbingan Konseling
	public function bimbingankonselingList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$list = $this->bk->getBK($tahun);
			$dataBK = array();
			$no = $this->input->post('start');
			foreach ($list as $bk) {
				$row = array();
				$row['id_hasil_konseling'] = $bk['id_hasil_konseling'];
				$row['nama_fakultas'] = $bk['nama_fakultas'];
				$row['nama_prodi'] = $bk['nama_prodi'];
				$row['kesimpulan'] = $bk['kesimpulan'];
				$row['level_kasus'] = $bk['level_kasus'];
				$dataBK[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->bk->count_all($tahun),
				"iTotalDisplayRecords" => $this->bk->count_filtered($tahun),
				"data" => $dataBK,

			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function jadwalkonselingList(){
		header('Content-Type: application/json');
		$list = $this->bkjk->getJK();
		$dataJK = array();
		$no = $this->input->post('start');
		foreach ($list as $jk) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
			$row['id_konseling'] = $jk['id_konseling'];
			$row['venue'] = $jk['venue'];
			$row['status'] = $jk['status'];
			$row['tanggal_diajukan'] = $jk['tanggal_diajukan'];
			$row['display_name'] = $jk['display_name'];
			$dataJK[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"iTotalRecords" => $this->bkjk->count_all(),
			"iTotalDisplayRecords" => $this->bkjk->count_filtered(),
			"data" => $dataJK,
		);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function get_Full_dataBK(){
		$id = $this->input->post("id");

		$data = array();

		$data['fullData'] = $this->bk->getDataById($id);
		$this->load->view('body/bk/detailBK',$data);

	}

	public function statistik()
	{
		$tahun = $this->input->post("tahun");
		
		$data = array();

		$data['bimbingan_selesai'] = $this->bk->getKonselingStatusSelesai($tahun);
		$data['jadwal_bimbingan'] = $this->bk->getJadwalKonseling($tahun);

		$this->output->set_output(json_encode($data));
	}

	public function bk_kalender()
	{
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		} else {

			$data = [
				'title' => "Kalender Jadwal Bimbingan Konseling"
			];
			
			$this->template->load('template_app', 'body/bk/jadwal-kalender', $data);
		}
	}

	public function getKegiatanByTgl(){
		$tgl = $this->input->post("tgl");

		$data['databytgl'] = $this->bkjk->getKegiatanByTgl($tgl);
		$data['master'] = $this->master->getKategoriMasalahBK();
		$this->load->view('body/bk/card',$data);
	}

	public function countKegiatanByTgl(){
		$list = $this->bkjk->getListPengajuan();
		foreach ($list as $izin) {
			$row = array();
			$row['badge'] = false;
			$row['tanggal_diajukan'] = "{$izin['date']} pengajuan";
			$row['date'] = date("Y-m-d", strtotime($izin['tanggal_diajukan']));
			if ($izin['date'] < 5)
			{
				$row['classname'] = "grade-3";

			} else if ($izin['date'] >= 10 or $izin['date'] <= 20)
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


		public function getDetailPisikolog(){
		$id = $this->input->post("id");

		$data = array();

		$data['fullData'] = $this->bkp->getDataById($id);
		$data['pengalaman'] = $this->bkp->getDataByTabel($id,"bk_pengalaman");
		$data['pendidikan'] = $this->bkp->getDataByTabel($id,"bk_pendidikan");
		$this->load->view('body/bk/detail-pisikolog',$data);

	}

	public function exportData(){
		$tahun = $this->uri->segment(3);
		$dataname = urldecode($this->uri->segment(4));
		if($dataname == 'Bimbingan Konseling')
		{
			$bk = $this->bk->getBK($tahun,true);
		}else
		{
			$bk = $this->bkp->getPisikolog();
			$dataname = urldecode($this->uri->segment(3));

		}
		$this->export($bk,$dataname);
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

		$no = 1; 
		$numrow = 2; 
		$column = 'B';
		foreach($export as $data){ 
			$excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, $no);
			foreach($data as $val){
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
