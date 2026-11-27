<?php
class Pasien extends CI_Controller{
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
            'title'=>'Pasien',
            'active_pasien'=>'active',
            'pasien_id'=>$this->model_app->getPasienId(),
            'data_pasien'=>$this->model_app->getAllData('pasien'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_pasien', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//
//    ===================== INSERT =====================
    function tambah_pasien(){
        $data=array(
            'pasien_id'=> $this->input->post('pasien_id'),
            'nm_pasien'=>$this->input->post('nm_pasien'),
            'tgl_lahir'=>$this->input->post('tgl_lahir'),
            'jenkel'=>$this->input->post('jenkel'),
            'alamat'=>$this->input->post('alamat'),
        );
        $this->model_app->insertData('pasien',$data);
        redirect("pasien");
    }
    
//    ======================== EDIT =======================
    
    function edit_pasien(){
        $id['pasien_id'] = $this->input->post('pasien_id');
        $data=array(
            'nm_pasien'=>$this->input->post('nm_pasien'),
            'tgl_lahir'=>$this->input->post('tgl_lahir'),
            'jenkel'=>$this->input->post('jenkel'),
            'alamat'=>$this->input->post('alamat'),
        );
        $this->model_app->updateData('pasien',$data,$id);
        redirect("pasien");
    }

//    ========================== DELETE =======================

    function hapus_pasien(){
        $id['pasien_id'] = $this->uri->segment(3);
        $this->model_app->deleteData('pasien',$id);
        redirect("pasien");
    }
}