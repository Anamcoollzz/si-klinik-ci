<?php
/**
 * Created by JetBrains PhpStorm.
 * User: Gilang
 * Date: 5/8/13
 * Time: 9:16 AM
 * To change this template use File | Settings | File Templates.
 */

class Model_app extends CI_Model{
    function __construct(){
        parent::__construct();
    }

    //  ================= AUTOMATIC CODE ==================

    //    KODE PELANGGAN
    public function getPoliId(){
        $q = $this->db->query("select MAX(RIGHT(poli_id,3)) as kd_max from poli");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "PL-".$kd;
    }

    public function getDokterId(){
        $q = $this->db->query("select MAX(RIGHT(dokter_id,3)) as kd_max from dokter");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "DR-".$kd;
    }

    public function getPasienId(){
        $q = $this->db->query("select MAX(RIGHT(pasien_id,3)) as kd_max from pasien");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "PS-".$kd;
    }

    public function getNoTransaksi(){
        $today=date('Ym');
        $q = $this->db->query("select MAX(RIGHT(no_transaksi,3)) as kd_max from berobat");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "TR-".$today.$kd;
    }
    
    public function getAllData($table)
    {
        return $this->db->get($table)->result();
    }
    public function getSelectedData($table,$data)
    {
        return $this->db->get_where($table, $data);
    }
    function updateData($table,$data,$field_key)
    {
        $this->db->update($table,$data,$field_key);
    }
    function deleteData($table,$data)
    {
        $this->db->delete($table,$data);
    }
    function insertData($table,$data)
    {
        $this->db->insert($table,$data);
    }
    function manualQuery($q)
    {
        return $this->db->query($q);
    }

    function getAllDataDokter(){
        return $this->db->query("SELECT * FROM dokter,poli WHERE dokter.poli_id=poli.poli_id")->result();
    }

    function getAllDataPasBer(){
        return $this->db->query("SELECT * FROM pasien,berobat WHERE pasien.pasien_id=berobat.pasien_id")->result();
    }

    function getAllDataDokBer(){
        return $this->db->query("SELECT * FROM dokter,berobat WHERE dokter.dokter_id=berobat.dokter_id")->result();
    }

    function getAllDataGabungan(){
        return $this->db->query("SELECT * FROM dokter,poli,pasien,berobat WHERE berobat.dokter_id=dokter.dokter_id AND berobat.pasien_id=pasien.pasien_id AND dokter.poli_id=poli.poli_id")->result();
    }

    function login($email, $password) {
        //create query to connect user login database
        $this->db->select('*');
        $this->db->from('login');
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $this->db->limit(1);

        //get query and processing
        $query = $this->db->get();
        if($query->num_rows() == 1) {
            return $query->result(); //if data is true
        } else {
            return false; //if data is wrong
        }
    }

}