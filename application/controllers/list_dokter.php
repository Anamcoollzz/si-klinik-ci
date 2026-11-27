<?php
class List_Dokter extends CI_Controller{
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
            'title'=>'List Dokter',
            'active_list_dokter'=>'active',
            'dokter_id'=>$this->model_app->getDokterId(),
            'data_dokter'=>$this->model_app->getAllDataDokter(),
            'data_poli'=>$this->model_app->getAllData('poli'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_list_dokter', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }
}