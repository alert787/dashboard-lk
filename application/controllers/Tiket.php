<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller {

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
		$this->load->model('MTiket','tiket');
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
			$this->tiket_statistik();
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
			$this->tiket_list();
		}
	}
	
	public function getListData(){
		$data = array();
		$data['id'] = $this->input->post("id");
		$data['tahun'] = $this->input->post("tahun");
		
		$this->load->view('body/tiket/detail-statistik',$data);

	}

	public function tiketList(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			header('Content-Type: application/json');
			$id = $this->input->post('id');
			$tahun = $this->input->post('tahun');

			$list = $this->tiket->getTiket($id,$tahun);
			$data = array();
			$no = $this->input->post('start');
			foreach ($list as $tik) {
				$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete
				$row['perihal'] = $tik['perihal'];
				
				$data[] = $row;
			}
			$output = array(
				"draw" => $this->input->post('draw'),
				"iTotalRecords" =>count($this->tiket->count_all($id,$tahun)),
				"iTotalDisplayRecords" => $this->tiket->count_filtered($id,$tahun),
				"data" => $data,
			);
        //output to json format
			$this->output->set_output(json_encode($output));
		}
	}

	public function tiket_statistik(){
		if($this->session->logged_in == FALSE){
			$data = [
				'title' => "Login User"
			];

			$this->load->view('auth/login',$data);
		}else{

			$data = [];
			$data = [
				'title' => "Tiket"
			];
			$data['LKqueueBeasiswa'] = $this->LKqueue("Beasiswa");
			$data['LKqueueKegiatan'] = $this->LKqueue("Kegiatan");
			$data['LKqueueLain'] = $this->LKqueue("Lain");
			$data['date'] = $this->dateStatistik();
			$data['ts'] = $this->dataTs();

			$this->template->load('template_app', 'body/tiket/statistik', $data);
		}
	}

	public function tiket()
	{
		$tahun = $this->input->post("tahun");

		$data = array();

		$data['tiket0'] = count($this->tiket->getTiket0($tahun));
		$data['tiket1'] = count($this->tiket->getTiket1($tahun));
		$data['tiket2'] = count($this->tiket->getTiket2($tahun));
		$data['tiket3'] = count($this->tiket->getTiket3($tahun));
		$data['tiket4'] = count($this->tiket->getTiket4($tahun));
		$data['tiket5'] = count($this->tiket->getTiket5($tahun));
		$data['tiket6'] = count($this->tiket->getTiket6($tahun));
		$data['tiketTotal'] = count($this->tiket->getTiketTotal($tahun));
		$data['queue0'] = $this->tiket->getQueue0($tahun);
		$data['queue1'] = $this->tiket->getQueue1($tahun);
		$data['queue2'] = $this->tiket->getQueue2($tahun);
		$data['queueTotal'] = $this->tiket->getQueueTotal($tahun);
		
		$this->output->set_output(json_encode($data));
	}

	public function LKqueue($category)
	{	
		$dataCategory= [];
		for ($i=13; $i > 0; $i--) { 
			$date = date('Y-m-d', strtotime('-'.$i.' days', strtotime(date('Y-m-d'))));
			$mantap = $this->tiket->getGrafikQueue($category,$date);
			$dataCategory[] = $mantap->total;
		}
		return$dataCategory;
	}
	public function dateStatistik()
	{	
		$start = date('Y-m-d');
		$dataDate= [];
		for ($i=13; $i > 0; $i--) { 
			$date = date('Y-m-d', strtotime('-'.$i.' days', strtotime($start)));
			$dataDate[$i]= $date;
		}
		return$dataDate;
	}
	public function dataTs()
	{	
		$tiket= [];
		for ($i=13; $i > 0; $i--) { 
			$date = date('Y-m-d', strtotime('-'.$i.' days', strtotime(date('Y-m-d'))));
			$mantap = $this->tiket->getGrafikTicket($date);
			if(isset($mantap->total)){
				$tiket[] = ($mantap->total);
			}else{
				$tiket[] = "0";

			}
		}
		return$tiket;
	}
}
