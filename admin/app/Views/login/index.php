<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login</title>

    <!-- ================= Favicon ================== -->
    <!-- Standard -->
    <link rel="shortcut icon" href="http://placehold.it/64.png/000/fff">
    <!-- Retina iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="144x144" href="http://placehold.it/144.png/000/fff">
    <!-- Retina iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="114x114" href="http://placehold.it/114.png/000/fff">
    <!-- Standard iPad Touch Icon-->
    <link rel="apple-touch-icon" sizes="72x72" href="http://placehold.it/72.png/000/fff">
    <!-- Standard iPhone Touch Icon-->
    <link rel="apple-touch-icon" sizes="57x57" href="http://placehold.it/57.png/000/fff">

    <!-- Styles -->
    <link href="<?php echo ASSETSPATH; ?>css\lib\font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\themify-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\lib\unix.css" rel="stylesheet">
    <link href="<?php echo ASSETSPATH; ?>css\style1.css" rel="stylesheet">

</head>

<body>

    <div class="unix-login">
        <div class="container">
            <div class="row  justify-content-md-center">
                <div class="col-lg-6 align-self-center">
                    <div class="login-content">
                        <div class="login-logo">
                            <?php /*<a href="javascript:void(0)"><span><?= $this->settings->project_name ?></span></a>*/?>
                        </div>
                        <div class="login-form shadow">
                            <h4>Administrator Login</h4>



                            <?php if (isset($error_message) && $error_message != '') {  ?>

                            <div class="alert alert-danger alert-dismissable">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Error!</strong>
                                <?php echo isset($error_message) ? $error_message : $this->session->flashdata('invalid'); ?>
                            </div>

                            <?php } ?>

                            <form accept-charset="utf-8" method="post" action="<?= LOGIN_PATH; ?>" id="LoginForm">

                                <div class="form-group">
                                    <label>Email address</label>
                                    <input type="email" class="form-control required" name="useremail" id="useremail"
                                        placeholder="Email" value="" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control required" name="password" id="password"
                                        placeholder="Password" value="" required>

                                </div>

                                <button type="submit" class="btn btn-primary btn-flat m-b-30 m-t-30">Sign in</button>

                            </form> <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>