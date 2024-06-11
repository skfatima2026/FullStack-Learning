<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1> Update and Policies Setting </h1>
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
                                <!-- <h4>Update Terms and policies  Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                   
                                    <div class="card-body">
                                        <div class="menu-upload-form">
                                            <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatepolicy/<?= $policy['id'] ?>" method="post" accept-charset="utf-8" id="editPackagingteam">
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Terms :</label>
                                                            <div class="col-sm-8">
                                                            <span class="hint">Length required between 50 to 2000 characters</span>
                                                                <textarea type="text" class="form-control required" id="title" name="terms" placeholder="Enter Terms" required><?= htmlspecialchars($policy['terms']) ?></textarea>
                                                                <span class="title-error" style="display: none; color : red ; "></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Policies :</label>
                                                            <div class="col-sm-8">
                                                            <span class="hint">Length required between 50 to 2000 characters</span>
                                                                <textarea type="text" class="form-control required" name="policy" id="subtitle"  placeholder="Enter Policies" required><?= htmlspecialchars($policy['policy']) ?></textarea>
                                                                <span class="subtitle-error" style="display: none; color : red ; "></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="col-sm-offset-3 col-sm-9">
                                                            <button type="submit" class="btn btn-lg btn-primary">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                       </div>
                                   </div>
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
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        var titleValue = $('#title').val();
        var minLength = 50;
        var maxLength = 2000;
        var subtitleValue = $('#subtitle').val();
        var minLength2 = 50;
        var maxLength2 = 2000;

       
          
        if (!titlePattern.test(titleValue)) {
            $('.title-error').show();
            $('.title-error').text("Invalid Title");
            return false;
        } else {
            $('.title-error').hide();
        }
        if (titleValue.length < minLength || titleValue.length > maxLength) {
            $('.title-error').show();
            $('.title-error').text("Title length must be between 50 to 2000 letters");
            return false;
        } else {
            $('.title-error').hide();
        }
      
        if (!titlePattern.test(subtitleValue)) {
            $('.subtitle-error').show();
            $('.subtitle-error').text("Invalid Subtitle");
            return false;
        } else {
            $('.subtitle-error').hide();
        }
        
        if (subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
            $('.subtitle-error').show();
            $('.subtitle-error').text("Subtitle length must be between 50 to 2000 letters");
            return false;
        } else {
            $('.subtitle-error').hide();
        }

        
    });
});

</script>
<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>
