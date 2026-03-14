<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
<h4 class="modal-title" id="myModalLabel">Confirm Delete</h4>
</div> 
<?php echo $message;?>
<div class="modal-footer">
<a class="btn btn-default confirm-delete" data-dismiss="modal" id="<?php echo site_url("backend/confirmDelete/".$id); ?>">Yes</a>
</div>
<script>
$('.confirm-delete').click(function(){
   $.ajax({
    url: $(this).attr('id'),
    success: function(response){
       if(response == 1){
        alert('SUCCESS \n PRODUCT IS DELETED');
        document.location.reload(); 
       }else{
        alert('ERROR \n FAILED TO DELETE PRODUCT');
       }
    }
   });  
});
</script>