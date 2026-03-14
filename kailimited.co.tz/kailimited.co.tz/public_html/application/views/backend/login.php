<!DOCTYPE html>
<html>

    <head>

        <title>KAI LIMITED</title>

        

        <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1, maximum-scale=1, user-scalable=no" />
        <link rel="icon" href="<?php echo base_url();?>assets/backend/img/favicon.png" type="image/ico"/>
        <!-- Core CSS - Include with every page -->
        <link href="<?php echo base_url();?>assets/backend/css/bootstrap.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>assets/backend/css/font-awesome.min.css" rel="stylesheet" />

        <!-- Mint Admin CSS - Include with every page -->
        <link href="<?php echo base_url();?>assets/backend/css/mint-admin.css" rel="stylesheet" />

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head>

    <body>

        <div class="container">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Please Login</h3>
                        </div>
                        <div class="panel-body">
                            <div style="color: red; text-align: center;">
                            <?php echo $error;?>
                            </div>
                            <form role="form" action="<?php echo base_url();?>site/validate" method="post" id="loginForm"/>
                                <fieldset>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Username" name="username" autofocus="" />
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Password" name="password" type="password"  />
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input name="remember" type="checkbox" value="Remember Me" />Remember Me
                                        </label>
                                    </div>
                                    <!-- Change this to a button or input when using this as a form -->
                                    <input type="submit" class="btn btn-lg btn-primary btn-block" value="Login"/>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Core Scripts - Include with every page -->
        <script src="<?php echo base_url();?>assets/backend/js/jquery-1.10.2.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/plugins/metisMenu/jquery.metisMenu.js"></script>
        <script src="<?php echo base_url();?>assets/backend/js/jquery.validate.min.js"></script>
        <!-- Mint Admin Scripts - Include with every page -->
        <script src="<?php echo base_url();?>assets/backend/js/mint-admin.js"></script>

    </body>

</html>
<script>
$(function(){
 $('#loginForm').validate({
    rules:{
        username:{
            required: true
        },
        password:{
          required:true  
        }
          },
    messages:{
      username:{
            required: "Please enter username"
        }, 
      password:{
            required: "Please enter password"
        },
        errorPlacement: function(error,element){
            error.insertAfter(element.parent);
        } 
    }
});   
});
</script>
