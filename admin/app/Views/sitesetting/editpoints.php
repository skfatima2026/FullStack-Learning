<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>

<head>

    <!-- <link rel="stylesheet" href="/IconPicker/dist/iconpicker-1.5.0.css">
    <link rel="stylesheet" href="/IconPicker/dist/fontawesome-5.11.2/css/all.min.css"> -->


    <!-- <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css" /> -->
    <!-- Load the Latest Bootstrap 5 Stylesheet -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
    <!-- Load the Latest Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" />
    <!-- Load the Icon Picker's Stylesheet -->
    <link href="<?= ASSETSPATH ?>/css/iconpicker/bootstrapicons-iconpicker.css" rel="stylesheet" />
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Edit Contact Check-points</h1>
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
                                <!-- <h4>Edit Points </h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatepoint/<?= $points['id'] ?>" method="post"  accept-charset="utf-8" id="editPackagingteam">

                                    <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Category:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 3 to 30 characters</span>

                                                        <input class="form-control required" type="text" name="point" id="title"  placeholder="Enter Point : " value="<?= $points['point'] ?>"  required>
                                                       <span class="title-error" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                        
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn btn-lg btn-primary">Edit</button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load the Latest Bootstrap 5 Framework -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


<script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script>
<script>
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;

        var titleValue = $('#title').val();
         var minLength = 3;
         var maxLength = 30;
        // if ( titleValue.length < minLength || titleValue.length > maxLength) {
        //     $('.error-title').show();
        //     return false;
        // } else {
        //     $('.error-title').hide();
        // }



        if (!titlePattern.test(titleValue)) {
            $('.title-error').show();
            $('.title-error').text("Invalid Category");
            return false;
        } else {
            $('.title-error').hide();
        }

        if (titleValue.length < minLength || titleValue.length > maxLength) {
            $('.title-error').show();
            $('.title-error').text("Category length must be between 3 to 30 characters");
            return false;
        } else {
            $('.title-error').hide();
        }
    });
}); 
</script>

<?php include(INCLUDE_PATH . '/close.php'); ?>