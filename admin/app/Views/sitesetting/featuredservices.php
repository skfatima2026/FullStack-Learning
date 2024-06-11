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
                            <h1>Update Industry Service</h1>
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
                                <!-- <h4>Edit Services  Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatefeaturesservices/<?= $features['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">

                                        <!-- <label>Features setting</label> -->
                                        <!-- <hr> -->

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 15 to 25 characters</span>
                                                        <input  id="title"  class="form-control required" type="text" value="<?= $features['title'] ?>" name="title" placeholder="Enter Title" required>
                                                        <span class="error-title" style="display: none; color : red ; ">title length must between 15 to 25 letters</span>
                                                    </div>                                                 
                                                </div>
                                            </div>
                                             <!-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <span class="col-sm-4 input-group-text" id="basic-addon1" style ="text-align:right;">Select Image</span>
                                                    <div class="col-sm-8">
                                                    <span class="image-error" style="display: none; color : red ; "></span>

                                                        <label for="inputFile-2">
                                                                <span class="btn  dark-input-button image-custom">
                                                                    <input class="form-control" type="file" name="image" id="inputFile-2"   value="<?= $features['image'] ?>" ><?= $features['image'] ?>
                                                                    </div>
                                                                </span>
                                                            </label>                                                
                                                    </div>
                                                </div> -->

                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload  Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 612x430 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile-2">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile-2" onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat" type="text"  value="<?= $features['image'] ?>" readonly="readonly" placeholder="Browse Files" id="fileName">
                                                        </div>
                                                        <span class="image-error" style="display: none; color : red ; "></span>

                                                    </div>
                                                </div>
                                            </div>
                                                
                                            </div>
                                            
                                            
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4  control-label" style ="text-align:right;">Description:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Minimum required length is 300 characters</span>

                                                        <textarea class="form-control required" id="description" name="description" placeholder="Enter Description" required><?= htmlspecialchars($features['description']) ?></textarea>
                                                        <span class="error-description " style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style ="text-align:right;">Subtitle:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 90 to 100 characters</span>

                                                        <textarea class="form-control required" id="subtitle" name="subtitle" placeholder="Enter Subtitle" required><?= htmlspecialchars($features['subtitle']) ?></textarea>
                                                        <span class="error-subtitle" style="display: none; color : red ; ">Subtitle length must between 90 to 110 letters</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                            
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit"  id="addData" name="addData" class="btn btn-lg btn-primary">Update</button>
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
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>
<script>
    const fileType = document.getElementById("file_type");
    fileType.addEventListener("change", function() {
        if (this.options[this.selectedIndex].value == 0) {
            document.getElementById("imageDiv").style.display = "none";
            document.getElementById("videoDiv").style.display = "none";
            document.getElementById('video_url').value = ''
            document.getElementById('inputFile-2').value = ''
        } else if (this.options[this.selectedIndex].value == 1) {
            document.getElementById("imageDiv").style.display = "block";
            document.getElementById("videoDiv").style.display = "none";
            document.getElementById('video_url').value = ''
        } else {
            document.getElementById('inputFile-2').value = ''
            document.getElementById("imageDiv").style.display = "none";
            document.getElementById("videoDiv").style.display = "block";
        }
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load the Latest Bootstrap 5 Framework -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


<script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-1VDDWMRSTH"></script>

<script>
    $(document).ready(function() {
        $('button[type="submit"]').click(function() {

            var titleValue = $('#title').val();
            var title = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var minLength = 15;
            var maxLength = 25;

            var descriptionValue = $('#description').val();
            var minLength3 = 300;
           

            var subtitleValue = $('#subtitle').val();
            var subtitle =/^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var minLength2 = 90;
            var maxLength2 = 100;

            if (!title.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide Title ");
                return false;
            } else {
                $('.error-title').hide();
            }
            if (titleValue.length < minLength || titleValue.length > maxLength) {
                $('.error-title').show();
                $('.error-title').text("Title length must between 15 to 25 characters");

                return false;
            } else {
                $('.error-title').hide();
            }
            if (!subtitle.test(descriptionValue)) {
                $('.error-description').show();
                $('.error-description').text("Invalide Description ");
                return false;
            } else {
                $('.error-description').hide();
            }
            if (descriptionValue.length < minLength3 || descriptionValue.length > maxLength3) {
                $('.error-description').show();
                $('.error-description').text("Description minimum length required 300 characters");

                return false;
            } else {
                $('.error-description').hide();
            }
            if (!subtitle.test(subtitleValue)) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Invalide Subtitle ");
                return false;
            } else {
                $('.error-subtitle').hide();
            }

            if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Subtitle length must between 90 to 100 characters");

                return false;
            } else {
                $('.error-subtitle').hide();
            }
           
      
        });
    });
</script>
<script type="text/javascript">
 $(document).ready(function() {
    $('#inputFile-2').change(function() {
        var input = this;
        
        var allowedExtensions = ["jpg", "jpeg", "png"];
        var maxFileSize = 2 * 1024 * 1024; 

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var fileName = file.name;
            var fileSize = file.size;
            var fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                $('.image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg).");
                $('.image-error').show(); 
                $('#inputFile-2').val('');
                $('#addData').attr('disabled','disabled');

                return;
            } else{
                $('#addData').removeAttr('disabled');

            }

            if (fileSize > maxFileSize) {
                $('.image-error').text("Image size exceeds the maximum allowed size (2MB).");
                $('.image-error').show(); 
                $('#inputFile-2').val('');
                $('#addData').attr('disabled','disabled');

                return;
            } else 
            {
                $('#addData').removeAttr('disabled');

            }

            var reader = new FileReader();

            reader.onload = function(e) {
                var image = new Image();
                image.src = e.target.result;

                image.onload = function() {
                    var width = this.width;
                    var height = this.height;//1080

                    if (width === 612 && height === 430) {
                        $('.image-error').hide(); 
                        $('#addData').removeAttr('disabled');

                    } else {
                        $('.image-error').text("Image dimensions must be 612x430.");
                        $('.image-error').show(); 
                        $('#inputFile-2').val('');
                        $('#addData').attr('disabled','disabled');

                    }
                };
            };

            reader.readAsDataURL(file);
        } else {
            $('.image-error').text("Please upload an image.");
            $('.image-error').show(); // Show the error message
        }
    });
});

</script>
<script>
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>
<?php include(INCLUDE_PATH . '/close.php'); ?>