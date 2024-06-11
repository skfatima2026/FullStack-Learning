<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Carousel </h1>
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
                                <!-- <h4>Edit Carousal Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatecarouselsetting/<?= $carousel[0]['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">

                                        <!-- <label>Carousel setting</label> -->
                                        <hr>

                                        <div class="row">
                                            <!-- <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Type:</label>
                                                    <div class="col-sm-8">
                                                        <select id="file_type" class="browser-default custom-select" name="file_type" style="width: 458px;height: 40px;">
                                                            <option value="0">select File Type</option>
                                                            <option value="1">Image</option>
                                                             <option value="2">Video</option> 
                                                        </select>
                                                        <span class="file_type_error" style="display: none; color : red ; ">Please select the option</span>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="row">
                                            <div class="col-md-6" id="imageDiv" >
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 1920x850 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile-2">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile-2"  onchange="displayFileName(this)" >
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid"></div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name form-control input-flat" type="text" id="fileName" readonly="readonly"  value ="<?= $carousel[0]['file_url']?>" placeholder="upload Image">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 5 to 30 characters</span>
                                                        <input id="title" class="form-control " type="text" value="<?= $carousel[0]['title'] ?>" name="title" placeholder="Enter Title" required>
                                                        <span class="error-title"  id="title-error" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">SubTitle:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 20 to 190 characters</span>

                                                        <textarea id="subtitle" class="form-control " value="" name="sub_title" placeholder="Enter Sub Title" required><?= htmlspecialchars($carousel[0]['sub_title']) ?></textarea>
                                                        <span id="subtitle-error" class="subtitle-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                              </div>
                                            <div class="col-md-6" id="videoDiv" style="display: none;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Video URL:</label>
                                                    <div class="col-sm-8">
                                                        <input value="<?= $carousel[0]['file_url'] ?>" id="video_url" maxlength="1000" class="form-control " type="text" value="" name="video_url" placeholder="Enter url">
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
            var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var titleValue = $('#title').val();
            var minLength = 5;
            var maxLength = 30;
            var subtitleValue = $('#subtitle').val();
            var minLength2 = 20;
            var maxLength2 = 190;

            if (!titlePattern.test(titleValue)) {
            $('#title-error').show();
            $('#title-error').text("Invalid Title");
            return false;
        } else {
            $('#title-error').hide();
        }

        if (titleValue.length < minLength || titleValue.length > maxLength) {
            $('#title-error').show();
            $('#title-error').text("Title length must be between 5 to 30 letters");
            return false;
        } else {
            $('#title-error').hide();
        }
       
        if (!titlePattern.test(subtitleValue)) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Invalid Subtitle");
            return false;
        } else {
            $('#subtitle-error').hide();
        }
        if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Subtitle length must be between 20 to 190 letters");
            return false;
        } else {
            $('#subtitle-error').hide();
        }
      
        });
    });
</script>

<script type="text/javascript">
 $(document).ready(function() {
    $('#inputFile-2').change(function() {
        var input = this;
        
        var allowedExtensions = ["jpg", "jpeg", "png"];
        var maxFileSize = 4 * 1024 * 1024; 

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var fileName = file.name;
            var fileSize = file.size;
            var fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(fileExtension)) {
                $('#image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg).");
                $('#image-error').show(); 
                $('#inputFile-2').val('');
                $('#addData').attr('disabled','disabled');

                
                return;
            } else{
                $('#addData').removeAttr('disabled');

            }

            if (fileSize > maxFileSize) {
                $('#image-error').text("Image size exceeds the maximum allowed size (4MB).");
                $('#image-error').show(); 
                $('#inputFile-2').val('');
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
                    var height = this.height;//1080

                    if (width === 1920 && height === 850) {
                        $('#image-error').hide(); 
                        $('#addData').removeAttr('disabled');

                    } else {
                        $('#image-error').text("Image dimensions must be 1920x850.");
                        $('#image-error').show(); 
                        $('#inputFile-2').val('');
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

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>