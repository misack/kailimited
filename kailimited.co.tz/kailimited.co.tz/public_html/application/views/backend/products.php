   
        <?php echo $message;?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-14">
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <div class="col-lg-13">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Product Records
                            </div>
                             <a data-toggle="modal" data-target="#addEnumerator_Modal" class="popup-modal" style="cursor: pointer; padding-left: 16px;" id="<?php echo base_url();?>backend/addProduct">Add Product</a>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>ProductID</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Model</th>
                                                <th>Category</th>
                                                <th>Lot No.</th>
                                                <th>Specifications</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php foreach($result as $row):?>
                                            <tr class="odd gradeX">
                                                <td><?php echo $row->id;?></td>
                                                <td><img src="<?php echo base_url();?>assets/<?php echo $row->image; ?>"/></td>
                                                <td><?php echo $row->title;?></td>
                                                <td><?php echo $row->model;?></td>
                                                <td><?php echo $row->category;?></td>
                                                <td><?php echo $row->lotNo;?></td>
                                                <td><ul><?php if($row->specification1 != ''){
                                                    echo '<li>'.$row->specification1.'</li>';
                                                }
                                                if($row->specification2 != ''){
                                                    echo '<li>'.$row->specification2.'</li>';
                                                }
                                                if($row->specification3 != ''){
                                                    echo '<li>'.$row->specification3.'</li>';
                                                }
                                                if($row->specification4 != ''){
                                                    echo '<li>'.$row->specification4.'</li>';
                                                }
                                                if($row->specification5 != ''){
                                                    echo '<li>'.$row->specification5.'</li>';
                                                }?></ul></td>
                                                <td><a class="popup-btn" style="cursor: pointer;" data-toggle="modal" data-target="#myModal" id="<?php echo site_url("backend/editProduct/".$row->id);?>"><i class="fa fa-pencil-square-o"></i></a> 
                                                <a class="popup-deletebtn" data-toggle="modal" data-target="#confirm_delete_Modal" style="cursor: pointer;" id="<?php echo site_url("backend/deleteProduct/".$row->id);?>"><i class="fa fa-trash-o"></i></a></td>
                                            </tr>
                                           <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            
        <!-- Core Scripts - Include with every page -->
        <script src="<?php echo base_url();?>assets/backend/js/jquery-1.10.2.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/plugins/metisMenu/jquery.metisMenu.js"></script>

        <!-- Page-Level Plugin Scripts - Tables -->
        <script src="<?php echo base_url();?>assets/backend/js/plugins/dataTables/jquery.dataTables.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/plugins/dataTables/dataTables.bootstrap.js"></script>

        <!-- Mint Admin Scripts - Include with every page -->
        <script src="<?php echo base_url();?>assets/backend/js/mint-admin.js"></script>

       