<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Edit Common Setting</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">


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
                                <h4>Edit Top Services</h4>
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatetopservices" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">
                                        <label>Image Setting</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload Image:</label>
                                                    <div class="col-sm-8">
                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile-3">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile-3">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat" type="text" readonly="readonly" placeholder="Browse Files">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">First Tab:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" name="first_tab_status" id="first_tab_status" class="status_change ct_switch" data-id="<?= $topservices[0]['id'] ?>" value="<?= $topservices[0]['service1_status'] ?>" <?= $topservices[0]['service1_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Tab Second:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" name="second_tab_status" id="second_tab_status" class="status_change ct_switch" data-id="<?= $topservices[0]['id'] ?>" value="<?= $topservices[0]['service2_status'] ?>" <?= $topservices[0]['service2_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Third Tab:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" name="third_tab" id="third_tab" class="status_change ct_switch" data-id="<?= $topservices[0]['id'] ?>" value="<?= $topservices[0]['service3_status'] ?>" <?= $topservices[0]['service3_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="first_tab">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">First Tab Title:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service1_name'] ?>" name="service1_name" placeholder="Enter Service Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">First Sub Title:</label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control required" name="service1_sub_title" placeholder="Enter Sub Title" required><?= htmlspecialchars($topservices[0]['service1_subtitle']) ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="first_tab1">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">First Tab Features:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service1_description'] ?>" name="service1_description" placeholder="Enter Description" required>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row" id="second_tab">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Second Tab Title:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service2_name'] ?>" name="service2_name" placeholder="Enter Service Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Second Tab Sub Title:</label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control required" name="service2_sub_title" placeholder="Enter Sub Title" required><?= htmlspecialchars($topservices[0]['service2_subtitle']) ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="second_tab1">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Second Tab Features:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service2_description'] ?>" name="service2_description" placeholder="Enter Description" required>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row" id="third_tab_display">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Third Tab Title:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service3_name'] ?>" name="service3_name" placeholder="Enter Service Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Third Tab Sub Title:</label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control required" name="service3_sub_title" placeholder="Enter Sub Title" required><?= htmlspecialchars($topservices[0]['service3_subtitle']) ?></textarea>
                                                        <!-- <input id="sub_title" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_title" placeholder="Enter Sub Title" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" id="third_tab_display1">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Third Tab Features:</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control required" type="text" value="<?= $topservices[0]['service3_description'] ?>" name="service3_description" placeholder="Enter Description" required>
                                                    </div>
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
include(INCLUDE_PATH . '/close.php'); ?>

<script type="text/javascript">
    $(document).ready(function() {

        var status = $('#second_tab_status').val();

        if (status == 1) {
            $('#second_tab1').css('display', 'block');
            $('#second_tab').css('display', 'block');
        } else {
            $('#second_tab1').css('display', 'none');

            $('#second_tab').css('display', 'none');
        }

    });

    $(document).ready(function() {
        var status = $('#third_tab').val();
        if (status == 1) {
            $('#third_tab_display').css('display', 'block');
            $('#third_tab_display1').css('display', 'block');
        } else {
            $('#third_tab_display').css('display', 'none');
            $('#third_tab_display1').css('display', 'none');
        }

    });

    $(document).ready(function() {

        var status = $('#first_tab_status').val();
        if (status == 1) {
            $('#first_tab1').css('display', 'block');
            $('#first_tab').css('display', 'block');
        } else {
            $('#first_tab1').css('display', 'none');
            $('#first_tab').css('display', 'none');
        }

    });
    $(document).on('change', '#first_tab_status', function() {
        if ($(this).is(":checked")) {
            $('#first_tab1').css('display', 'block');
            $('#first_tab').css('display', 'block');
        } else {
            $('#first_tab1').css('display', 'none');
            $('#first_tab').css('display', 'none');
        }
    });
    $(document).on('change', '#second_tab_status', function() {
        if ($(this).is(":checked")) {
            $('#second_tab1').css('display', 'block');
            $('#second_tab').css('display', 'block');
        } else {
            $('#second_tab1').css('display', 'none');
            $('#second_tab').css('display', 'none');
        }
    });
    $(document).on('change', '#third_tab', function() {
        if ($(this).is(":checked")) {
            $('#third_tab_display').css('display', 'block');
            $('#third_tab_display1').css('display', 'block');
        } else {
            $('#third_tab_display').css('display', 'none');
            $('#third_tab_display1').css('display', 'none');
        }
    });
</script>