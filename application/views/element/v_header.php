<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Klinik</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url('assets/images/favicon.png') ?>">
    <!-- Pignose Calender -->
    <link href="<?php echo base_url('assets/plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet') ?>">
    <!-- Chartist -->
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/chartist/css/chartist.min.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css') ?>">
    <link href="<?php echo base_url('assets/plugins/tables/css/datatable/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">

    <link href="<?php echo base_url('assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') ?>" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="<?php echo base_url('assets/plugins/clockpicker/dist/jquery-clockpicker.min.css') ?>" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="<?php echo base_url('assets/plugins/jquery-asColorPicker-master/css/asColorPicker.css') ?>" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="<?php echo base_url('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') ?>" rel="stylesheet">
    <!-- Daterange picker plugins css -->
    <link href="<?php echo base_url('assets/plugins/timepicker/bootstrap-timepicker.min.css') ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/plugins/bootstrap-daterangepicker/daterangepicker.css') ?>" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <script src="<?php echo base_url('assets/plugins/summernote/dist/summernote.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/summernote/dist/summernote-init.js') ?>"></script>
    <link href="<?php echo base_url('assets/plugins/summernote/dist/summernote.css') ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/style.css') ?>" rel="stylesheet">

</head>

<body style="background-color: #DEDDDD;background-image: url('assets/images/doodle-7.jpg');font-size: 14px;">

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <div class="brand-logo">
                <a href="index.html">
                    <b class="logo-abbr"><img src="<?php echo base_url('assets/images/logo.png') ?>" alt=""> </b>
                    <span class="logo-compact"><img src="<?php echo base_url('assets/images/logo-compact.png') ?>" alt=""></span>
                    <span class="brand-title">
                       <h3 style="color: white;"><b>KLINIK</b></h3>
                    </span>
                </a>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <?php if ($this->session->userdata('LEVEL') == 'admin'){ ?>
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="<?php if(isset($active_dashboard)){echo $active_dashboard ;}?>">
                        <a href="<?php echo site_url('dashboard')?>" aria-expanded="false">
                            <i class="icon-speedometer menu-icon"></i><span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-note menu-icon"></i><span class="nav-text">FORM</span>
                        </a>
                        <ul aria-expanded="false">
                            <li class="<?php if(isset($active_dokter)){echo $active_dokter ;}?>"><a href="<?php echo site_url('dokter')?>">Data Dokter</a></li>
                            <li class="<?php if(isset($active_pasien)){echo $active_pasien ;}?>"><a href="<?php echo site_url('pasien')?>">Data Pasien</a></li>
                            <li class="<?php if(isset($active_poli)){echo $active_poli ;}?>"><a href="<?php echo site_url('poli')?>">Data Poli</a></li>
                            <li class="<?php if(isset($active_berobat)){echo $active_berobat ;}?>"><a href="<?php echo site_url('berobat')?>">Transaksi Berobat</a></li>
                        </ul>
                    </li>

                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-note menu-icon"></i><span class="nav-text">LAPORAN</span>
                        </a>
                        <ul aria-expanded="false">
                            <li class="<?php if(isset($active_list_dokter)){echo $active_list_dokter ;}?>"><a href="list_dokter">List Dokter</a></li>
                            <li class="<?php if(isset($active_list_pasien)){echo $active_list_pasien ;}?>"><a href="<?php echo site_url('list_pasien')?>">List Pasien</a></li>
                            <li class="<?php if(isset($active_list_berobat)){echo $active_list_berobat ;}?>"><a href="<?php echo site_url('list_berobat')?>">List Transaksi Berobat</a></li>
                        </ul>
                    </li>

                     <li>
                        <a href="<?php echo site_url('login/logout')?>" aria-expanded="false">
                            <i class="fa fa-sign-out menu-icon"></i><span class="nav-text">Logout</span>
                        </a>
                    </li>
                    
            </div>
        </div>

        <?php } ?>

        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="<?php echo base_url('assets/plugins/common/common.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/custom.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/settings.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/gleek.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/styleSwitcher.js') ?>"></script>

    <!-- Chartjs -->
    <script src="<?php echo base_url('assets/plugins/chart.js/Chart.bundle.min.js') ?>"></script>
    <!-- Circle progress -->
    <script src="<?php echo base_url('assets/plugins/circle-progress/circle-progress.min.js') ?>"></script>
    <!-- Datamap -->
    <script src="<?php echo base_url('assets/plugins/d3v3/index.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/topojson/topojson.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/datamaps/datamaps.world.min.js') ?>"></script>
    <!-- Morrisjs -->
    <script src="<?php echo base_url('assets/plugins/raphael/raphael.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/morris/morris.min.js') ?>"></script>
    <!-- Pignose Calender -->
    <script src="<?php echo base_url('assets/plugins/moment/moment.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/pg-calendar/js/pignose.calendar.min.js') ?>"></script>
    <!-- ChartistJS -->
    <script src="<?php echo base_url('assets/plugins/chartist/js/chartist.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js')?>"></script>

    <script src="<?php echo base_url('assets/plugins/tables/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/tables/js/datatable/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/tables/js/datatable-init/datatable-basic.min.js') ?>"></script>

    <script src="<?php echo base_url('assets/plugins/moment/moment.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') ?>"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="<?php echo base_url('assets/plugins/clockpicker/dist/jquery-clockpicker.min.js') ?>"></script>
    <!-- Color Picker Plugin JavaScript -->
    <script src="<?php echo base_url('assets/plugins/jquery-asColorPicker-master/libs/jquery-asColor.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js') ?>"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="<?php echo base_url('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') ?>"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="<?php echo base_url('assets/plugins/timepicker/bootstrap-timepicker.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') ?>"></script>

    <script src="<?php echo base_url('assets/js/plugins-init/form-pickers-init.js') ?>"></script>

    <script src="<?php echo base_url('assets/js/dashboard/dashboard-1.js') ?>"></script>

</body>

</html>