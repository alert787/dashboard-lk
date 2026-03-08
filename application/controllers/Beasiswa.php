<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beasiswa extends CI_Controller {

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
		$this->load->helper('url');
		$this->load->model('MUser');
		$this->load->model('MBeasiswa','beasiswa');	
		$this->load->model('MMaster','master');	
		$this->load->model('MBeasiswaPermohonan','bp');	
		$this->year = date("Y-m-d");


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
			$this->beasiswa_statistik();
		}
	}

	public function getDetail(){
		$id = $this->input->post("id");
		
		$data = array();
		$data['data'] = $this->beasiswa->getDataById($id);
		$this->load->view('body/sibeasiswa/detail',$data);

	}


	public function beasiswa_list(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "SiBeasiswa"
			];
			
			$data['donatur'] = $this->master->getDonatur();
			$data['jenisBeasiswa'] = $this->master->getJenisBeasiswa();
			$this->template->load('template_app', 'body/sibeasiswa/index', $data);
		}
	}

	public function beasiswaList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$condition = $this->uri->segment(4);
			$list = $this->beasiswa->getBeasiswa($tahun,false,$condition);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $beasiswa) {
				$row = array();
				$row['id_beasiswa'] = $beasiswa['id_beasiswa'];
				$row['nama_beasiswa'] = $beasiswa['nama_beasiswa'];
				$row['jenis_beasiswa'] = $beasiswa['jenis_beasiswa'];
				$row['nama_donatur'] = $beasiswa['nama_donatur'];
				$row['kuota'] = $beasiswa['kuota'];
				$row['tgl_input'] = $beasiswa['tgl_input'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->beasiswa->count_all($tahun,$condition),
				"iTotalDisplayRecords" => $this->beasiswa->count_filtered($tahun,$condition),
				"data" => $data,
			);

        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function beasiswa_statistik(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "SiBeasiswa"
			];

			$data['beasiswa'] = $this->beasiswa->getBeasiswaAll();
			$data['beasiswaJenisBeasiswa'] = $this->beasiswa->getJenisBeasiswa();
			$data['beasiswaDonatur'] = $this->beasiswa->getDonaturBeasiswa();
			$data['beasiswaJumlah1thn'] = $this->beasiswa->getJumlahBeasiswa1thn();
			$data['beasiswaJumlahPermohonan1thn'] = $this->beasiswa->getJumlahPermohonanBeasiswa1thn();
			$this->template->load('template_app', 'body/sibeasiswa/statistik', $data);
		}
	}

	public function data_list()
	{
		// $sibeasiswa = $this->MBeasiswa->getBeasiswa();
		
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{
			$this->beasiswa_list();
		}
	}


	public function permohonan(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$list = $this->beasiswa->getBeasiswaPermohonan1thn($this->year);
			$data = array();
			$no = $this->input->post('start');
        //looping data mahasiswa
			foreach ($list as $beasiswa) {
				$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row[] = $beasiswa['nama_beasiswa'];
				$row[] = $beasiswa['jumlah'];
				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => count($list),
				"iTotalDisplayRecords" => count($list),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function donatur(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$list = $this->beasiswa->getDonaturBeasiswa($this->year);
			$data = array();
			$no = $this->input->post('start');
        //looping data mahasiswa
			foreach ($list as $beasiswa) {
				$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row[] = $beasiswa['nama_donatur'];
				$row[] = $beasiswa['jumlah'];
				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => count($list),
				"iTotalDisplayRecords" => count($list),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}

	}

	public function beasiswa()
	{
		$tahun = $this->input->post("tahun");
		
		$data = array();

		$data['beasiswa'] = $this->beasiswa->getBeasiswaAktifTahun($tahun);
		$data['permohonan'] = $this->beasiswa->getPenerimaBeasiswaTahun($tahun);
		$data['beasiswaOpen'] = $this->beasiswa->getBeasiswaOpenTahun($tahun);
		$data['permohonanOpen'] = $this->beasiswa->getPermohonanDaftarTahun($tahun);


		$this->output->set_output(json_encode($data));
	}


	public function beasiswaPermohonanList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$id = $this->uri->segment(3);
			$list = $this->beasiswa->getPermohonanBeasiswa($id);
			$dat = array();
			$no = $this->input->post('start');
			foreach ($list as $bpk) {
				$row = array();
				$row['display_name'] = $bpk['display_name'];
				$row['nama_fakultas'] = $bpk['nama_fakultas'];
				$row['nama_prodi'] = $bpk['nama_prodi'];
				$dat[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->beasiswa->count_permohonan_all($id),
				"iTotalDisplayRecords" => $this->beasiswa->count_permohonan_filtered($id),
				"data" => $dat,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function getPermohonanDetail(){
		$id = $this->input->post("id");
		
		$data = array();
		$data['data'] = $this->bp->getDataById($id);

		$this->load->view('body/sibeasiswa/detail-permohonan',$data);

	}


	public function data_list_permohonan(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "SiBeasiswa"
			];
			$data['status'] = $this->master->getStatusBeasiswa();
			$data['periode'] = $this->master->getPeriodeBeasiswa();
			$this->template->load('template_app', 'body/sibeasiswa/index-permohonan', $data);
		}
	}

	public function PermohonanList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$list = $this->bp->getPermohonan($tahun);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $beasiswa) {
				$row = array();
				$row['display_name'] = $beasiswa['display_name'];
				$row['nama_prodi'] = $beasiswa['nama_prodi'];
				$row['nama_fakultas'] = $beasiswa['nama_fakultas'];
				$row['prioritas_ke'] = $beasiswa['prioritas_ke'];
				$row['status'] = $beasiswa['status'];
				$row['id_permohonan'] = $beasiswa['id_permohonan'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->bp->count_all($tahun),
				"iTotalDisplayRecords" => $this->bp->count_filtered($tahun),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function beasiswa1List(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$pemohon = $this->uri->segment(3);
			$list = $this->bp->getBeasiswa($pemohon);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $beasiswa) {
				$row = array();
				$row['nama_beasiswa'] = $beasiswa['nama_beasiswa'];
				$row['anggaran'] = $beasiswa['anggaran'];
				$row['tgl_input'] = $beasiswa['tgl_input'];
				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->bp->count_permohonan_all($pemohon),
				"iTotalDisplayRecords" => $this->bp->count_permohonan_filtered($pemohon),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function exportData(){
		$tahun = $this->uri->segment(3);
		$condition = $this->uri->segment(4);
		$dataname = urldecode($this->uri->segment(5));
		if($dataname == 'Beasiswa')
		{
			$beasiswa = $this->beasiswa->getBeasiswa($tahun,false,$condition);
			$listfield =  $this->beasiswa->getBeasiswa($tahun,true);
			$beasiswa = $this->beasiswa->getBeasiswa($tahun);
		}else
		{
			$beasiswa = $this->bp->getPermohonan($tahun);
		}
		$this->export($beasiswa,$dataname);
	}

	
	public function export($export,$list_field,$dataname){    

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
		$excel->getActiveSheet(0)->setTitle("Laporan ".$dataname);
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

