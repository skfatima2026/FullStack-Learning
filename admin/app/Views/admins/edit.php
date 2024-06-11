<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Edit Admin Details</h1>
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

                    <div class="alert alert-info alert-dismissable">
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
                                <!-- <h4>Edit Admin Details</h4> -->

                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= ADMIN_PATH ?>/edit/<?= $results["id"]; ?>" method="post" accept-charset="utf-8" id="editPackagingteam">

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">Contact :</label>
                                                <div class="col-sm-9">
                                                    <input id="admin_contact" pattern="[0-9]{10}" class="form-control required" type="tel" name="admin_contact" placeholder="Enter Contact" value="<?= $results["admin_contact"]; ?>">
                                                    <div class="error-message" style="display: none; color: red;">Invalid contact number (10 digits required).</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">Email :</label>
                                                <div class="col-sm-9">
                                                <input id="admin_email" pattern="^[^\s@]+@[^\s@]+\.[^\s@]{2,}$" class="form-control required" type="email" name="admin_email" placeholder="Enter Email" value="<?= $results["admin_email"]; ?>" required>
                                                    <div class="error-email" style="display: none; color: red;">Invalid Email</div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn btn-lg btn-primary">Update</button>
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
<script>
    document.getElementById('admin_contact').addEventListener('input', function() {
        var errorMessage = document.querySelector('.error-message');
        if (!this.validity.valid) {
            errorMessage.style.display = 'block';
        } else {
            errorMessage.style.display = 'none';
        }
    });
</script>
<script>
    document.getElementById('admin_email').addEventListener('input', function() {
    var errorEmail = document.querySelector('.error-email');
    if (!this.validity.valid) {
        errorEmail.style.display = 'block';
    } else {
        errorEmail.style.display = 'none';
    }
});
 </script>
<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>