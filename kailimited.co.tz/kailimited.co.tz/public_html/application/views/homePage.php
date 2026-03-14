<div class="clear"></div>


      <div id="content_bottom">
        <div class="grid_4">
          <div class="bottom_block about_as" style="height: 400px;">
            <h3>About Us</h3>
            <p>The business was founded in 1983 as K.Agency International Limited, dealing in importation and distribution of several household items. </p>
            <p>In 2000 the business name was changed to KAI Limited, and during the time it was one the leading companies in importation and wholeselling of seweing machines. </p>
            <p>In 2006 KAI Limited decided to devote itself to the importation and distribution(Wholesale/Retail) of sewing machines, and all other Tailoring Equipment and Tools regional wide (Tanzania, Kenya, Uganda, Burundi, Rwanda, Congo, Zambia, Malawi, Comoros, etc.)</p>
          </div><!-- .about_as -->
        </div><!-- .grid_4 -->

        <div class="grid_4">
          <div class="bottom_block news" style="height: 400px;">
            <h3>Contact Us</h3>
            <ul class="f_contact">
              <li>Dodoma House, Plot No. 259/154,<br/>Uhuru Street, Near Clock Tower,<br/> P.O. Box 935 Dar es Salaam, Tanzania</li>

              <li>+255 22 2113878</li>
              <br/>
                <ul class="f_evelope">
            <h4 style="font-size: 15px;margin-bottom: -1.4em;color: #444;">Email Address:<br/>
			</h4><p>sales@kailimited.co.tz <br> info@kailimited.co.tz</p>
            
            </ul>
          </div><!-- .news -->
        </div><!-- .grid_4 -->

        <div class="grid_4">
        <div class="bottom_block news" style="height: 400px;">
        
            <h3>Enquiry</h3>
            <form class="registed" action="<?php echo site_url('site/sendInquiry');?>" method="post">
				<div class="email">
					<input type="text" name="company" placeholder="Name / Company Name" value="" style="margin: 5px 0 2px 0;"/>
                    <?php echo '<div style="color:red;">'.form_error('company').'</div>'; ?>
				</div><!-- .email -->

				<div class="email">
					<input type="text" name="contactNo" placeholder="Mobile Number" value="" style="margin: 5px 0 2px 0;"/>
                    <?php if(isset($error)){echo '<div style="color:red;">'.$error_message.'</div>'; }?>
				</div><!-- .email -->
                
  				<div class="email">
					<input type="text" name="email" placeholder="Email Address" value="" style="margin: 5px 0 2px 0;"/>
                    <?php echo '<div style="color:red;">'.form_error('email').'</div>'; ?>
				</div><!-- .email -->   
                           
				<div class="email">
					<textarea  name="description" placeholder="Description" style="width: 255px; margin: 5px 0 2px 0;"></textarea>
                    <?php echo '<div style="color:red;">'.form_error('description').'</div>'; ?>
				</div><!-- .email -->
				
				<div class="submit">										
					<input type="submit" value="SUBMIT"/>
				</div><!-- .submit -->
	    </form>
          </div><!-- .newsletter -->
        </div><!-- .grid_4 -->

        <div class="clear"></div>
      </div><!-- #content_bottom -->
      <div class="clear"></div>

    </div><!-- .container_12 -->
  </section><!-- #main -->

  <div class="clear"></div>
  

 <?php echo $message; //display javascript alert message?>