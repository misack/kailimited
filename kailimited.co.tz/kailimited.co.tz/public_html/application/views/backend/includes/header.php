<!DOCTYPE html>
<html>

    <head>

        <title>KAI LIMITED</title>
        
        

        <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1, maximum-scale=1, user-scalable=no" />

        <meta name="description" content="Mint by Grozav is a flat design approach towards Admin Dashboards. Intuitive, cutting-edge, clean and easy to use and customize, as every Application UI should be. " />

        <link rel="icon" href="<?php echo base_url();?>assets/backend/img/favicon.png" type="image/ico"/>

        <!-- Core CSS - Include with every page -->
        <link href="<?php echo base_url();?>assets/backend/css/bootstrap.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>assets/backend/font-awesome-4.0.3/css/font-awesome.min.css" rel="stylesheet" />

        <!-- Page-Level Plugin CSS - Dashboard -->
        <link href="<?php echo base_url();?>assets/backend/css/plugins/morris/morris-0.4.3.min.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>assets/backend/css/plugins/timeline/timeline.css" rel="stylesheet" />
        
        <!-- Page-Level Plugin CSS - Tables -->
        <link href="<?php echo base_url();?>assets/backend/css/plugins/dataTables/dataTables.bootstrap.css" rel="stylesheet" />        

        <!-- Mint Admin CSS - Include with every page -->
        <link href="<?php echo base_url();?>assets/backend/css/mint-admin.css" rel="stylesheet" />

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head>

    <body>

        <div id="wrapper">

            <nav class="navbar navbar-default navbar-static-top" role="navigation">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <p class="navbar-brand" >ADMIN</p>
                </div>
                <!-- /.navbar-header -->

                <ul class="nav navbar-top-links navbar-right">

                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user  fa-2x fa-fw"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>backend/logout"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                            </li>
                        </ul>
                        <!-- /.dropdown-user -->
                    </li>
                    <!-- /.dropdown -->
                </ul>
                <!-- /.navbar-top-links -->

            </nav>
            <!-- /.navbar-static-top -->
            
            <nav class="navbar-default navbar-static-side" role="navigation">
                <div class="sidebar-collapse">
                    <ul class="nav" id="side-menu">

                        <li>
                            <a href="<?php echo base_url();?>backend/product" <?php if(isset($home_product)) {echo 'class="active"';} ?>><i class="fa fa-th fa-fw fa-3x"></i> Products</a>
                        </li>



                    </ul>
                    <!-- /#side-menu -->
                </div>
                <!-- /.sidebar-collapse -->
            </nav>
            <!-- /.navbar-static-side -->