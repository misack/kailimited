  <div class="clear"></div>
  
  <section id="main" style="margin-top: -15px;">
    <div class="container_12">      
       <div id="content" class="grid_12">
	      <h1 class="page_title">All Products</h1>
	      <div class="grid_product">
          
          <ul id="itemContainer" style="padding: 0 0 0 0;">
          <?php foreach($result as $row):?>
		     <div class="grid_4 product" style="height: 395px;">
             <li>
			    <div class="prev">
				   <img src="<?php echo base_url();?>assets/<?php echo $row->image; ?>" alt="" title="" />
			    </div><!-- .prev -->
			    <h3 class="title" style="color: red; font-size: 14px;"><?php echo $row->title.'<br/>';?></h3> 
                <ul>  
                <?php if($row->specification1 != '')
                {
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
                }?> 
                </ul>            
                 <span class="lot">Lot No.<span style="color: #444; font-family:Segoeui,Arial,Verdana,serif"><?php echo $row->lotNo; ?></span></span>
		     </div><!-- .grid_4 -->
        </li>
        <?php endforeach;?>
	    </ul>
	      <div class="clear"></div>
	      </div><!-- .grid_product -->
	      
	      <div class="clear"></div>
	      
	      <div class="pagination">
            <div class="holder"></div>          
       </div> <!--#content -->
       
       
      <div class="clear"></div>
      
    </div><!-- .container_12 -->
  </section><!-- #main -->
  
  <div class="clear"></div>