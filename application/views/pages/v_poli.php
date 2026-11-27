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
                                <center><h4 class="card-title" style="font-size: 21px;"><b>Data Poli</b></h4></center>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#AddPoli" data-toggle="tooltip" data-placement="top" title="Tambah Data"><i class="fa fa-plus"></i></button><br/>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID Poli</th>
                                                <th>Nama Poli</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no=1;
                                            if(isset($data_poli)){
                                            foreach($data_poli as $row){
                                            ?>
                                        <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row->poli_id; ?></td>
                                        <td><?php echo $row->nm_poli; ?></td>
                                        <td>
                                            <a class="btn btn-secondary" href="#modalEditPoli<?php echo $row->poli_id?>" data-toggle="modal" data-toggle="tooltip" data-placement="top" title="Edit Data"><i class="fa fa-pencil"></i></a>
                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-danger" href="<?php echo site_url('poli/hapus_poli/'.$row->poli_id);?>"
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


                                    
                                    <div class="modal fade bd-example-modal-lg" tabindex="-1" id="AddPoli" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Add New Poli</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('poli/tambah_poli')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>ID Poli</label>
                                                        <input type="text" name="poli_id" class="form-control"  value="<?php echo $poli_id; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Poli</label>
                                                        <input type="text" name="nm_poli" class="form-control" placeholder="Nama Poli .." required>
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
if (isset($data_poli)){
    foreach($data_poli as $row){
        ?>
<div class="modal fade bd-example-modal-lg" tabindex="-1" id="modalEditPoli<?php echo $row->poli_id; ?>" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Poli</h5>
                                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?php echo site_url('poli/edit_poli')?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>ID Poli</label>
                                                        <input type="text" name="poli_id" class="form-control"  value="<?php echo $row->poli_id; ?>" readonly="" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Nama Poli</label>
                                                        <input type="text" value="<?php echo $row->nm_poli; ?>" name="nm_poli" class="form-control" placeholder="Nama Poli .." required>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-undo" data-toggle="tooltip" data-placement="top" title="Batal"></i></button>
                                                    <button type="submit" name="simpan" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Ubah Data"><i class="fa fa-save"></i></button>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }
                                } 
                                ?>
