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
                                <center><h4 class="card-title" style="font-size: 21px;"><b>List Data Pasien</b></h4></center>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID Pasien</th>
                                                <th>Nama Pasien</th>
                                                <th>Tanggal Lahir</th>
                                                <th>Jenis Kelamin</th>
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
                                        <td><?php echo $row->tgl_lahir; ?></td>
                                        <td><?php echo $row->jenkel; ?></td>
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