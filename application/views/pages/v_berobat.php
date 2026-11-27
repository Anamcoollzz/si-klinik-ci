<div class="content-body">

            <div class="container-fluid mt-3">
<style type="text/css">
    #font{
        color: black;
        font-size: 12px;
    }
    #enter{
        white-space: pre-line;
    }
</style>

<div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <center><h4 class="card-title" style="font-size: 21px;"><b>Data Berobat</b></h4></center>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AddBerobat"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add New</button><br/>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th id="font">No</th>
                                                <th id="font">No Transaksi</th>
                                                <th id="font">Tanggal</th>
                                                <th id="font">Usia</th>
                                                <th id="font">Jenis Kelamin</th>
                                                <th id="font">Keluhan</th>
                                                <th id="font">Nama Poli</th>
                                                <th id="font">Dokter</th>
                                                <th id="font">Biaya</th>
                                                <th id="font">Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no=1;
                                            if(isset($data_gabungan)){
                                            foreach($data_gabungan as $row){
                                            ?>
                                        <tr>
                                        <td id="font"><?php echo $no++; ?></td>
                                        <td id="font"><?php echo $row->no_transaksi; ?></td>
                                        <td id="font"><?php echo $row->tgl_berobat; ?></td>
                                        <td id="font"><?php $lahir = new DateTime($row->tgl_lahir);
                                                   $today = new DateTime();
                                                   $umur = $today->diff($lahir);
                                                   echo $umur->y; ?></td>
                                        <td id="font"><?php echo $row->jenkel; ?></td>
                                        <td id="font"><?php echo $row->keluhan; ?></td>
                                        <td id="font"><?php echo $row->nm_poli; ?></td>
                                        <td id="font"><?php echo $row->nm_dokter; ?></td>
                                        
                                        <td id="font">Rp. <?php echo number_format($row->biaya_adm); ?></td>
                                        <td>
                                            <a class="" href="#modalEditBerobat<?php echo $row->no_transaksi?>" data-toggle="modal" data-toggle="tooltip" data-placement="top" title="Edit Data"><i class="fa fa-pencil"></i></a>&nbsp;&nbsp;&nbsp;
                                            <a class="" href="<?php echo site_url('berobat/hapus_berobat/'.$row->no_transaksi);?>"
                                               onclick="return confirm('Anda yakin?')" data-toggle="tooltip" data-placement="top" title="Hapus Data"> <i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>

                                    <?php }
                                    }
                                    ?>
                                        </tbody>
                                       
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>
    </div>

