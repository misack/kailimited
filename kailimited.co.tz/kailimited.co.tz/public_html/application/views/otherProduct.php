  <div class="clear"></div>
  
  <section id="main" style="margin-top: -15px;">
    <div class="container_12">      
       <div id="content" class="grid_12">
	      <h1 class="page_title">Other Tailoring Equipments and Tools</h1>
	      <div class="grid_product">
          
          <ul id="itemContainer" style="padding: 0 0 0 0;">
          <?php foreach($result as $row):?>
		     <div class="grid_4 product" style="height: 395px;">
             <li>
			    <div class="prev">
				   <img src="<?php echo base_url();?>assets/<?php echo $row->image; ?>" alt="" title="" />
			    </div><!-- .prev -->
			    <h3 class="title" style="color: red; font-size: 14px;"><?php echo $row->title;?></h3> 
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
		     </div><!-- .grid_3 -->
        </li>
        <?php endforeach;?>
	    </ul>
	      <div class="clear"></div>
	      </div><!-- .grid_product -->
	      
	      <div class="clear"></div>
	      
	      <div class="pagination">
            <div class="holder"></div>          
		     <!--ul>
			    <li class="prev"><span>&#8592;</span></li>
			    <li class="curent"><a href="#">1</a></li>
			    <li><a href="#">2</a></li>
			    <li><a href="#">3</a></li>
			    <li><a href="#">4</a></li>
			    <li><a href="#">5</a></li>
			    <li><span>...</span></li>
			    <li><a href="#">100</a></li>
			    <li class="next"><a href="#">&#8594;</a></li>
		     </ul>
	      </div>
	      <p class="pagination_info">Displaying 1 to 12 (of 100 products)</p-->
       </div> <!--#content -->
       
       
      <div class="clear"></div>
      
    </div><!-- .container_12 -->
  </section><!-- #main -->
  
  <div class="clear"></div>