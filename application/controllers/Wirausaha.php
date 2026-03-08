<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wirausaha extends CI_Controller {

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
		$this->load->model('MWirausaha','wirausaha');
		$this->load->model('MMaster','master');
	}


	public function index()
	{
		
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{
			$this->wirausaha_statistik();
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
			$this->wirausaha_list();
		}
	}
	
	public function getDetail(){
		$id = $this->input->post("id");
		
		$data = array();
		$data['data'] = $this->wirausaha->getDataById($id);
		$this->load->view('body/siwira/detail',$data);

	}
	public function wirausaha_list(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "SiWira"
			];
			$data['kategoriKelompok'] = $this->master->getKategoriKelompok();
			$data['periode'] = $this->master->getPeriode();
			$data['kategoriProduk'] = $this->master->getkategoriProduk();
			$data['subKategoriproduk'] = $this->master->getSubKategoriProduk();
			$data['klasifikasi'] = $this->master->getKlasifikasi();
			$data['kondisiProduk'] = $this->master->getKondisiProduk();
			$data['fakultas'] = $this->master->getFakultas();

			$this->template->load('template_app', 'body/siwira/index', $data);
		}
	}

	public function wirausahaList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$list = $this->wirausaha->getWirausaha();
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $wirausaha) {
				$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row['id_wirausaha'] = $wirausaha['id_wirausaha'];
				$row['nama_usaha'] = $wirausaha['nama_usaha'];
				$row['nama_kategori_kelompok'] = $wirausaha['nama_kategori_kelompok'];
				$row['kategori_produk'] = $wirausaha['kategori_produk'];
				$row['sub_kategori_produk'] = $wirausaha['sub_kategori_produk'];
				$row['nama_periode'] = $wirausaha['nama_periode'];
				$row['kondisi_produk'] = $wirausaha['kondisi_produk'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" => $this->wirausaha->count_all(),
				"iTotalDisplayRecords" => $this->wirausaha->count_filtered(),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function wirausaha_statistik(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "SiWira"
			];
			$data['kategoriKelompok'] = $this->wirausaha->getKategoriKelompok();
			$data['periode'] = $this->wirausaha->getPeriode();
			$data['kategoriProduk'] = $this->wirausaha->getKategoriProduk();
			$data['kategoriSubProduk'] = $this->wirausaha->getKategoriSubProduk();
			$data['kategoriProdukSubProduk'] = $this->wirausaha->getKategoriProdukSubProduk();
			$data['kondisiProduk'] = $this->wirausaha->getKondisiProduk();
			$data['fakultas'] = $this->wirausaha->getFakultas();

			$this->template->load('template_app', 'body/siwira/statistik', $data);
		}
	}

	public function wirausaha()
	{
		$tahun = $this->input->post("tahun");
		
		$data = array();

		$data['wirausaha'] = $this->wirausaha->getWirausahaTahun($tahun);
		$data['kkstartup'] = $this->wirausaha->getKategoriKelompokStartUpTahun($tahun);
		$data['kkscaleup'] = $this->wirausaha->getKategoriKelompokScaleUpTahun($tahun);
		$data['periode1'] = $this->wirausaha->getPeriode1Tahun($tahun);
		$data['periode2'] = $this->wirausaha->getPeriode2Tahun($tahun);
		$data['kpt'] = $this->wirausaha->getKategoriProdukTeknologiTahun($tahun);
		$data['kpnt'] = $this->wirausaha->getKategoriProdukNonTeknologiTahun($tahun);
		$data['kp1'] = $this->wirausaha->getKondisiProduk1Tahun($tahun);
		$data['kp2'] = $this->wirausaha->getKondisiProduk2Tahun($tahun);
		$data['kp3'] = $this->wirausaha->getKondisiProduk3Tahun($tahun);
		$data['kp4'] = $this->wirausaha->getKondisiProduk4Tahun($tahun);
		

		$this->output->set_output(json_encode($data));
	}

	public function exportData(){
		$wirausaha = $this->wirausaha->getWirausaha();
		$this->export($wirausaha);
	}

	public function export($export){    
		 
		include APPPATH.'third_party/PHPExcel.php'; 
 
		$excel = new PHPExcel();    
		 
		$excel->getProperties()
			  ->setCreator('ITB')
			  ->setLastModifiedBy('ITB')
			  ->setTitle("Data Wirausaha")
			  ->setSubject("Wirausaha")
			  ->setDescription("Laporan Data Wirausaha")
			  ->setKeywords("Data Wirausaha");

			    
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
		$excel->getActiveSheet(0)->setTitle("Laporan Data Prestasi");
		$excel->setActiveSheetIndex(0);
		
		// file excel
		$date = new DateTime("now", new DateTimeZone('Asia/Jakarta') );
		$filename = "Data Wirausaha_".$date->format('Y-m-d_H.i.s').".xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');    header('Content-Disposition: attachment; filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$write->save('php://output');
	}
}
