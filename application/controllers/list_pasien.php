<?php
class List_Pasien extends CI_Controller{
    function __construct(){
        parent::__construct();
        if($this->session->userdata('login_status') != TRUE ){
            $this->session->set_flashdata('notif','LOGIN GAGAL USERNAME ATAU PASSWORD ANDA SALAH !');
            redirect('');
        };
        $this->load->helper(array('form', 'url')); 
        $this->load->model('model_app');
        $this->load->helper('currency_format_helper');
    }

    function index(){
        $data=array(
            'title'=>'List Pasien',
            'active_list_pasien'=>'active',
            'pasien_id'=>$this->model_app->getPasienId(),
            'data_pasien'=>$this->model_app->getAllData('pasien'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_list_pasien', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }
}