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
                            <h1>Add Project</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">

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
                                <!-- <h4>Add featured Project Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/addfaq" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">

                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 15 to 20 characters</span>
                                                        <input type="text" class="form-control required" id="title" name="title" placeholder="Enter Title" required></input>
                                                        <span class="error-title" id="error-title" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">SubTitle:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 100 to 120 characters</span>
                                                        <textarea class="form-control required" id="subtitle" name="subtitle" placeholder="Enter SubTitle" required></textarea>
                                                        <span class="error-subtitle" id="error-subtitle" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Image :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 600x764 Dimensions</span>
                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="image">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="image" required onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat" type="text" readonly="readonly" placeholder="Browse Files" id="fileName">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Description:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Minimum required length is 500 characters</span>
                                                        <textarea class="form-control required" name="description" id="description" placeholder="Enter Description" required></textarea>
                                                        <div class="error-description" id="error-description" style="color: red;"></div>
                                                        <!-- <input id="sub_title" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_title" placeholder="Enter Sub Title" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" id="addData" name="addData" class="btn btn-lg btn-primary">Add</button>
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
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load the Latest Bootstrap 5 Framework -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script>
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>

<script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script>
<script>
    $(document).ready(function() {
        $('button[type="submit"]').click(function() {
            var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var titleValue = $('#title').val();
            var minLength = 15;
            var maxLength = 20;

            var subtitleValue = $('#subtitle').val();
            var minLength2 = 100;
            var maxLength2 = 120;

            var description = $('#description').val();
            var minLength3 = 500;

            if (!titlePattern.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalid Title");
                return false;
            } else {
                $('.error-title').hide();
            }

            if (titleValue.length < minLength || titleValue.length > maxLength) {
                $('.error-title').show();
                $('.error-title').text("Title length must between 15 to 20  characters");


                return false;
            } else {
                $('.error-title').hide();
            }

            if (!titlePattern.test(subtitleValue)) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Invalid Subtitle");
                return false;
            } else {
                $('.error-subtitle').hide();
            }

            if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Subtitle length must between 100 to 120 characters");

                return false;
            } else {
                $('.error-subtitle').hide();
            }

            var imageInput = $('#image')[0];
            if (imageInput.files.length === 0) {
                $('#image-error').show();
                $('#image-error').text("Please upload an image");
                $('#addData').attr('disabled', 'disabled');

                return false;
            } else {
                $('#addData').removeAttr('disabled');
                $('#image-error').hide();
            }

            if (!titlePattern.test(description)) {
                $('.error-description').show();
                $('.error-description').text("Invalid description");
                return false;
            } else {
                $('.error-description').hide();
            }

            if (description.length < minLength3 ) {
                $('.error-description').show();
                $('.error-description').text("Description minimum length required 300 characters");

                return false;
            } else {
                $('.error-description').hide();
            }

        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#image').change(function() {
            var input = this;

            var allowedExtensions = ["jpg", "jpeg", "png"];
            var maxFileSize = 2 * 1024 * 1024;

            if (input.files && input.files[0]) {
                var file = input.files[0];
                var fileName = file.name;
                var fileSize = file.size;
                var fileExtension = fileName.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(fileExtension)) {
                    $('#image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg).");
                    $('#image-error').show();
                    $('#image').val('');
                    $('#addData').attr('disabled', 'disabled');

                    return;
                } else {
                    $('#addData').removeAttr('disabled');
                }

                if (fileSize > maxFileSize) {
                    $('#image-error').text("Image size exceeds the maximum allowed size (2MB).");
                    $('#image-error').show();
                    $('#image').val('');
                    $('#addData').attr('disabled', 'disabled');

                    return;
                } else {
                    $('#addData').removeAttr('disabled');
                }

                var reader = new FileReader();

                reader.onload = function(e) {
                    var image = new Image();
                    image.src = e.target.result;

                    image.onload = function() {
                        var width = this.width;
                        var height = this.height; //1080

                        if (width === 600 && height === 764) {
                            $('#image-error').hide();
                            $('#addData').removeAttr('disabled');
                        } else {
                            $('#image-error').text("Image dimensions must be 600x764.");
                            $('#image-error').show();
                            $('#image').val('');
                            $('#addData').attr('disabled','disabled');

                        }
                    };
                };
                reader.readAsDataURL(file);
            } else {
                $('#image-error').text("Please upload an image.");
                $('#image-error').show(); // Show the error message
            }
        });
    });
</script>

<?php include(INCLUDE_PATH . '/close.php'); ?>