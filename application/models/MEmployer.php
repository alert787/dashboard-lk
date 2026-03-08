<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MEmployer extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->dbkarir = $this->load->database("dbkarir", TRUE);
    }
    var $table = 'employer_profile AS a';
    public function getEmployer($tahun,$export=false)
    {
      $filterdata = array(
         "titian_karir_employer" => $this->input->post('titian_karir_employer'),
         "tgl_awal" => $this->input->post('tgl_awal'),
         "tgl_akhir" => $this->input->post('tgl_akhir')
     );
      if($filterdata["titian_karir_employer"])
      {
        $query = $this->dbkarir->where('a.titian_karir_employer', $filterdata["titian_karir_employer"]);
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

	$query = $this->dbkarir->from("employer_profile AS a")
	->join('user as b', 'a.user_id = b.user_id')
	->where('b.user_type',1)
	->where('YEAR(b.registration_date)',$tahun);

	if($export==true)
	{
		$query = $this->dbkarir->select('a.*,b.registration_date')
		->get();
		return $query->result_array();
	}
	else
	{
		$query = $this->dbkarir->select('a.company_name,a.company_type,a.specialist_industry,a.titian_karir_employer,b.registration_date,a.user_id');
	}

}

public function get_datatables_query($tahun)
{   
 $this->getEmployer($tahun);
 if($_POST['length'] != -1)
    $this->dbkarir->limit($_POST['length'], $_POST['start']);
$query = $this->dbkarir->get();
return $query->result_array();


}

function count_filtered($tahun)
{
    $query = $this->dbkarir->from($this->table)->join('user as b','a.user_id = b.user_id')->where("DATE_FORMAT(b.registration_date,'%Y')",$tahun)->get();
    return $query->num_rows();
}

public function count_all($tahun)
{
    $this->dbkarir->from($this->table)->join('user as b','a.user_id = b.user_id')->where("DATE_FORMAT(b.registration_date,'%Y')",$tahun)->get();
    return $this->dbkarir->count_all_results();
}

public function getDataById($id)
{	
  $this->dbkarir->join('user as b', 'a.user_id = b.user_id');
  return $this->dbkarir->get_where($this->table, ['a.user_id' => $id])->row_array(); 
}


}
