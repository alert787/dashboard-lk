<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SiPrestasi extends CI_Controller {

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
		$this->load->model('MPrestasi','prestasi');
		$this->load->model('MMaster','master');
		$this->load->model('MGraph','graph');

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
			$this->siprestasi_stats();
		}
	}

	public function siprestasi_list(){

		
		if($this->session->logged_in == FALSE){
			$data = [
			'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else {

			$data = [];
			$data = [
			'title' => "Prestasi"
			];

			$lingkup = $this->master->getLingkupPrestasi();

			$data['lingkup'] = $lingkup;	

			$this->template->load('template_app', 'body/siprestasi/index', $data);
		}
	}

	public function prestasiList(){
		header('Content-Type: application/json');
		$list = $this->prestasi->getPrestasi();
		$data = array();
		$no = $this->input->post('start');
 		foreach ($list as $prestasi) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
			$row['id'] = $prestasi['id'];
			$row['penghargaan_event'] = $prestasi['penghargaan_event'];
			$row['penghargaan_penyelenggara'] = $prestasi['penghargaan_penyelenggara'];
			$row['penghargaan_tempat'] = $prestasi['penghargaan_tempat'];
			$row['nama_lingkup'] = $prestasi['nama_lingkup'];
			$row['created'] = $prestasi['created'];

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"iTotalRecords" => $this->prestasi->count_all(),
			"iTotalDisplayRecords" => $this->prestasi->count_filtered(),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function get_Full_data(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->prestasi->getDataById($id);
		$list = $this->prestasi->getLampiranById($id);

		foreach ($list as $prestasi) {
			$row = array();
			
			$row['foto'] = $prestasi['foto'];
			$row['lampiran'] = $prestasi['lampiran'];
			$row['original_name'] = $prestasi['original_name'];
			$row['foto_kegiatan'] = $prestasi['foto_kegiatan'];
			
			$output[] = $row;
		}
		$data['lampiran'] = $output;
		$this->load->view('body/siprestasi/detail',$data);
  
  	}

	public function getLampiran(){
		$id = $this->input->post("id");
		
		$data = array();

		$data['lampiran'] = $this->prestasi->getLampiranById($id);
		isset($data['lampiran']) ? $data['lampiran'] : null;
		$this->load->view('body/siprestasi/detail-lampiran',$data);
	}

	public function siprestasi_stats()
	{
		
	$data = [
	'title' => "Statistik Prestasi Mahasiswa"
	];
	// for ($x = 0; $x <= 4; $x++) {
	// 	$data["bar{$x}"] = $this->graph->getBarPrestasiInt($x);
	//   } 
	$data['allPrestasi'] = $this->prestasi->count_all();
	$data['PrestasiBelumDisetujui'] = $this->prestasi->count_belum_disetujui();
	$data['Prestasiisetujui'] = $this->prestasi->count_disetujui();
	$data['PrestasiDitolak'] = $this->prestasi->count_ditolak();
	$data['lingkup'] = $this->master->getLingkupPrestasi();
	$data['fakultas'] = $this->master->getTingkatPrestasi();
	$data['alljenis'] = $this->prestasi->count_jenis_penghargaan();

	//graph
	$data['line1'] = $this->graph->getLinePrestasi(1);
	$data['line2'] = $this->graph->getLinePrestasi(2);
	$data['line3'] = $this->graph->getLinePrestasi(3);
	$data['line4'] = $this->graph->getLinePrestasi(4);


	$this->template->load('template_app', 'body/siprestasi/stats', $data);
	}

	public function get_siprestasi_stats(){
		$id = $this->input->post("lingkup");
		
		$data = array();
		
		$data['fullData'] = $this->prestasi->count_by_level($id);
		
		$this->output->set_output(json_encode($data));
  
  	}

	public function get_list_stat(){
		$data = array();
		$data['id'] = $this->input->post("id");
		$data['lingkup'] = $this->input->post("lingkup");
		$data['tipe'] = $this->input->post("tipe");
		$data['eq'] = $this->input->post("eq");
		$data['date'] = $this->input->post("date");
		
		if($data['id'] == null)
		{
			$data['id'] = 'null';
		}
		if($data['tipe'] == null)
		{
			$data['tipe'] = 'null';
		}
		if($data['lingkup'] == null)
		{
			$data['lingkup'] = 'null';
		}

		$this->load->view('body/siprestasi/list-data-stat',$data);
  
  	}

	public function statList(){
		$id = $this->input->post("id");
		$lingkup = $this->input->post("lingkup");
		$tipe = $this->input->post("tipe");
		$eq = $this->input->post("eq");
		$date = $this->input->post("date");

		header('Content-Type: application/json');

		if($eq == null)
		{
			$list = $this->prestasi->get_list_stats($id, $lingkup, $tipe);
		}else
		{	
			$eq = explode(',', $this->input->post("eq"));
			$list = $this->graph->getListLinePrestasi($lingkup,$date,$eq);
		}
		
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $prestasi) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['penghargaan_penyelenggara'] = $prestasi['penghargaan_penyelenggara'];
			$row['penghargaan_event'] = $prestasi['penghargaan_event'];
			$row['penghargaan_tempat'] = $prestasi['penghargaan_tempat'];
			$row['penghargaan_tanggal_berakhir'] = $prestasi['penghargaan_tanggal_berakhir'];
			$row['created'] = $prestasi['created'];
			$row['id'] = $prestasi['id'];

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}
	public function exportData(){
		$prestasi = $this->prestasi->getPrestasi(true);
		$this->export($prestasi);
	}

	public function exportDatabyFilter(){
		$id = $this->input->post("id");
		$lingkup = $this->input->post("lingkup");
		$tipe = $this->input->post("tipe");
		$eq = $this->input->post("eq");
		$date = $this->input->post("date");

		if($eq == null)
		{
			$prestasi = $this->prestasi->get_list_stats($id, $lingkup, $tipe,true);
		}else
		{	
			$eq = explode(',', $this->input->post("eq"));
			$prestasi = $this->graph->getListLinePrestasi($lingkup,$date,$eq,true);
		}

		$this->export($prestasi);
	}

	public function export($export){    
		 
		include APPPATH.'third_party/PHPExcel.php'; 
 
		$excel = new PHPExcel();    
		 
		$excel->getProperties()
			  ->setCreator('ITB')
			  ->setLastModifiedBy('ITB')
			  ->setTitle("Data Prestasi")
			  ->setSubject("Prestasi")
			  ->setDescription("Laporan Data Prestasi")
			  ->setKeywords("Data Prestasi");

			    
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
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			),
			'borders' => array(
				'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), 
				'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
			)
		);

		$hyperlink = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			),
			'borders' => array(
				'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), 
				'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),
				'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN)
			),
			'font' => array(
				'underline' => PHPExcel_Style_Font::UNDERLINE_SINGLE,
			)
   		);

		// Header
		$excel->setActiveSheetIndex(0)->setCellValue('A1', "NO");
		$excel->setActiveSheetIndex(0)->setCellValue('B1', "ID Penghargaan");
		$excel->setActiveSheetIndex(0)->setCellValue('C1', "Jenis Penghargaan Ganesha");
		$excel->setActiveSheetIndex(0)->setCellValue('D1', "Nama");
		$excel->setActiveSheetIndex(0)->setCellValue('E1', "Nim");
		$excel->setActiveSheetIndex(0)->setCellValue('F1', "Program Studi");
		$excel->setActiveSheetIndex(0)->setCellValue('G1', "PrestasiDicapai");
		$excel->setActiveSheetIndex(0)->setCellValue('H1', "Nama Kegiatan");
		$excel->setActiveSheetIndex(0)->setCellValue('I1', "Penyelenggara");
		$excel->setActiveSheetIndex(0)->setCellValue('J1', "Tempat");
		$excel->setActiveSheetIndex(0)->setCellValue('K1', "Tanggal Diselenggarakan");
		$excel->setActiveSheetIndex(0)->setCellValue('L1', "Tingkat");
		$excel->setActiveSheetIndex(0)->setCellValue('M1', "Status");
		$excel->setActiveSheetIndex(0)->setCellValue('N1', "Tim/Individu");
		$excel->setActiveSheetIndex(0)->setCellValue('O1', "NIP Pembimbing");
		$excel->setActiveSheetIndex(0)->setCellValue('P1', "Nama Pembimbing");
		$excel->setActiveSheetIndex(0)->setCellValue('Q1', "Foto Kegiatan");
		$excel->setActiveSheetIndex(0)->setCellValue('R1', "Bukti Sertifikat");

		
		// Data
		$no = 1; 
		$numrow = 2; 
		$column = 'B';
		foreach($export as $data){ 
			
			$number = 1; 
			$excel->setActiveSheetIndex(0)->setCellValue('A'.$numrow, $no);
			foreach(array_slice($data, 0, 15) as $key=>$list){
				$excel->getActiveSheet()->getStyle($column.$numrow)->applyFromArray($style_row);
				if($key == 'penghargaan_tanggal_berakhir')
				{	
					$excel->setActiveSheetIndex(0)->setCellValue($column.$numrow, PHPExcel_Shared_Date::PHPToExcel($list));	
					$excel->getActiveSheet()->getStyle($column.$numrow)->getNumberFormat()->setFormatCode('dd/mm/yyyy');
				}
				else
				{
					$excel->setActiveSheetIndex(0)->setCellValue($column.$numrow, $list);
				}
				$column++;
			}

			//foto kegiatan
			$excel->getActiveSheet()->getStyle($column.$numrow)->applyFromArray($hyperlink);
			if($data['foto'] != '')
			{
				$excel->setActiveSheetIndex(0)->setCellValue($column.$numrow, $data['foto']);
				$excel->setActiveSheetIndex(0)->getCell($column.$numrow)->getHyperlink()->setUrl($data['foto']);
				
			}

			//bukti sertifikat
			$column++;
			$lampiran = $this->prestasi->getLampiranById($data['id']);
			$excel->getActiveSheet()->getStyle($column.$numrow)->applyFromArray($hyperlink);
			foreach($lampiran as $datalampiran)
			{
				if($datalampiran['original_name'] != null)
				{				
					$excel->setActiveSheetIndex(0)->setCellValue($column.$numrow, $datalampiran['lampiran']);
					$excel->setActiveSheetIndex(0)->getCell($column.$numrow)->getHyperlink()->setUrl($datalampiran['lampiran']);
				}
			}
			
			
			$no++;
			$numrow++; 
			$column = 'B';

		}

		// Apply style header    
		$column = 'A';
		foreach(array_slice($export, 0, 1) as $data){
			foreach($data as $key=>$val){
				$excel->getActiveSheet()->getStyle($column.'1')->applyFromArray($style_col);
				$excel->getActiveSheet()->getStyle($column.'1'.':'.$column.$excel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 
				$column++;
			}
			
			$excel->getActiveSheet()->getStyle($column.'1')->applyFromArray($style_col);
			$excel->getActiveSheet()->getStyle($column.'1'.':'.$column.$excel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 

			$excel->getActiveSheet()->getStyle(++$column.'1')->applyFromArray($style_col);
			$excel->getActiveSheet()->getStyle($column++.'1'.':'.$column++.$excel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 
		}

		// Set width column
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(17);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(35);
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(35);


		// Set height auto
		$excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);

		// Set LANDSCAPE
		$excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);

		// Set Title
		$excel->getActiveSheet(0)->setTitle("Laporan Data Prestasi");
		$excel->setActiveSheetIndex(0);
		
		// file excel
		$date = new DateTime("now", new DateTimeZone('Asia/Jakarta') );
		$filename = "Data Prestasi_".$date->format('Y-m-d_H.i.s').".xlsx";
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');    header('Content-Disposition: attachment; filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$write->save('php://output');
	}

	// public function get_siprestasi_barchart()
	// {
	// 	$id = $this->input->post("fakultas");
	// 	$counter = 1;
	// 	$barchart = $this->graph->getBarPrestasiSelectedFakultas($id);
	// 	$data = array();

	// 	for ($i=0;$i<=5;$i++)
	// 	{
	// 		$row = array();
	// 		$row['yp'] = strval((int)date('Y') - (5-$i));
	// 		foreach ($barchart as $prestasi) {

	// 			$row['jenis']['juara'.$counter] = $prestasi['y'.$i];
	
	// 			$counter++;
	// 		}
	// 		$counter = 1;
	// 		$data[] = $row;
	// 	}
		
	// 	echo json_encode($data);
	// }

}
