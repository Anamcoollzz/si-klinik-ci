<?php
class Dokter extends CI_Controller{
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
            'title'=>'Dokter',
            'active_dokter'=>'active',
            'dokter_id'=>$this->model_app->getDokterId(),
            'data_dokter'=>$this->model_app->getAllDataDokter(),
            'data_poli'=>$this->model_app->getAllData('poli'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_dokter', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//
//    ===================== INSERT =====================
    function tambah_dokter(){
        $data=array(
            'dokter_id'=> $this->input->post('dokter_id'),
            'nm_dokter'=>$this->input->post('nm_dokter'),
            'poli_id'=>$this->input->post('poli_id'),
        );
        $this->model_app->insertData('dokter',$data);
        redirect("dokter");
    }
    
//    ======================== EDIT =======================
    
    function edit_dokter(){
        $id['dokter_id'] = $this->input->post('dokter_id');
        $data=array(
            'nm_dokter'=>$this->input->post('nm_dokter'),
            'poli_id'=>$this->input->post('poli_id'),
        );
        $this->model_app->updateData('dokter',$data,$id);
        redirect("dokter");
    }

//    ========================== DELETE =======================

    function hapus_dokter(){
        $id['dokter_id'] = $this->uri->segment(3);
        $this->model_app->deleteData('dokter',$id);
        redirect("dokter");
    }
}