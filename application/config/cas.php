<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

$config['cas_server_url'] = 'https://localhost/cas';

$config['phpcas_path'] = str_replace("\\","/",APPPATH).'libraries/phpCAS';
$config['cas_debug']   = TRUE;
$config['cas_disable_server_validation'] = TRUE;
?>