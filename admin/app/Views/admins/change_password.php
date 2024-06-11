<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Change Password Admin</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= DASHBOARD_PATH ?>">Dashboard</a></li>
                                <li><a href="<?= ADMIN_PATH ?>">Admins List</a></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-content">
                <?php if (isset($success_message) && $success_message != '') {  ?>

                <div class="alert alert-info alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Success!</strong>
                    <?php echo isset($success_message) ? $success_message : $this->session->flashdata('invalid'); ?>
                </div>

                <?php  } ?>

                <?php if (isset($error_message) && $error_message != '') {  ?>

                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Error!</strong>
                    <?php echo isset($error_message) ? $error_message : $this->session->flashdata('invalid'); ?>
                </div>

                <?php } ?>

                <!-- Write Content here -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card alert">
                            <div class="card-header">
                                <!-- <h4>Change Password</h4> -->

                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= ADMIN_PATH ?>/change_password"
                                        method="post" accept-charset="utf-8" enctype="multipart/form-data">

                                        <div class="row">



                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> New Password :</label>
                                                    <div class="col-sm-8">
                                                        <input id="newpassword" class="form-control required"
                                                            type="password" name="newpassword"
                                                            placeholder="Enter Password">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Confirm Password :</label>
                                                    <div class="col-sm-8">
                                                        <input id="confirmpassword" class="form-control required"
                                                            type="password" name="confirmpassword"
                                                            placeholder="Enter Confirm Password">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group text-right">

                                                    <input type="checkbox" onclick="myFunction()"> Show Password
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="col-sm-offset-2 col-sm-10">
                                                        <button type="submit" class="btn btn-lg btn-primary">Change
                                                            Password</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->

            </div><!-- /# main content -->
        </div><!-- /# container-fluid -->
    </div><!-- /# main -->
</div><!-- /# content wrap -->

<?php include(INCLUDE_PATH . '/footer.php'); ?>
<script>
function myFunction() {
    var x = document.getElementById("newpassword");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
    var x = document.getElementById("confirmpassword");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>
<?php include(INCLUDE_PATH . '/close.php'); ?>