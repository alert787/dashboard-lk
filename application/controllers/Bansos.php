<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bansos extends CI_Controller {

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
		$this->load->model('MBansos','bansos');
		$this->load->model('MMaster','master');

		// $this->load->model('MDonatur','donatur');	
		// $this->load->model('MJenisBeasiswa','jenisbeasiswa');	

	}


	public function index()
	{
		
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{
			$this->bansos_statistik();
		}
	}
	
	public function data_list()
	{
		
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{
			$this->bansos_list();
		}
	}
	
	public function getDetail(){
		$id = $this->input->post("id");
		
		$data = array();
		$data['data'] = $this->bansos->getDataById($id);
		$data['dataMhs'] = $this->bansos->getDataByIdMhs($id);
		$this->load->view('body/bansos/detail',$data);

	}
	public function bansos_list(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];

			$data = [
				'title' => "SiPandai"
			];
			$data['bansosSumber'] = $this->master->getBansosSumber();
			$data['bansosStatus'] = $this->master->getBansosStatus();

			$this->template->load('template_app', 'body/bansos/index', $data);
		}
	}

	public function bansosList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$list = $this->bansos->getBansos();
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $bansos) {
				$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row['id_bansos'] = $bansos['id_bansos'];
				$row['judul'] = $bansos['judul'];
				$row['jumlah_dana'] = $bansos['jumlah_dana'];
				$row['nama'] = $bansos['nama'];
				$row['created_date'] = $bansos['created_date'];
				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->bansos->count_all(),
				"iTotalDisplayRecords" => $this->bansos->count_filtered(),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function bansos_statistik(){
		$data = [];
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [
				'title' => "SiPandai"
			];
			$data['sumber'] = $this->bansos->getSumber();
			$data['status'] = $this->bansos->getStatus();
			$data['fakultas'] = $this->bansos->getFakultas();
			$data['bansos1thn'] = $this->bansos->getBansos1thn();
			$data['jumlahBansos1thn'] = $this->bansos->getJumlahBansos1thn();
			$data['jumlahBansosAll'] = $this->bansos->getJumlahBansosAll();

			$this->template->load('template_app', 'body/bansos/statistik', $data);
		}
	}

	public function bansos_statistik_angka(){
		$id = $this->input->post("tahun");
		$data['skpjk1'] = $this->bansos->count_all_nom_skpjk($id);
		$data['skpjk2'] = $this->bansos->count_status_nom_skpjk('1', $id);
		$data['skpjk3'] = $this->bansos->count_status_nom_skpjk('2', $id);
		$data['skpjk4'] = $this->bansos->count_status_nom_skpjk('3', $id);
		$data['skpjk5'] = $this->bansos->count_all_skpjk($id);
		$data['skpjk6'] = $this->bansos->count_status_skpjk('1', $id);
		$data['skpjk7'] = $this->bansos->count_status_skpjk('2', $id);
		$data['skpjk8'] = $this->bansos->count_status_skpjk('3', $id);
		
		$data['ukm1'] = $this->bansos->count_all_nom_ukm($id);
		$data['ukm13'] = $this->bansos->count_all_ukm($id);
		$data['ukm2'] = $this->bansos->count_pengajuan_nom_ukm($id);
		$data['ukm3'] = $this->bansos->count_disetujui_nom_ukm($id);

		$temp = 1;
		for ($i=4;$i<=12;$i++)
		{
			$data["ukm{$i}"] = $this->bansos->count_status_ukm($temp, $id);
			$temp++;
		}

		$data['komp1'] = $this->bansos->count_all_nom_kompetisi($id);
		$data['komp2'] = $this->bansos->count_status_nom_kompetisi('1', $id);
		$data['komp3'] = $this->bansos->count_status_nom_kompetisi('2', $id);
		$data['komp4'] = $this->bansos->count_status_nom_kompetisi('3', $id);
		$data['komp5'] = $this->bansos->count_status_nom_kompetisi('4', $id);
		$data['komp6'] = $this->bansos->count_all_kompetisi($id);
		$data['komp7'] = $this->bansos->count_status_kompetisi('1', $id);
		$data['komp8'] = $this->bansos->count_status_kompetisi('2', $id);
		$data['komp9'] = $this->bansos->count_status_kompetisi('3', $id);
		$data['komp10'] = $this->bansos->count_status_kompetisi('4', $id);

		$this->output->set_output(json_encode($data));
	}

	public function get_list_stat(){
		
		$data = array();
		$data['id'] = $this->input->post("id");
		$data['tipe_bansos'] = $this->input->post("tipe_bansos");
		$data['tahun'] = $this->input->post("tahun");
		$data['status'] = $this->input->post("status");

		$this->load->view('body/bansos/list-data-stat',$data);
  
  	}

	  public function statList(){
		$id = $this->input->post("id");
		$tipe_bansos = $this->input->post("tipe_bansos");
		$tahun = $this->input->post("tahun");
		$status = $this->input->post("status");

		header('Content-Type: application/json');
		$data = array();
		$no = $this->input->post('start');

		if($tipe_bansos == 'skpjk')
		{
			$list = $this->bansos->get_list_stats_skpjk($id,$tahun);
			
			//looping data mahasiswa
			foreach ($list as $bansos) {
				$row = array();
				//row pertama akan kita gunakan untuk btn edit dan delete

				$row['id'] = $bansos['id_bansos'];
				$row['judul'] = $bansos['judul'];
				$row['jumlah_dana'] = $bansos['jumlah_dana'];
				$row['status'] = $bansos['nama'];

				$data[] = $row;
			}
			
		}elseif($tipe_bansos == 'ukm')
		{
			$list = $this->bansos->get_list_stats_ukm($id,$tahun,$status);
			
			//looping data mahasiswa
			foreach ($list as $bansos) {
				$row = array();
				//row pertama akan kita gunakan untuk btn edit dan delete

				$row['id'] = $bansos['id_detail_bansos'];
				$row['judul'] = $bansos['judul'];
				if($id == 1)
				{
					$row['jumlah_dana'] = $bansos['nominal_pengajuan'];
				}else
				{
					$row['jumlah_dana'] = $bansos['nominal_disetujui'];
				}
				$row['status'] = $bansos['status'];

				$data[] = $row;
			}
		}elseif($tipe_bansos == 'komp')
		{
			$list = $this->bansos->get_list_stats_komp($id,$tahun);
			
			//looping data mahasiswa
			foreach ($list as $bansos) {
				$row = array();
				//row pertama akan kita gunakan untuk btn edit dan delete

				$row['id'] = $bansos['id_bansos'];
				$row['judul'] = $bansos['nama_kompetisi'];
				$row['jumlah_dana'] = $bansos['dana_diajukan'];
				$row['status'] = $bansos['status'];

				$data[] = $row;
			}
		}

		$output = array(
			"draw" => $this->input->post('draw'),
			"data" => $data,
		);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function get_detail_stat_skpjk(){
		$id = $this->input->post("id");
		
		$data = array();

		$data['fullData'] = $this->bansos->get_skpjk_by_id($id);
		$this->load->view('body/bansos/detail-stat-skpjk',$data);
  
  	}

	public function get_detail_stat_komp(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->bansos->get_komp_by_id($id);
		$this->load->view('body/bansos/detail-stat-komp',$data);
  
  	}

	public function exportData(){

		$dataname = 'Bansos SKPJK';
		$bansos = $this->bansos->getBansos();

		$this->export($bansos,$dataname);
	}

	public function exportDatabyFilter(){
		$id = $this->input->post("id");
		$tipe_bansos = $this->input->post("tipe_bansos");
		$tahun = $this->input->post("tahun");
		$status = $this->input->post("status");

		if($tipe_bansos == 'skpjk')
		{
			$bansos = $this->bansos->get_list_stats_skpjk($id,$tahun);
			$dataname = 'Bansos SKPJK';
		}
		elseif($tipe_bansos == 'ukm')
		{
			$bansos = $this->bansos->get_list_stats_ukm($id,$tahun,$status,true);
			$dataname = 'Bansos UKM';
		}
		elseif($tipe_bansos == 'komp')
		{
			$bansos = $this->bansos->get_list_stats_komp($id,$tahun,true);
			$dataname = 'Bansos Kompetisi';
		}
		$this->export($bansos,$dataname);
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
		$currency = array('dana_diajukan', 'dana_disetujui', 'nominal_pengajuan', 'nominal_taksiran', 'nominal_disetujui','jumlah_dana');
		foreach($export as $data){ 
			$excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, $no);
			foreach($data as $key => $val){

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
