<?php
class Poli extends CI_Controller{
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
            'title'=>'Poli',
            'active_Poli'=>'active',
            'poli_id'=>$this->model_app->getPoliId(),
            'data_poli'=>$this->model_app->getAllData('poli'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_poli', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//
//    ===================== INSERT =====================
    function tambah_poli(){
        $data=array(
            'poli_id'=> $this->input->post('poli_id'),
            'nm_poli'=>$this->input->post('nm_poli'),
        );
        $this->model_app->insertData('poli',$data);
        redirect("poli");
    }
    
//    ======================== EDIT =======================
    
    function edit_poli(){
        $id['poli_id'] = $this->input->post('poli_id');
        $data=array(
            'nm_poli'=>$this->input->post('nm_poli'),
        );
        $this->model_app->updateData('poli',$data,$id);
        redirect("poli");
    }

//    ========================== DELETE =======================

    function hapus_poli(){
        $id['poli_id'] = $this->uri->segment(3);
        $this->model_app->deleteData('poli',$id);
        redirect("poli");
    }
}