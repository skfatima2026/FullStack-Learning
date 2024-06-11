<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Edit Support Staff</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= DASHBOARD_PATH ?>">Dashboard</a></li>
                                <li><a href="<?= SUPPORT_PATH ?>">Support Staff List</a></li>
                                <li><a href="<?= SUPPORT_PATH ?>/add">Add </a></li>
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
                                <h4>Customer Enquiry</h4>

                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?=SUPPORT_PATH?>/edit/<?=$results["id"]; ?>"
                                        method="post" accept-charset="utf-8" id="editsubcategory">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Name :</label>
                                                    <div class="col-sm-8">
                                                        <input id="contactus_name" class="form-control required" type="text"
                                                            name="contactus_name" placeholder="Enter Name"
                                                            value="<?= $results["contactus_name"] ?>"
                                                            pattern="[a-zA-Z]{1,100}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Email:</label>
                                                    <div class="col-sm-8">
                                                        <input id="staff_email" class="form-control required"
                                                            type="email" name="contactus_email"
                                                            placeholder="Enter  Email"
                                                            value="<?= $results["contactus_email"] ?>" required>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Contact:</label>
                                                    <div class="col-sm-8">
                                                        <input id="contactus_phone" class="form-control required"
                                                            type="text" name="contactus_phone"
                                                            placeholder="Enter  Contact"
                                                            value="<?= $results["contactus_phone"] ?>" pattern="[0-9]{10}"
                                                            required>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Title:</label>
                                                    <div class="col-sm-8">
                                                        <input id="title" class="form-control required"
                                                            type="text" name="title"
                                                            placeholder="Enter title"
                                                            value="<?= $results["title"] ?>" 
                                                            required>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Message:</label>
                                                    <div class="col-sm-8">
                                                        <input id="title" class="form-control required"
                                                            type="text" name="title"
                                                            placeholder="Enter message"
                                                            value="<?= $results["message"] ?>" 
                                                            required>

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

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>ss