<?php
$angka = $row->tgl_berobat;
switch (substr($angka, 3,1)) {
    case 1:
        $jan="Jan";
        break;

    case 2:
        $jan="Feb";
        break;

    case 3:
        $jan="Mar";
        break;

    case 4:
        $jan="Apr";
        break;

    case 5:
        $jan="Mei";
        break;

    case 6:
        $jan="Jun";
        break;

    case 7:
        $jan="Jul";
        break;

    case 8:
        $jan="Agu";
        break;

    case 9:
        $jan="Sep";
        break;
    
    case 10:
        $jan="Okt";
        break;

    case 11:
        $jan="Nov";
        break;

    case 12:
        $jan="Des";
        break;
    default:
        # code...
        break;
}
?>

                                    
                                    <div class="modal fade bd-example-modal-lg" tabindex="-1" id="AddBerobat" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add New Transaksi</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('berobat/tambah_berobat')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>No Transaki</label>
                                                        <input type="text" id="no_transaksi" name="no_transaksi" class="form-control" value="<?php echo $no_transaksi; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Pasien</label>
                                                        <select class="form-control" id="pasien_id" name="pasien_id" required>
                                                            <option value="" hidden="">-- Pilih Pasien --</option>
                                                            <?php
                                                            
                                                            if(isset($data_pasien)){
                                                            foreach($data_pasien as $row){
                                                            ?>
                                                            <option value="<?php echo $row->pasien_id ?>"><?php echo $row->nm_pasien ?></option>
                                                            <?php }
                                                        } 
                                                        ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tanggal Berobat</label>
                                                        <select name="tgl" id="tgl" style="height: 30px;" required>
                                                            <option value="" hidden="">-- Tanggal --</option>
                                                            <?php for($hari=1; $hari<=31; $hari++) { ?>
                                                            <option value="<?php echo $hari; ?>"><?php echo $hari; ?></option>
                                                            <?php } ?>
                                                        </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <label>Bulan</label>
                                                        <select name="bulan" id="bulan" style="height: 30px;" required>
                                                            <option value="" hidden="">-- Bulan --</option>
                                                            <?php 
                                                            $namabulan=array("Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"); 
                                                            ?>
                                                            <?php for($bulan=1; $bulan<=11; $bulan++) { ?>
                                                            <option value="<?php echo $bulan; ?>"><?php echo $namabulan[$bulan-1]; ?></option>
                                                            <?php } ?>
                                                        </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <label>Tahun</label>
                                                        <input type="text" id="tahun" placeholder="Tahun .." name="tahun" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Nama Dokter</label>
                                                        <select class="form-control" id="dokter_id" name="dokter_id" required>
                                                            <option value="" hidden="">-- Pilih Dokter --</option>
                                                            <?php
                                                            
                                                            if(isset($data_dokter)){
                                                            foreach($data_dokter as $row){
                                                            ?>
                                                            <option value="<?php echo $row->dokter_id ?>"><?php echo $row->nm_dokter ?></option>
                                                            <?php }
                                                        } 
                                                        ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Keluhan</label>
                                                        <textarea name="keluhan" id="keluhan" class="form-control" placeholder="Keluhan .." rows="5" required></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Biaya Administrasi</label>
                                                        <input placeholder="Biaya Administrasi .." id="biaya_adm" type="number" name="biaya_adm" class="form-control" required>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-undo"></i>&nbsp;&nbsp;Clear</button>
                                                    <button type="submit" name="simpan" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Submit</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                            <?php
                                            if(isset($data_berobat)){
                                            foreach($data_berobat as $ger){ ?>

                                    <div class="modal fade bd-example-modal-lg" tabindex="-1" id="modalEditBerobat<?php echo $ger->no_transaksi ?>" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Transaksi</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('berobat/edit_berobat')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>No Transaki</label>
                                                        <input type="text" id="no_transaksi" name="no_transaksi" class="form-control" value="<?php echo $ger->no_transaksi; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Pasien</label>
                                                        <select class="form-control" id="pasien_id" name="pasien_id" required>
                                                            
                                                   <?php
                                                            if(isset($data_pasber)){
                                                            foreach($data_pasber as $z){
                                                            ?>
                                                            <option value="" hidden=""><?php echo $z->nm_pasien; ?></option>
                                                            <?php }
                                                        }
                                                        ?>
                                                        

                                                            <?php
                                                            if(isset($data_pasien)){
                                                            foreach($data_pasien as $g){
                                                            ?>
                                                            <option value="<?php echo $g->pasien_id ?>"><?php echo $g->nm_pasien ?></option>
                                                            <?php }
                                                        } 
                                                        ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tanggal Berobat</label>
                                                        <select name="tgl" id="tgl" style="height: 30px;" required>
                                                            <option value="" hidden=""><?php echo substr($ger->tgl_berobat, 0, 2) ?></option>
                                                            <?php for($hari=1; $hari<=31; $hari++) { ?>
                                                            <option value="<?php echo $hari; ?>"><?php echo $hari; ?></option>
                                                            <?php } ?>
                                                        </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <label>Bulan</label>
                                                        <select name="bulan" id="bulan" style="height: 30px;" required>
                                                            <option value="<?php echo substr($angka, 3,1) ?>" hidden=""><?php echo $jan ?></option>
                                                            <?php 
                                                            $namabulan=array("Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"); 
                                                            ?>
                                                            <?php for($bulan=1; $bulan<=12; $bulan++) { ?>
                                                            <option value="<?php echo $bulan; ?>"><?php echo $namabulan[$bulan-1]; ?></option>
                                                            <?php } ?>
                                                        </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <label>Tahun</label>
                                                        <input type="text" value="<?php echo substr($ger->tgl_berobat, 5, 4) ?>" id="tahun" placeholder="Tahun .." name="tahun" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Nama Dokter</label>
                                                        <select class="form-control" id="dokter_id" name="dokter_id" required>
                                                            <?php
                                                            if(isset($data_dokber)){
                                                            foreach($data_dokber as $q){
                                                            ?>
                                                            <option value="" hidden=""><?php echo $q->nm_dokter; ?></option>
                                                            <?php }
                                                        }
                                                        ?>

                                                            <?php
                                                            
                                                            if(isset($data_dokter)){
                                                            foreach($data_dokter as $u){
                                                            ?>
                                                            <option value="<?php echo $u->dokter_id ?>"><?php echo $u->nm_dokter ?></option>
                                                            <?php }
                                                        } 
                                                        ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Keluhan</label>
                                                        <textarea name="keluhan" id="keluhan" class="form-control" placeholder="Keluhan .." rows="5" required><?php echo $ger->keluhan ?></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Biaya Administrasi</label>
                                                        <input placeholder="Biaya Administrasi .." value="<?php echo $ger->biaya_adm ?>" id="biaya_adm" type="number" name="biaya_adm" class="form-control" required>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-undo"></i>&nbsp;&nbsp;Clear</button>
                                                    <button type="submit" name="simpan" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Ubah Data"><i class="fa fa-save"></i>&nbsp;&nbsp;Submit</button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <?php }
                                } 
                                ?>