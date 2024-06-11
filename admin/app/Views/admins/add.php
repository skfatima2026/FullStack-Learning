<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head><style>
 
</style>
</head>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Add Admin</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= DASHBOARD_PATH ?>">Dashboard</a></li>
                                <li><a href="<?= ADMIN_PATH ?>">Admins List</a></li>
                                <!--	<li class="active">Data Table</li>-->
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
                                <h4>Admin</h4>

                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= ADMIN_PATH ?>/add" method="post"
                                        accept-charset="utf-8" enctype="multipart/form-data" id="addpackaging">

                                        
                                        <div class="col-md-8">
                                                <div class="form-group" >
                                                    
                                                    <label class="col-sm-4 control-label">Name :</label>
                                                    <div class="col-sm-8">
                                                        <input id="admin_name" pattern="[a-zA-Z]*" maxlength="32" class="form-control required"
                                                            type="text" name="admin_name"
                                                            placeholder="Enter Admin Name" required>

                                                    </div>
                                                </div>
                                            </div>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                
                                                    <label class="col-sm-4 control-label"> Email :</label>
                                                    <div class="col-sm-8">
                                                        <input  id="admin_email" class="form-control required"
                                                            type="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" name="admin_email" placeholder="Enter Email"
                                                            required>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Contact :</label>
                                                    <div class="col-sm-8">
                                                        <input id="admin_contact" class="form-control required"
                                                            type="tel"  pattern="[7-9]{1}[0-9]{9}" name="admin_contact" placeholder="Enter Contact"
                                                            required>

                                                    </div>
                                                </div>
                                            </div>

                                           
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Password :</label>
                                                    <div class="col-sm-8">
                                                        <input id="admin_password" class="form-control required"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at 
                                                        least one number and one uppercase and lowercase letter, and at least 8 or more characters"
                                                            type="password" name="admin_password"
                                                            placeholder="Enter Password" required>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="col-sm-offset-2 col-sm-10">
                                                        <button type="submit"
                                                            class="btn btn-lg btn-primary">Add</button>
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

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>