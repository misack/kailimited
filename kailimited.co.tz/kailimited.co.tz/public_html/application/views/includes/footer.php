<footer>
    <div class="f_info">
      <div class="container_12">
        <div class="grid_6">
          <p class="copyright">&copy; KAI Limited, <?php echo date('Y');?> | Designed by <a href="http://treadstoneconsult.com/" target="_blank">Treadstone Consult Ltd</a></p>
        </div><!-- .grid_6 -->
        <nav>
        <div class="grid_6">
            <h6>follow us on socal media</h6>
            <div class="div-social-icons">
          <ul class="social-icons">
            <li><a href="https://www.instagram.com/kailimitedtz/"><img src='../../../assets/images/instagram.png'/></a></li>
            <!-- <li><a href="https://www.twiter.com/kailimited/"><img src='../../../assets/images/twitter.png'/></a></li> -->
            <li><a href="https://www.facebook.com/kailimitedtz/"><img src='../../../assets/images/facebook.png'/></a></li>
          </ul><!-- .soc -->
          </div>
        </div></nav><!-- .grid_6 -->

        <div class="clear"></div>
      </div><!-- .container_12 -->
    </div><!-- .f_info -->
  </footer>

</body>
</html>

<script>
/* when document is ready */
  $(function(){
     /*initiate the plugin */
    $("div.holder").jPages({
        containerID  : "itemContainer",
        perPage      : 9,
        startPage    : 1,
        startRange   : 1,
        midRange     : 5,
        endRange     : 1
    });
});

/*map*/
      function initialize() {
        var map_canvas = document.getElementById('contact-map');
        var myLatlng = new google.maps.LatLng(-6.821553, 39.283601);
        var map_options = {
          center: myLatlng,
          zoom: 17,
          mapTypeId: google.maps.MapTypeId.ROADMAP
        }
        var map = new google.maps.Map(map_canvas, map_options);
        var marker = new google.maps.Marker({
            position: myLatlng,
            map: map,
            title: 'KAI LIMITED'
        });
         var infowindow = new google.maps.InfoWindow({
         content: '<h3>KAI LIMITED</h3><p>The <span style="color:red; font-size:17px;">Biggest Sewing Machine</span> Distributor in Tanzania</P>'
         }); 
google.maps.event.addListener(marker, "click", function(){infowindow.open(map,marker);});infowindow.open(map,marker);}google.maps.event.addDomListener(window, 'load', initialize);
</script>  

