<?php
class List_Berobat extends CI_Controller{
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
            'title'=>'List Berobat',
            'active_list_berobat'=>'active',
            'data_berobat'=>$this->model_app->getAllData('berobat'),
            'data_gabungan'=>$this->model_app->getAllDataGabungan(),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_list_berobat', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

}