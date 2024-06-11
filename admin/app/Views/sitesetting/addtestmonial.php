<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1> Add Testimonial </h1>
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
                                <!-- <h4>Testimonials Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/addtestimonials" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">
                                    <hr>   
                                    <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Name:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 25 characters</span>
                                                        <input class="form-control required" type="text" value="" id="title" name="name" placeholder="Enter Name" required>
                                                        <span class="error-title" style="display: none; color : red ; ">Name length must between 2 to 25 letters</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Feedback</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 100 characters</span>

                                                        <textarea class="form-control required" id="description" name="description" placeholder="Enter Feedback" required></textarea>
                                                        <span class="error-description" style="display: none; color : red ; ">feedback length must between 10 to 100 letters</span>
                                                        <!-- <input id="sub_title" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_title" placeholder="Enter Sub Title" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Position:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 20 characters</span>

                                                        <input class="form-control required" type="text" id="subtitle" name="position" placeholder="Enter Position" required>
                                                        <span class="error-subtitle" style="display: none; color : red ; ">Position length must between 3 to 20 letters</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 90x90 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile" required onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat" type="text" readonly="readonly" placeholder="Browse Files" required id="fileName">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div> <!-- Add this line -->

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" id="addData" name="addData" class="btn btn-lg btn-primary">add</button>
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
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('button[type="submit"]').click(function() {

            var titleValue = $('#title').val();
            var title = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var minLength = 2;
            var maxLength = 25;

            var descriptionValue = $('#description').val();
            var minLength3 = 10;
            var maxLength3 = 100;


            var subtitleValue = $('#subtitle').val();
            var subtitle = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var minLength2 = 2;
            var maxLength2 = 20;

            if (!title.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide Name");
                return false;
            } else {
                $('.error-title').hide();
            }
            if (titleValue.length < minLength || titleValue.length > maxLength) {
                $('.error-title').show();
                $('.error-title').text("Name length must between 2 to 25 characters");

                return false;
            } else {
                $('.error-title').hide();
            } 

            if (!subtitle.test(subtitleValue)) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Invalide Positions");
                return false;
            } else {
                $('.error-subtitle').hide();
            }

            if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Position length must between 2 to 20 characters");

                return false;
            } else {
                $('.error-subtitle').hide();
            }

           

            if (descriptionValue.length < minLength3 || descriptionValue.length >maxLength3) {
                $('.error-description').show();
                $('.error-description').text("feedback length must between 10 to 100 characters");

                return false;
            } else {
                $('.error-description').hide();
            }
            if (!subtitle.test(descriptionValue)) {
                $('.error-description').show();
                $('.error-description').text("Invalide description");
                return false;
            } else {
                $('.error-description').hide();
            }
            var imageInput = $('#inputFile')[0];
        if (imageInput.files.length === 0) {
            $('#image-error').show();
            $('#image-error').text("Please upload an image");
            $('#addData').attr('disabled','disabled');

            return false;
        } else {
            $('#image-error').hide();
            $('#addData').removeAttr('disabled');
        }
            
        });
    });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#inputFile').change(function() {
        var input = this;
        
        var allowedExtensions = ["jpg", "jpeg", "png"];
        var maxFileSize = 2 * 1024 * 1024; // 4 MB

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var fileName = file.name;
            var fileSize = file.size;
            var fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                $('#image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg).");
                $('#image-error').show(); 
                $('#inputFile').val('');
                $('#addData').attr('disabled','disabled');

                return;
            } else{
                $('#addData').removeAttr('disabled');
            }
            

            if (fileSize > maxFileSize) {
                $('#image-error').text("Image size exceeds the maximum allowed size (2MB).");
                $('#image-error').show(); 
                $('#inputFile').val('');
                $('#addData').attr('disabled','disabled');

                return;
            } else{
                $('#addData').removeAttr('disabled');
            }

            var reader = new FileReader();

            reader.onload = function(e) {
                var image = new Image();
                image.src = e.target.result;

                image.onload = function() {
                    var width = this.width;
                    var height = this.height;

                    if (width === 90 && height === 90) {
                        $('#image-error').hide(); // Hide the error message
                        $('#addData').removeAttr('disabled');
                    } else {
                        $('#image-error').text("Image dimensions must be 90x90.");
                        $('#image-error').show(); 
                        $('#inputFile').val('');
                        $('#addData').attr('disabled','disabled');

                    }
                };
            };

            reader.readAsDataURL(file);
        } else {
            $('#image-error').text("Please upload an image.");
             $('#image-error').show(); 
        }
    });
});

</script>

