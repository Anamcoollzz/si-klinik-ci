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
                                <center><h4 class="card-title" style="font-size: 21px;"><b>List Data Berobat</b></h4></center>
                                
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