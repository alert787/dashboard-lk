<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CMS extends CI_Controller {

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
		$this->load->model('MCMS','cms');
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
			$this->cms_list();
		}
	}

	public function get_Full_data(){
		$id = $this->input->post("id");
		
		$data = array();
		
		$data['fullData'] = $this->cms->getDataById($id);
		$this->load->view('body/cms/detail',$data);
  
  	}

	public function cms_list(){
		$data = [];
		$data = [
		'title' => "CMS"
		];
		$data['cms'] = $this->master->getCMS();
		$status = $this->master->getStatusCMS();
		$kategori = $this->master->getKategoriCMS();

      	$data['status'] = $status;	
      	$data['kategori'] = $kategori;	
		$this->template->load('template_app', 'body/cms/index', $data);

	}

	public function CMSList(){
		$cat = explode(',', $this->input->post("cat"));
		$date = $this->input->post("date");
		
		header('Content-Type: application/json');
		if($date == null)
		{
			$list = $this->cms->getCMS();
		}else
		{
			$list = $this->graph->getListLineCMS($date,$cat);
		}
		
		$data = array();
		$no = $this->input->post('start');
        //looping data mahasiswa
		foreach ($list as $cms) {
			$row = array();
            //row pertama akan kita gunakan untuk btn edit dan delete

			$row['id_cms'] = $cms['id_cms'];
			$row['judul'] = $cms['judul'];
			$row['status'] = $cms['status'];
			$row['nama_kategori'] = $cms['nama_kategori'];
			$row['tgl_publish'] = $cms['tgl_publish'];

			$data[] = $row;
		}
		$output = array(
			"draw" => $this->input->post('draw'),
			"iTotalRecords" => $this->cms->count_all(),
			"iTotalDisplayRecords" => $this->cms->count_filtered(),
			"data" => $data,
			);
        //output to json format
		$this->output->set_output(json_encode($output));

	}

	public function cms_stats(){
		
		$data = array();
		$data = [
			'title' => "Statistik Berita"
			];

		$data['line'] = $this->graph->getLineCMS();

		$this->template->load('template_app', 'body/cms/stats', $data);
  
  	}

	public function get_list_stat(){
		$data = array();
		$data['date'] = $this->input->post("date");
		$data['cat'] = $this->input->post("cat");
		
		$this->load->view('body/cms/list-data-stat',$data);
  
  	}

}
