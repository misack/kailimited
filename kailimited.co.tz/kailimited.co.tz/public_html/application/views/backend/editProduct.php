<div class="modal-content">
    <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h4 class="modal-title" id="myModalLabel">Edit Product Details</h4>
    </div> 
      <?php foreach($query as $row):?>
     <form role="form" action="<?php echo base_url();?>backend/updateProduct/<?php echo $row->id;?>" method="post" enctype="multipart/form-data">
    <div class="form-group">
     <label style="margin-left: 3%;">Change Image</label>
     <input style="margin-left: 3%;" type="file" name="filename"/>
     </div>
      
     <div class="form-group">
     <label style="margin-left: 3%;">Title</label>
     <input class="form-control" style="width: 60%; margin-left: 3%;" name="title" value="<?php echo $row->title;?>"/>
     </div> 
     
     <div class="form-group">
     <label style="margin-left: 3%;">Model</label>
     <input class="form-control" style="width: 60%; margin-left: 3%;" name="model" value="<?php echo $row->model;?>"/>
     </div>
     
     <div class="form-group">
     <label style="margin-left: 3%;">Machine Category</label>
     <select style="width: 60%; margin-left: 3%;" class="form-control" name="category">
         <option value="domestic">Domestic Machine</option>
         <option value="industry">Industrial Machine</option>
         <option value="other">Other Tailoring Equipment and Tools</option>
     </select>
     </div>
     <div class="form-group">
     <label style="margin-left: 3%;">LoT No.</label>
     <input class="form-control" style="width: 60%; margin-left: 3%;" name="lotNo" value="<?php echo $row->lotNo;?>"/>
     </div>   
     <div class="form-group">
     <label style="margin-left: 3%;">Specifications of the machine</label>
     <input class="form-control" style="width: 60%; margin-left: 4%; margin-bottom: 1%;" name="specification1" value="<?php echo $row->specification1;?>"/>
     <input class="form-control" style="width: 60%; margin-left: 4%; margin-bottom: 1%;" name="specification2" value="<?php echo $row->specification2;?>"/>
     <input class="form-control" style="width: 60%; margin-left: 4%; margin-bottom: 1%;" name="specification3" value="<?php echo $row->specification3;?>"/>
     <input class="form-control" style="width: 60%; margin-left: 4%; margin-bottom: 1%;" name="specification4" value="<?php echo $row->specification4;?>"/>
     <input class="form-control" style="width: 60%; margin-left: 4%;" name="specification5" value="<?php echo $row->specification5;?>"/>
     </div> 
                
     <?php endforeach;?>
     <div class="modal-footer">
     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
     <!--<button type="button" class="btn btn-primary">Save changes</button>-->
     <input type="submit" class="btn btn-primary" value="Save changes"/>
     </form>
     </div>
 </div>   