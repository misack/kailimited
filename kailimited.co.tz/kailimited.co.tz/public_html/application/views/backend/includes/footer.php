<script>
$(function(){
    $('.popup-btn').click(function(){
        $('.modal-content').html($('#loadingGif').html());
        $.ajax({
            url: $(this).attr('id'),
            success: function(data){
                $('.modal-content').html(data);
            }
            
        });
    });
  $('.popup-modal').click(function(){
        $('.modal-content').html($('#loadingGif').html());
        $.ajax({
            url: $(this).attr('id'),
            success: function(data){
                $('.modal-content').html(data);
            }
            
        });
    });

  $('.popup-deletebtn').click(function(){
        $('.modal-content').html($('#loadingGif').html());
        $.ajax({
           url: $(this).attr('id'),
           success: function(data){
            $('.modal-content').html(data);
           } 
        });          
    });
});


</script>
  <div id="loadingGif" style="display: none;">
  <div align="center"><img src="<?php echo base_url();?>assets/backend/img/ajax-loader.gif"/><p>Loading...</p></div>
  </div>
  
  
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
                                             
           </div>
           <!-- /.modal-content -->
       </div>
                                    
    </div>  <!-- /.modal-dialog --> 
   
   <div class="modal fade" id="addEnumerator_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
                                             
           </div>
           <!-- /.modal-content -->
       </div>
                                    
    </div>  <!-- /.modal-dialog -->   

   <div class="modal fade" id="confirm_delete_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
                                            
           </div>
           <!-- /.modal-content -->
       </div>
                                    
    </div>  <!-- /.modal-dialog -->  
    </body>

</html>



        <!-- Page-Level Demo Scripts - Tables - Use for reference -->
        <script>
            $(document).ready(function() {
                $('#dataTables-example').dataTable();
            });
        </script>