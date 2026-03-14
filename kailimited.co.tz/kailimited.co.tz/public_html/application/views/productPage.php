
  <div id="block_nav_primary">
    <div class="container_12">
      <div class="grid_12">
      </div>
      </div>
      </div>
  <section id="main">
    <div class="container_12">
       <div id="content" class="grid_9" style="width: 980px;">
       <?php foreach ($result as $row):?>
	      <h1 class="page_title"><?php echo $row->title;?></h1>

		<div class="product_page">
			<div class="grid_4 img_slid" id="products">
				<img class="sale" src="<?php echo base_url();?>assets/images/sale.png" alt="Sale"/>
				<div class="preview slides_container">
					<div class="prev_bg">
						<a class="jqzoom" rel="gal1" href="<?php echo base_url().'assets/'.$row->image;?>">
							<img src="<?php echo base_url().'assets/'.$row->image;?>"  style="width: 100%" title="" alt=""/>
						</a>
					</div>
				</div><!-- .prev -->

				<!--ul class="pagination clearfix" id="thumblist">
					<li><a class="zoomThumbActive" href='javascript:void(0);' rel="{gallery: 'gal1', smallimage: './images/produkt_slid.png',largeimage: './images/produkt_slid.png'}"><img src='images/produkt_slid.png' alt=""></a></li>
					<li><a href='javascript:void(0);' rel="{gallery: 'gal1', smallimage: './images/produkt_slid1.png',largeimage: './images/produkt_slid1.png'}"><img src='images/produkt_slid1.png' alt=""></a></li>
					<li><a href='javascript:void(0);' rel="{gallery: 'gal1', smallimage: './images/produkt_slid2.png',largeimage: './images/produkt_slid2.png'}"><img src='images/produkt_slid2.png' alt=""></a></li>
					<li><a href='javascript:void(0);' rel="{gallery: 'gal1', smallimage: './images/produkt_slid3.png',largeimage: './images/produkt_slid3.png'}"><img src='images/produkt_slid3.png' alt=""></a></li>
					<li><a href='javascript:void(0);' rel="{gallery: 'gal1', smallimage: './images/produkt_slid4.png',largeimage: './images/produkt_slid4.png'}"><img src='images/produkt_slid4.png' alt=""></a></li>
				</ul-->

				<!--<div class="next_prev">
					<a id="img_prev" class="arows" href="#"><span>Prev</span></a>
					<a id="img_next" class="arows" href="#"><span>Next</span></a>
				</div> . -->
			</div><!-- .grid_4 -->

			<div class="grid_5">
				<div class="entry_content">
					<!--div class="review">
						<a class="plus" href="#"></a>
						<a class="plus" href="#"></a>
						<a class="plus" href="#"></a>
						<a href="#"></a>
						<a href="#"></a>
						<span>1 REVIEW(S)</span>
						<a class="add_review" href="#">ADD YOUR REVIEW</a>
					</div-->
					<p><?php echo $row->description;?></p>
					<div class="ava_price">
						<div class="availability_sku">
							<div class="sku">
								MODEL: <span><?php echo $row->model;?></span>
							</div>
						</div><!-- .availability_sku -->

						<div class="price">
							<div class="price_new">$550.00</div>
						</div><!-- .price -->
					</div><!-- .ava_price -->

					<!-- <div class="block_cart">
						<div class="obn_like">
							<div class="obn"><a href="#" class="obn">Add to Compare</a></div>
							<div class="like"><a href="#" class="like">Add to Wishlist</a></div>
						</div>

						<div class="cart">
							<a href="#" class="bay">Add to Cart</a>
							<input type="text" name="" class="number" value="1" />
							<span>Quantity:</span>
						</div>
						<div class="clear"></div>
					</div>.block_cart -->
				</div><!-- .entry_content -->

			</div><!-- .grid_5 -->

			<div class="clear"></div>

			<div class="grid_10" >
				<div id="wrapper_tab" class="tab1">
					<a href="#" class="tab1 tab_link">Specification</a>

					<div class="clear"></div>

					<div class="tab1 tab_body">
						<ul>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
						</ul>
				<div class="clear"></div>
					</div><!-- .tab1 .tab_body -->
					<div class="clear"></div>
			  </div><!-- wrapper body -->
              <?php endforeach;?>
				<div class="clear"></div>
			</div><!-- .grid_9 -->

			<div class="clear"></div>

			<!--<div class="related">
				<div class="c_header">
					<div class="grid_7">
						<h2>Related Products</h2>
					</div>

					<div class="grid_2">
						<a id="next_c1" class="next arows" href="#"><span>Next</span></a>
						<a id="prev_c1" class="prev arows" href="#"><span>Prev</span></a>
					</div>
				</div>

				<div class="list_carousel">

				<ul id="list_product" class="list_product">
					<li class="">
						<div class="grid_3 product">
							<img class="sale" src="images/sale.png" alt="Sale"/>
							<div class="prev">
								<a href="/product_page.html"><img src="images/product_1.png" alt="" title="" /></a>
							</div>
							<h3 class="title">Febreze Air Effects New Zealand Springs</h3>
							<div class="cart">
								<div class="price">
									<div class="vert">
										<div class="price_new">$550.00</div>
										<div class="price_old">$725.00</div>
									</div>
								</div>
								<a href="#" class="obn"></a>
								<a href="#" class="like"></a>
								<a href="#" class="bay"></a>
							</div>
						</div>
					</li>

					<li class="">
						<div class="grid_3 product">
							<div class="prev">
								<a href="/product_page.html"><img src="images/product_2.png" alt="" title="" /></a>
							</div>
							<h3 class="title">Febreze Air Effects New Zealand Springs</h3>
							<div class="cart">
								<div class="price">
									<div class="vert">
										<div class="price_new">$550.00</div>
										<div class="price_old">$725.00</div>
									</div>
								</div>
								<a href="#" class="obn"></a>
								<a href="#" class="like"></a>
								<a href="#" class="bay"></a>
							</div>
						</div>
					</li>

					<li class="">
						<div class="grid_3 product">
							<div class="prev">
								<a href="/product_page.html"><img src="images/product_3.png" alt="" title="" /></a>
							</div>
							<h3 class="title">Febreze Air Effects New Zealand Springs</h3>
							<div class="cart">
								<div class="price">
									<div class="vert">
										<div class="price_new">$550.00</div>
										<div class="price_old">$725.00</div>
									</div>
								</div>
								<a href="#" class="obn"></a>
								<a href="#" class="like"></a>
								<a href="#" class="bay"></a>
							</div>
						</div>
					</li>

					<li class="">
						<div class="grid_3 product">
							<div class="prev">
								<a href="/product_page.html"><img src="images/product_4.png" alt="" title="" /></a>
							</div>
							<h3 class="title">Febreze Air Effects New Zealand Springs</h3>
							<div class="cart">
								<div class="price">
									<div class="vert">
										<div class="price_new">$550.00</div>
										<div class="price_old">$725.00</div>
									</div>
								</div>
								<a href="#" class="obn"></a>
								<a href="#" class="like"></a>
								<a href="#" class="bay"></a>
							</div>
						</div>
					</li>
			        </ul>
				</div>
			</div> .carousel -->
		</div><!-- .product_page -->
		<div class="clear"></div>

       </div><!-- #content -->
       
       <!-- <div id="sidebar" class="grid_3">
	      <aside id="categories_nav">
		     <h3>Categories</h3>

		     <nav class="left_menu">
			    <ul>
				   <li><a href="#">Solids <span>(21)</span></a></li>
				   <li><a href="#">Liquids <span> (27)</span></a></li>
				   <li><a href="#">Spray <span>(33)</span></a></li>
				   <li><a href="#">Electric <span>(17)</span></a></li>
				   <li><a href="#">For Cars <span>(23)</span></a></li>
				   <li><a href="#">For Room <span>(7)</span></a></li>
				   <li class="last"><a href="#">Other <span>(135)</span></a></li>
			    </ul>
		     </nav>
	      </aside>

	      <aside id="specials" class="specials">
		     <h3>Specials</h3>

		     <ul>
			    <li>
				   <div class="prev">
					  <a href="#"><img src="images/special1.png" alt="" title="" /></a>
				   </div>

				   <div class="cont">
					  <a href="#">Honeysuckle Flameless Luminary Refill</a>
					  <div class="prise"><span class="old">$177.00</span>$75.00</div>
				   </div>
			    </li>

			    <li>
				   <div class="prev">
					  <a href="#"><img src="images/special2.png" alt="" title="" /></a>
				   </div>

				   <div class="cont">
					  <a href="#">Honeysuckle Flameless Luminary Refill</a>
					  <div class="prise"><span class="old">$177.00</span>$75.00</div>
				   </div>
			    </li>
		     </ul>
	      </aside>
	      <aside id="newsletter_signup">
		     <h3>Newsletter Signup</h3>
		     <p>Phasellus vel ultricies felis. Duis
		     rhoncus risus eu urna pretium.</p>

		     <form class="newsletter">
			    <input type="email" name="newsletter" class="your_email" value="" placeholder="Enter your email address..."/>
			    <input type="submit" id="submit" value="Subscribe" />
		     </form>
	      </aside>

	      <aside id="banners">
		<a id="ban_next" class="next arows" href="#"><span>Next</span></a>
		<a id="ban_prev" class="prev arows" href="#"><span>Prev</span></a>

		<h3>Banners</h3>

		<div class="list_carousel">
			<ul id="list_banners">
				<li class="banner"><a href="#">
					<div class="prev">
						<img src="images/banner.png" alt="" title="" />
					</div>

					<h2>New smells</h2>

					<p>in the next series</p>
 			        </a></li>

				<li class="banner"><a href="#">
					<div class="prev">
						<img src="images/banner.png" alt="" title="" />
					</div>
					<h2>New smells</h2>

					<p>in the next series</p>
 			        </a></li>

				<li class="banner"><a href="#">
					<div class="prev">
						<img src="images/banner.png" alt="" title="" />
					</div>
					<h2>New smells</h2>

					<p>in the next series</p>
 			        </a></li>

			</ul>
		</div>
	      </aside>

	      <aside id="tags">
		     <h3>Tags</h3>
		     <a class="t1" href="">california</a>
		     <a class="t2" href="">canada</a>
		     <a class="t3" href="">canon</a>
		     <a class="t4" href="">cat</a>
		     <a class="t5" href="">chicago</a>
		     <a class="t6" href="">christmas</a>
		     <a class="t7" href="">mars</a>
		     <a class="t8" href="">church</a>
		     <a class="t9" href="">city</a>
		     <a class="t10" href="">clouds</a>
		     <a class="t11" href="">color</a>
		     <a class="t12" href="">concert</a>
		     <a class="t13" href="">dance</a>
		     <a class="t14" href="">day</a>
		     <a class="t15" href="">dog</a>
		     <a class="t16" href="">england</a>
		     <a class="t17" href="">europe</a>
	      </aside>
       </div>.sidebar -->

      <div class="clear"></div>

    </div><!-- .container_12 -->
  </section><!-- #main -->
  
    <div class="clear"></div>