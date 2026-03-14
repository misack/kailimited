$(function(){
    $('.popup-btn').click(function(){
        $('.modal-content').html($('loadingGif').html());
        $.ajax({
            url: $(this).attr('id'),
            success: function(data){
                $('.modal-content').html(data);
            }
            
        });
    });
});