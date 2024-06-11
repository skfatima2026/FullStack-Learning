<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-Name">
                            <h1>Update Team Member</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-Name">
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
                                <!-- <h4>Edit Site Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateteam/<?= $team[0]['id'] ?>" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">



                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Name:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 20 characters</span>
                                                        <input class="form-control required" value="<?= $team[0]['name'] ?>" type="text" value="" id="name" name="name" placeholder="Enter Name" required>
                                                    <span id="name-error" class="name-error"  style="display: none; color : red ; "></span>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Position:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 30 characters</span>
                                                        <input class="form-control required" type="text" value=" <?= $team[0]['position'] ?>" id="position" name="position" placeholder="Enter Position" required>
                                                    <span id="subtitle-error" class="subtitle-error" style="display: none; color : red ;"></span>
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload  Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 600x600 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile" onchange="displayFileName(this)" >
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name form-control input-flat" type="text" readonly="readonly" placeholder="Browse Files" value=" <?= $team[0]['image'] ?>"  id="fileName">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div> <!-- Add this line -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Twitter:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="twitter_status" name="twitter_status" class="status_change ct_switch" value="<?= $team[0]['twitter_status'] ?>" <?= $team[0]['twitter_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Facebook:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="facebook_status" name="facebook_status" class="status_change ct_switch" value="<?= $team[0]['facebook_status'] ?>" <?= $team[0]['facebook_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Instagram:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="instagram_status" name="instagram_status" class="status_change ct_switch" value="<?= $team[0]['instagram_status'] ?>" <?= $team[0]['instagram_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">LinkedIn:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="linkedin_status" name="linkedin_status" class="status_change ct_switch" value="<?= $team[0]['linkedin_status'] ?>" <?= $team[0]['linkedin_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Twitter Link:</label>
                                                    <div class="col-sm-8">
                                                    <span id="twitter-error" style="display: none; color : red ;"></span>
                                                        <input class="form-control" type="text" id="twitter_link"  value="<?= $team[0]['twitter_link'] ?>" name="twitter_link" placeholder="Enter Twitter Link" >
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Instagram Link:</label>
                                                    <div class="col-sm-8">
                                                    <span id="insta-error" class="insta-error"  style="display: none; color : red ;"></span>
                                                        <input class="form-control " type="text" id="instagram_link"  value="<?= $team[0]['instagram_link'] ?>" name="instagram_link" placeholder="Enter Instagram Link" >
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Facebook Link:</label>
                                                    <div class="col-sm-8">
                                                    <span id="facebook-error" class="facebook-error" style="display: none; color : red ;"></span>
                                                        <input class="form-control " type="text" id="facebook_link"   name="facebook_link" value="<?= $team[0]['facebook_link'] ?>" placeholder="Enter Facebook Link" >
                                                        <!-- <input id=" sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">LinkedIn Link:</label>
                                                    <div class="col-sm-8">
                                                    <span id="linkedIn-error" style="display: none; color : red ;"></span>
                                                        <input class="form-control " type="text"  id="linkedin_link"  value="<?= $team[0]['linkedin_link'] ?>" name="linkedin_link" placeholder="LinkedIn Link" >
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" id="addData" name="addData"  class="btn btn-lg btn-primary">Update</button>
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
    $(document).on('change', '#twitter_status', function() {
        console.log($(this).val());
        if ($(this).val() == 1) {
            alert('checked');

            $('#twitter_status').val("1");
        } else {

            $('#twitter_status').val("0");

        }
    });
</script>

<script type="text/javascript">
    $(document).on('change', '#facebook_status', function() {
        if ($(this).is(":checked")) {
            $('#facebook_status').val("1");
            // console.log($('#first_member_facebook_status').val());
        } else {
            alert('unchecked');
            $('#facebook_status').val("0");

            // console.log($('#first_member_facebook_status').val());
        }
        // console.log($('#first_member_facebook_status').val());
    });
</script>
<script type="text/javascript">
    $(document).on('change', '#instagram_status', function() {
        if ($(this).is(":checked")) {
            $('#instagram_status').val("1");
            // console.log($('#first_member_facebook_status').val());
        } else {
            alert('unchecked');
            $('#instagram_status').val("0");

            // console.log($('#first_member_facebook_status').val());
        }
        // console.log($('#first_member_facebook_status').val());
    });
</script>
<script type="text/javascript">
    $(document).on('change', '#linkedin_status', function() {
        if ($(this).is(":checked")) {
            $('#linkedin_status').val("1");

        } else {
            alert('unchecked');
            $('#linkedin_status').val("0");

        }
        // console.log($('#first_member_facebook_status').val());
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
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/; //description
        var insta = $('#instagram_link').val();
        var fb = $('#facebook_link').val();
        var tw = $('#twitter_link').val();
        var linkedin = $('#linkedin_link').val();
        
        var titleValue = $('#description').val();
        var minLength = 30;
        var maxLength = 200;


        var subtitleValue = $('#position').val(); //position
        var minLength2 = 2;
        var maxLength2 = 30;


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
            $('.name-error').text("Name length must be between 2 to 20 characters");
            return false;
        } else {
            $('.name-error').hide();
        }
        

        

        if (!titlePattern.test(subtitleValue)) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Invalid Position");
            return false;
        } else {
            $('#subtitle-error').hide();
        }
        if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Position length must be between 2 to 30 characters");
            return false;
        } else {
            $('#subtitle-error').hide();
        }
        
        if (!titlePattern.test(insta)) {
            $('#insta-error').show();
            $('#insta-error').text("Invalid  Instagram Link");
            return false;
        } else {
            $('#insta-error').hide();
        }
 
        var patl=/^https?:\/\/(?:www\.)?linkedin\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
        if (!patl.test(linkedin)) {
            $('#linkedIn-error').show();
            $('#linkedIn-error').text("Invalid LinkedIn Link");
            return false;
        } else {
            $('#linkedIn-error').hide();
        }
        
        var patt=/^https?:\/\/(?:www\.)?twitter\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
        if (!patt.test(tw)) {
            $('#twitter-error').show();
            $('#twitter-error').text("Invalid Twitter Link");
            return false;
        } else {
            $('#twitter-error').hide();
        }
         var patf=/^https?:\/\/(?:www\.)?facebook\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;

        if (!patf.test(fb)) {
            $('#facebook-error').show();
            $('#facebook-error').text("Invalid  Facebook Link");
            return false;
        } else {
            $('#facebook-error').hide();
        }

        var pati =/^https?:\/\/(?:www\.)?instagram\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
        if (!pati.test(insta)) {
            $('#insta-error').show();
            $('#insta-error').text("Invalid Instagram Link");
            return false;
        } else {
            $('#insta-error').hide();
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
            }else{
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

                    if (width === 600 && height === 600) {
                        $('#image-error').hide(); // Hide the error message
                        $('#addData').removeAttr('disabled');
                    } else {
                        $('#image-error').text("Image dimensions must be 600x600.");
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