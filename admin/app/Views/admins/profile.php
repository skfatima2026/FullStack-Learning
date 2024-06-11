<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Profile</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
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



                <div class="col-lg-12">


                    <div class="card alert">
                        <div class="card-header">
                            <h4>Siddhatva Admin</h4>
                            <a class="btn btn-success btn-flat m-b-10 m-l-5"
                                style="float:right;margin-right:15px!important"
                                href="<?= ADMIN_PATH ?>/editprofile">Update
                                Profile</a>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-xs-12">

                                <table class="table table-borderless table-sm table-responsive custom-table">
                                    <tbody>
                                        <tr>
                                            <td>Name :</td>
                                            <td class="text-right">
                                                <?= $admin["admin_name"] ?></td>
                                        </tr>

                                        <tr>
                                            <td>Email :</td>
                                            <td class="text-right">
                                                <?= $admin["admin_email"] ?></td>
                                        </tr>
                                        <tr>
                                            <td>Contact :</td>
                                            <td class="text-right">
                                                <?= $admin["admin_contact"] ?></td>
                                        </tr>



                                    </tbody>
                                </table>
                                <a href="<?= DASHBOARD_PATH ?>"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
                            </div>
                        </div>

                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                </div>
            </div>


        </div><!-- /# main content -->
    </div><!-- /# container-fluid -->
</div><!-- /# main -->
</div><!-- /# content wrap -->

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>