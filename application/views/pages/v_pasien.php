<div class="content-body">

            <div class="container-fluid mt-3">
<style type="text/css">
    #font{
        color: white;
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
                                <center><h4 class="card-title" style="font-size: 21px;"><b>Data Pasien</b></h4></center>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AddPasien" data-toggle="tooltip" data-placement="top" title="Tambah Data"><i class="fa fa-plus"></i></button><br/>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID Pasien</th>
                                                <th>Nama Pasien</th>
                                                <th>Tanggal Lahir</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no=1;
                                            if(isset($data_pasien)){
                                            foreach($data_pasien as $row){
                                            ?>
                                        <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row->pasien_id; ?></td>
                                        <td><?php echo $row->nm_pasien; ?></td>
                                        <td><?php echo date('d M Y', strtotime($row->tgl_lahir)); ?></td>
                                        <td><?php echo $row->jenkel; ?></td>
                                        <td>
                                            <a class="btn btn-secondary" href="#modalEditPasien<?php echo $row->pasien_id?>" data-toggle="modal" data-toggle="tooltip" data-placement="top" title="Edit Data"><i class="fa fa-pencil"></i></a>
                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-danger" href="<?php echo site_url('pasien/hapus_pasien/'.$row->pasien_id);?>"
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


                                    
                                    <div class="modal fade bd-example-modal-lg" tabindex="-1" id="AddPasien" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add New Pasien</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('pasien/tambah_pasien')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>Pasien Poli</label>
                                                        <input type="text" name="pasien_id" class="form-control"  value="<?php echo $pasien_id; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Pasien</label>
                                                        <input type="text" name="nm_pasien" class="form-control" placeholder="Nama Pasien .." required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Tanggal Lahir</label>
                                                        <input type="date" name="tgl_lahir" placeholder="Tanggal Lahir .." class="form-control" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Jenis Kelamin</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input type="radio" name="jenkel" value="Laki-Laki" required>&nbsp;&nbsp;Laki-Laki&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input type="radio" name="jenkel" value="Perempuan" required>&nbsp;&nbsp;Perempuan
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Alamat</label>
                                                        <textarea class="form-control" rows="5" name="alamat" placeholder="Alamat .."></textarea>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-undo" data-toggle="tooltip" data-placement="top" title="Batal"></i></button>
                                                    <button type="submit" name="simpan" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Simpan Data"><i class="fa fa-save"></i></button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>


<?php
if (isset($data_pasien)){
    foreach($data_pasien as $row){
        ?>
<div class="modal fade bd-example-modal-lg" tabindex="-1" id="modalEditPasien<?php echo $row->pasien_id; ?>" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Pasien</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('pasien/edit_pasien')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>ID Pasien</label>
                                                        <input type="text" name="pasien_id" class="form-control"  value="<?php echo $row->pasien_id; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Pasien</label>
                                                        <input type="text" value="<?php echo $row->nm_pasien; ?>" name="nm_pasien" class="form-control" placeholder="Nama Pasien .." required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Tanggal Lahir</label>
                                                        <input type="date" name="tgl_lahir" value="<?php echo $row->tgl_lahir; ?>" placeholder="Tanggal Lahir .." class="form-control" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Jenis Kelamin</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input type="radio" name="jenkel" value="Laki-Laki" <?php if($row->jenkel=="Laki-Laki") echo "checked"; ?> required>&nbsp;&nbsp;Laki-Laki&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input type="radio" name="jenkel" value="Perempuan" <?php if($row->jenkel=="Perempuan") echo "checked"; ?> required>&nbsp;&nbsp;Perempuan
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Alamat</label>
                                                        <textarea class="form-control" rows="5" name="alamat" placeholder="Alamat .."><?php echo $row->alamat; ?></textarea>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-undo" data-toggle="tooltip" data-placement="top" title="Batal"></i></button>
                                                    <button type="submit" name="simpan" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Simpan Data"><i class="fa fa-save"></i></button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }
                                } 
                                ?>
