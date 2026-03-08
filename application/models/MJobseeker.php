<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MJobseeker extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->dbkarir = $this->load->database("dbkarir", TRUE);
    }
    var $table = 'jobseeker_cv_profile AS a';
    public function getJobseeker($tahun,$export=false)
    {
      $filterdata = array(
         "tgl_awal" => $this->input->post('tgl_awal'),
         "tgl_akhir" => $this->input->post('tgl_akhir'),
         "is_itb" => $this->input->post('is_itb')
     );
      if($filterdata["is_itb"])
      {
        $query = $this->dbkarir->where('is_itb', $filterdata["is_itb"]);
    }
    if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
    {
     if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
     {
        $query = $this->dbkarir->where('b.registration_date >=', $filterdata["tgl_akhir"]);
        $query = $this->dbkarir->where('b.registration_date <=', $filterdata["tgl_awal"]);
    } else {
        $query = $this->dbkarir->where('b.registration_date >=', $filterdata["tgl_awal"]);
        $query = $this->dbkarir->where('b.registration_date <=', $filterdata["tgl_akhir"]);
    }

	} elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
	{
	$query = $this->dbkarir->where('b.registration_date >=', $filterdata["tgl_awal"]);
	} elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
	{
	$query = $this->dbkarir->where('b.registration_date <=', $filterdata["tgl_akhir"]);
	}

	$query = $this->dbkarir->from($this->table)
	->join('user as b', 'a.user_id = b.user_id')
	->join('jobseeker_cv_academic as c','a.user_id = c.user_id')
	->where('b.user_type',0)
	->where('YEAR(b.registration_date)',$tahun);

	if($export==true)
	{
		$query = $this->dbkarir->select('a.*,b.registration_date')
		->get();
		return $query->result_array();
	}
	else
	{
		$query = $this->dbkarir->select('a.jobseeker_cv_profile_id,a.user_id,a.full_name,a.is_itb,c.university,b.registration_date');
	}
	
}

private function _get_datatables_query()
{

    $this->dbkarir->from($this->table);


}

function get_datatables($tahun)
{
    $this->getJobseeker($tahun);
    if($_POST['length'] != -1)
        $this->dbkarir->limit($_POST['length'], $_POST['start']);
    $query = $this->dbkarir->get();
    return $query->result_array();
}

function count_filtered($tahun)
{
    $query = $this->dbkarir->from($this->table)->join('user as b','a.user_id = b.user_id')->where('b.user_type',0)->where("DATE_FORMAT(b.registration_date,'%Y')",$tahun)->get();
    return $query->num_rows();
}

public function count_all($tahun)
{
    $this->dbkarir->from($this->table)->join('user as b','a.user_id = b.user_id')->where('b.user_type',0)->where("DATE_FORMAT(b.registration_date,'%Y')",$tahun)->get();
    return $this->dbkarir->count_all_results();
}

public function getDataById($id)
{	
  $this->dbkarir->join('user as b', 'a.user_id = b.user_id');
  return $this->dbkarir->get_where($this->table, ['a.jobseeker_cv_profile_id' => $id])->row_array(); 
}


public function getDataByTable($id,$table)
{   
  return $this->dbkarir->get_where($table, ['user_id' => $id])->result_array(); 
}
}
