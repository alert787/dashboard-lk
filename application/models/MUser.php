<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MUser extends CI_Model {


   function getDetail($username){

    $sql    = "SELECT * from user_dashboard where akun_ina='$username'";
    $query  = $this->db->query($sql);
    $result = $query->row_array();
    return $result;
}


function getDetailByAdmin($username,$password){

    $sql    = "SELECT * from user_dashboard where akun_ina='$username' and password='$password'";
    $query  = $this->db->query($sql);
    $result = $query->row_array();
    return $result;
}


}