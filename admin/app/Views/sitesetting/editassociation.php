<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Client </h1>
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
                                <!-- <h4>Update Brand Slider Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateassociation/<?= $association['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">
                                   
                                        <div class="row">
                                        <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Name:</label>
                                                    <div class="col-sm-8">
                                                    <span id="name-error" class="name-error"  style="display: none; color : red ; "></span>
                                                        <input  type="text" class="form-control required" id="name" name="name" placeholder="Enter Name" value="<?= $association['name'] ?>" ></input>
                                                    </div>
                                                </div>
                                        </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload  Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="imagehint">Image Required in 300x200 Dimensions</span> 

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="image">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="image" value="<?= $association['image'] ?>" onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name  form-control input-flat" type="text" value="<?= $association['image'] ?>"  readonly="readonly" placeholder="Browse Files" id="fileName"> 
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div> <!-- Add this line -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit"  id="addData" name="addData"  class="btn btn-lg btn-primary">Update</button>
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
    
        var namePattern = /^[A-Za-z\s.]+$/; //name
        var name = $('#name').val();
        var nameMin = 2;
        var nameMax = 20;


       

        if (!namePattern.test(name)) {
            $('.name-error').show();
            $('.name-error').text("Invalid Name");
            return false;
        } else {
            $('.name-error').hide();
        }
        
        if (name.length < nameMin || name.length > nameMax) {
            $('.name-error').show();
            $('.name-error').text("Name length must be between 3 to 20 characters");
            return false;
        } else {
            $('.name-error').hide();
        }

       
        
    });
});
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#image').change(function() {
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
                $('#image').val('');
                $('#addData').attr('disabled','disabled');

                return;
            } else{
                $('#addData').removeAttr('disabled');

            }
            
            if (fileSize > maxFileSize) {
                $('#image-error').text("Image size exceeds the maximum allowed size (2MB).");
                $('#image-error').show(); 
                $('#image').val('');
                $('#addData').attr('disabled','disabled');

                return;
            }else{
                $('#addData').removeAttr('disabled');

            }

            var reader = new FileReader();

            reader.onload = function(e) {
                var image = new Image();
                image.src = e.target.result;

                image.onload = function() {
                    var width = this.width;
                    var height = this.height;

                    if (width === 300 && height === 200) {
                        $('#image-error').hide(); // Hide the error message
                        $('#addData').removeAttr('disabled');

                    } else {
                        $('#image-error').text("Image dimensions must be 300x200.");
                        $('#image-error').show(); 
                        $('#image').val('');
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

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>