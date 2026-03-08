<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MVacancy extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->dbkarir = $this->load->database("dbkarir", TRUE);
    }
    var $table = 'job_vacancy AS a';
    public function getVacancy($tahun)
    {
      $filterdata = array(
       "tgl_awal" => $this->input->post('tgl_awal'),
       "tgl_akhir" => $this->input->post('tgl_akhir')
   );
      if(($filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
      {
         if ($filterdata["tgl_awal"] > $filterdata["tgl_akhir"])
         {
            $query = $this->dbkarir->where('b.created_date >=', $filterdata["tgl_akhir"]);
            $query = $this->dbkarir->where('b.created_date <=', $filterdata["tgl_awal"]);
        } else {
            $query = $this->dbkarir->where('b.created_date >=', $filterdata["tgl_awal"]);
            $query = $this->dbkarir->where('b.created_date <=', $filterdata["tgl_akhir"]);
        }

    } elseif(($filterdata["tgl_awal"]) && (! $filterdata["tgl_akhir"]))
    {
     $query = $this->dbkarir->where('b.created_date >=', $filterdata["tgl_awal"]);
 } elseif((! $filterdata["tgl_awal"]) && ($filterdata["tgl_akhir"]))
 {
     $query = $this->dbkarir->where('b.created_date <=', $filterdata["tgl_akhir"]);
 }

 $query = $this->dbkarir->select('a.vacancy_id,a.job_position,a.start_date,a.expiry_date,b.company_name')
 ->from($this->table)
 ->join('employer_profile as b','a.employer_id = b.user_id')
 ->where('YEAR(a.created_date)',$tahun)
 ->where('employer_id IS NOT NULL');

}


function get_datatables($tahun)
{
    $this->getVacancy($tahun);
    if($_POST['length'] != -1)
        $this->dbkarir->limit($_POST['length'], $_POST['start']);
    $query = $this->dbkarir->get();
    return $query->result_array();
}

function getDataToExport($tahun)
{
	$this->getVacancy($tahun);
	$this->dbkarir->select('a.*');
	$query = $this->dbkarir->get();
    return $query->result_array();
}

function count_filtered($tahun)
{
    $query = $this->dbkarir->from($this->table)->where("DATE_FORMAT(a.created_date,'%Y')",$tahun)->get();
    return $query->num_rows();
}

public function count_all($tahun)
{
    $this->dbkarir->from($this->table)->where("DATE_FORMAT(a.created_date,'%Y')",$tahun)->get();
    return $this->dbkarir->count_all_results();
}

public function getDataById($id)
{	
  $this->dbkarir->join('employer_profile as b', 'a.employer_id = b.user_id');
  return $this->dbkarir->get_where($this->table, ['a.vacancy_id' => $id])->row_array(); 
}


}
