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
                                <center><h4 class="card-title" style="font-size: 21px;"><b>List Data Dokter</b></h4></center>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID Dokter</th>
                                                <th>Nama Dokter</th>
                                                <th>Nama Poli</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no=1;
                                            if(isset($data_dokter)){
                                            foreach($data_dokter as $row){
                                            ?>
                                        <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row->dokter_id; ?></td>
                                        <td><?php echo $row->nm_dokter; ?></td>
                                        <td><?php echo $row->nm_poli; ?></td>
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