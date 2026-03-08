<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KarirITB extends CI_Controller {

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
		$this->load->model('MKarirITB','karir');
		$this->load->model('MJobseeker','mj');
		$this->load->model('MEmployer','me');
		$this->load->model('MVacancy','mv');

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
			$this->karir_list();
		}
	}

	public function karir_list(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [
				'title' => "Karir ITB"
			];

			
			$data['dataGrafikVacancy'] = $this->karir->getDataGrafikVacancy();
			$data['dataGrafikEmployerRegister'] = $this->karir->getDataGrafikEmployerRegister();
			$data['dataGrafikJobseekerRegister'] = $this->karir->getDataGrafikJobseekerRegister();
			$data['dataGrafikJobseekerRegisterITB'] = $this->karir->getDataGrafikJobseekerRegisterITB();
			$data['dataGrafikJobseekerRegisterNonITB'] = $this->karir->getDataGrafikJobseekerRegisterNonITB();


			$this->template->load('template_app', 'body/karirITB/index',$data);
		}
	}

	public function karir_statistik()
	{
		$tahun = $this->input->post("tahun");
		
		$data = array();

		$data['jobseeker'] = $this->karir->getJobseeker($tahun);
		$data['jobseekerITBActive'] = $this->karir->getJobseekerITBActive($tahun);
		$data['jobseekerITBInActive'] = $this->karir->getJobseekerITBInActive($tahun);
		$data['jobseekerNonITBActive'] = $this->karir->getJobseekerNonITBActive($tahun);
		$data['jobseekerNonITBInActive'] = $this->karir->getJobseekerNonITBInActive($tahun);

		$data['employer'] = $this->karir->getEmployer($tahun);
		$data['employerActive'] = $this->karir->getEmployerActive($tahun);
		$data['employerInActive'] = $this->karir->getEmployerInActive($tahun);

		$data['vacancy'] = $this->karir->getVacancy($tahun);
		$data['vacancyActive'] = $this->karir->getVacancyActive($tahun);
		$data['vacancyNextYear'] = $this->karir->getVacancyNextYear($tahun);

		$this->output->set_output(json_encode($data));
	}

	public function jobseeker(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "Karir ITB"
			];

			$this->template->load('template_app', 'body/karirITB/jobseeker/index', $data);
		}
	}

	public function jobseekerList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$list = $this->mj->get_datatables($tahun);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $js) {
				$row = array();
				$row['jobseeker_cv_profile_id'] = $js['jobseeker_cv_profile_id'];
				$row['user_id'] = $js['user_id'];
				$row['full_name'] = $js['full_name'];
				$row['is_itb'] = $js['is_itb'];
				$row['university'] = $js['university'];
				$row['registration_date'] = $js['registration_date'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"data" => $data,
				"recordsTotal" => $this->mj->count_all($tahun),
				"recordsFiltered" => $this->mj->count_filtered($tahun),
			);
			$this->output->set_output(json_encode($output));
		}
	}

	public function employer(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "Karir ITB"
			];

			$this->template->load('template_app', 'body/karirITB/employer/index', $data);

		}
	}

	public function employerList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$list = $this->me->get_datatables_query($tahun);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $el) {
				$row = array();
				$row['user_id'] = $el['user_id'];
				$row['company_name'] = $el['company_name'];
				$row['specialist_industry'] = $el['specialist_industry'];
				$row['company_type'] = $el['company_type'];
				$row['titian_karir_employer'] = $el['titian_karir_employer'];
				$row['registration_date'] = $el['registration_date'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"recordsTotal" => $this->me->count_all($tahun),
				"recordsFiltered" => $this->me->count_filtered($tahun),
				"data" => $data,

			);
			echo json_encode($output);
		}
	}

	public function getDetailStatistikJobseeker(){
		$data['value1'] = $this->input->post("value1");
		$data['value2'] = $this->input->post("value2");
		$data['tahun'] = $this->input->post("tahun");

		$this->load->view('body/karirITB/jobseeker/detail-statistik',$data);

	}

	public function statJobseekerList(){
		$value1 = $this->input->post("value1");
		$tahun = $this->input->post("tahun");
		$value2 = $this->input->post("value2");

		header('Content-Type: application/json');
		$list = $this->karir->getListJobseeker($value1,$tahun,$value2);
		print_r($list);
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $jobseeker) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['id'] = $jobseeker['id_detail_bansos'];
			$row['judul'] = $jobseeker['judul'];
			$row['nama_kegiatan'] = $jobseeker['nama_kegiatan'];
			if($id == 1)
			{
				$row['nominal'] = $jobseeker['nominal_pengajuan'];
			}else
			{
				$row['nominal'] = $jobseeker['nominal_disetujui'];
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

	public function vacancy(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "Karir ITB"
			];

			$this->template->load('template_app', 'body/karirITB/vacancy/index', $data);

		}
	}

	public function getDetailEmployer(){
		$id = $this->input->post("id");

		$data = array();

		$data['fullData'] = $this->me->getDataById($id);
		$this->load->view('body/karirITB/employer/detail',$data);

	}

	public function vacancyList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$tahun = $this->uri->segment(3);
			$list = $this->mv->get_datatables($tahun);
			$data = array();
			foreach ($list as $el) {
				$row = array();
				$row["vacancy_id"] = $el['vacancy_id'];
				$row["job_position"] = $el['job_position'];
				$row["start_date"] = $el['start_date'];
				$row["expiry_date"] = $el['expiry_date'];
				$row["company_name"] = $el['company_name'];

				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"recordsTotal" => $this->mv->count_all($tahun),
				"recordsFiltered" => $this->mv->count_filtered($tahun),
				"data" => $data,

			);
			echo json_encode($output);
		}
	}

	public function getDetailVacancy(){
		$id = $this->input->post("id");

		$data = array();
		$data['fullData'] = $this->mv->getDataById($id);
		$this->load->view('body/karirITB/vacancy/detail',$data);

	}

	public function getDetailJobseeker(){
		$id = $this->input->post("id");

		$data = array();
		$data['fullData'] = $this->mj->getDataById($id);
		$data['academic'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_academic");
		$data['additional'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_additional");
		$data['award'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_award");
		$data['committee'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_committee");
		$data['employment'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_employment");
		$data['family'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_family");
		$data['family_condition'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_family_condition");
		$data['foreign_lang'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_foreign_lang");
		$data['health'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_health");
		$data['health_accident'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_health_accident");
		$data['health_alergic'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_health_alergic");
		$data['health_matter'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_health_matter");
		$data['interest'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_interest");
		$data['live_status'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_live_status");
		$data['organization'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_organization");
		$data['paper'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_paper");
		$data['practical'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_practical");
		$data['profile'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_profile");
		$data['reference'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_reference");
		$data['scholarship'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_scholarship");
		$data['skill'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_skill");
		$data['toefl'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_toefl");
		$data['training'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_training");
		$data['work_situated'] = $this->mj->getDataByTable($data['fullData']['user_id'],"jobseeker_cv_work_situated");
		
		$this->load->view('body/karirITB/jobseeker/detail',$data);

	}

	public function exportData(){
		$tahun = $this->uri->segment(3);
		$dataname = urldecode($this->uri->segment(4));
		if($dataname == 'Jobseeker')
		{
			$karir = $this->mj->getJobseeker($tahun,true);
		}elseif($dataname == 'Employer')
		{
			$karir = $this->me->getEmployer($tahun,true);
		}else
		{
			$karir = $this->mv->getDataToExport($tahun);
		}
		$this->export($karir,$dataname);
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
