<?php
class Berobat extends CI_Controller{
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
            'title'=>'Berobat',
            'active_berobat'=>'active',
            'no_transaksi'=>$this->model_app->getNoTransaksi(),
            'data_berobat'=>$this->model_app->getAllData('berobat'),
            'data_gabungan'=>$this->model_app->getAllDataGabungan(),
            'data_pasien'=>$this->model_app->getAllData('pasien'),
            'data_dokter'=>$this->model_app->getAllData('dokter'),
            'data_pasber'=>$this->model_app->getAllDataPasBer(),
            'data_dokber'=>$this->model_app->getAllDataDokBer(),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_berobat', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//
//    ===================== INSERT =====================
    function tambah_berobat(){
        $data=array(
            'no_transaksi'=> $this->input->post('no_transaksi'),
            'pasien_id'=>$this->input->post('pasien_id'),
            'tgl_berobat'=>$this->input->post('tgl').'/'.$this->input->post('bulan').'/'.$this->input->post('tahun'),
            'dokter_id'=>$this->input->post('dokter_id'),
            'keluhan'=>$this->input->post('keluhan'),
            'biaya_adm'=>$this->input->post('biaya_adm'),
        );
        $this->model_app->insertData('berobat',$data);
        redirect("berobat");
    }
    
//    ======================== EDIT =======================
    
    function edit_berobat(){
        $id['no_transaksi'] = $this->input->post('no_transaksi');
        $data=array(
            'pasien_id'=>$this->input->post('pasien_id'),
            'tgl_berobat'=>$this->input->post('tgl').'/'.$this->input->post('bulan').'/'.$this->input->post('tahun'),
            'dokter_id'=>$this->input->post('dokter_id'),
            'keluhan'=>$this->input->post('keluhan'),
            'biaya_adm'=>$this->input->post('biaya_adm'),
        );
        $this->model_app->updateData('berobat',$data,$id);
        redirect("berobat");
    }

//    ========================== DELETE =======================

    function hapus_berobat(){
        $id['no_transaksi'] = $this->uri->segment(3);
        $this->model_app->deleteData('berobat',$id);
        redirect("berobat");
    }
}