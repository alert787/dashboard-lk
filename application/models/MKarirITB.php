<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MKarirITB extends CI_Model {
    function __construct()
    {
        parent::__construct();
        $this->dbkarir = $this->load->database("dbkarir", TRUE);
    }

    var $jobseeker = 'jobseeker_cv_profile AS A';
    var $employer = 'employer_profile AS B';
    var $vacancy = 'job_vacancy AS C';

    //All Jobseeker
    public function getJobseeker($tahun)
    {   
        $query = $this->dbkarir->query("SELECT count(b.user_id) as Register FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}'");
        return $query->row_array(); 
    }
    //Active Jobseeker
    public function getJobseekerITBActive($tahun)
    {           
        $query = $this->dbkarir->query("SELECT count(b.activated) as ITB_Aktif FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND b.activated=1 AND a.is_itb = 1");
        return $query->row_array(); 
    }
    // InActive
    public function getJobseekerITBInActive($tahun)
    {   
        $query = $this->dbkarir->query("SELECT count(b.activated) as ITB_InAktif FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND b.activated=0 AND a.is_itb = 1");
        return $query->row_array();
    }
    public function getJobseekerNonITBActive($tahun)
    {           
        $query = $this->dbkarir->query("SELECT count(b.activated) as Non_ITB_Aktif FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND b.activated=1 AND a.is_itb = 0");
        return $query->row_array(); 
    }
    // InActive
    public function getJobseekerNonITBInActive($tahun)
    {   
        $query = $this->dbkarir->query("SELECT count(b.activated) as Non_ITB_InAktif FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND b.activated=0 AND a.is_itb = 0");
        return $query->row_array();
    }
    
    //All Employer
    public function getEmployer($tahun)
    {   
        $query = $this->dbkarir->query("SELECT count(b.activated) as employer FROM employer_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}'");
        return $query->row_array(); 
    }
    //Active Employer
    public function getEmployerActive($tahun)
    {   
        $query = $this->dbkarir->query("SELECT COUNT(a.user_id) as aktif FROM employer_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND YEAR(b.expiry_date) = '{$tahun}'");
        return $query->row_array();
    }
    // InActive Employer
    public function getEmployerInActive($tahun)
    {   
        $query = $this->dbkarir->query("SELECT COUNT(a.user_id) as inactive FROM employer_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND YEAR(b.expiry_date) > '{$tahun}'");
        return $query->row_array();
    }
    // Job Vacancy
    public function getVacancy($tahun)
    {   
        $query = $this->dbkarir->query("SELECT COUNT(a.vacancy_id) AS lowongan FROM job_vacancy AS a where YEAR(created_date) = '{$tahun}' AND employer_id IS NOT NULL");
        return $query->row_array();
    }
    // Job Vacancy Active
    public function getVacancyActive($tahun)
    {   
        $query = $this->dbkarir->query("SELECT COUNT(a.vacancy_id) AS lowongan_baru FROM job_vacancy AS a where YEAR(created_date) = '{$tahun}' AND YEAR(expiry_date) = '{$tahun}'");
        return $query->row_array();
    }
    public function getVacancyNextYear($tahun)
    {   
        $query = $this->dbkarir->query("SELECT COUNT(a.vacancy_id) AS lowongan_tahundepan FROM job_vacancy AS a where YEAR(created_date) = '{$tahun}' AND YEAR(expiry_date) > '{$tahun}'");
        return $query->row_array();
    }
    // Data Grafik Tahun Job Vacancy
    public function getDataGrafikVacancy(){
        $query = $this->dbkarir->query("SELECT DATE_FORMAT(created_date,'%Y') AS tahun,DATE_FORMAT(created_date,'%m') AS bulan,DATE_FORMAT(created_date,'%M') AS namabulan,Date_format(created_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM job_vacancy WHERE created_date>DATE_SUB(NOW(), INTERVAL 1 YEAR)  GROUP BY tahun,bulan,namabulan,tahunbulan"); 
        return $query->result_array();
    }    
    // Data  Grafik Tahun Employer Register
    public function getDataGrafikEmployerRegister(){
        $query = $this->dbkarir->query("SELECT DATE_FORMAT(registration_date,'%Y') AS tahun,DATE_FORMAT(registration_date,'%m') AS bulan,DATE_FORMAT(registration_date,'%M') AS namabulan,Date_format(registration_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM employer_profile as A JOIN user as B ON A.user_id = B.user_id WHERE B.user_type=1 AND B.registration_date>DATE_SUB(now(), interval 1 year)  GROUP BY tahun,bulan,namabulan,tahunbulan ORDER BY tahun,bulan");
        return $query->result_array();
    }

    // Data  Grafik Tahun Jobseeker Register
    public function getDataGrafikJobseekerRegister(){
        $query = $this->dbkarir->query("SELECT DATE_FORMAT(registration_date,'%Y') AS tahun,DATE_FORMAT(registration_date,'%m') AS bulan,DATE_FORMAT(registration_date,'%M') AS namabulan,Date_format(registration_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM jobseeker_cv_profile as A JOIN user as B ON A.user_id = B.user_id WHERE B.user_type=0 AND B.registration_date>DATE_SUB(now(), interval 1 year)  GROUP BY tahun,bulan,namabulan,tahunbulan ORDER BY tahun,bulan");
        return $query->result_array();
    }

    // Data  Grafik Tahun Jobseeker Register ITB
    public function getDataGrafikJobseekerRegisterITB(){
        $query = $this->dbkarir->query("SELECT DATE_FORMAT(registration_date,'%Y') AS tahun,DATE_FORMAT(registration_date,'%m') AS bulan,DATE_FORMAT(registration_date,'%M') AS namabulan,Date_format(registration_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM jobseeker_cv_profile as A JOIN user as B ON A.user_id = B.user_id WHERE B.user_type=0 AND B.registration_date>DATE_SUB(now(), interval 1 year)  AND A.is_itb=1 GROUP BY tahun,bulan,namabulan,tahunbulan ORDER BY tahun,bulan");
        return $query->result_array();
    }

    // Data  Grafik Tahun Jobseeker Register Non ITB
    public function getDataGrafikJobseekerRegisterNonITB(){
        $query = $this->dbkarir->query("SELECT DATE_FORMAT(registration_date,'%Y') AS tahun,DATE_FORMAT(registration_date,'%m') AS bulan,DATE_FORMAT(registration_date,'%M') AS namabulan,Date_format(registration_date,'%Y-%M') as tahunbulan,COUNT(*) as jumlah FROM jobseeker_cv_profile as A JOIN user as B ON A.user_id = B.user_id WHERE B.user_type=0 AND B.registration_date>DATE_SUB(now(), interval 1 year) AND A.is_itb=0 GROUP BY tahun,bulan,namabulan,tahunbulan ORDER BY tahun,bulan");
        return $query->result_array();
    }

    //Jumlah By User All
    public function getJobseekerByUser()
    {   
        $this->dbkarir->from('user')
        ->where('user_type',1);
        return $this->dbkarir->count_all_results();
    }
    

    public function getListJobseeker($value1,$value2,$tahun)
    {           
        $query = $this->dbkarir->query("SELECT * FROM jobseeker_cv_profile AS a JOIN user AS b ON a.user_id = b.user_id  where YEAR(b.registration_date) = '{$tahun}' AND b.activated='{$value1}' AND a.is_itb = '{$value2}'");
        return $query->result_array(); 
    }
}

