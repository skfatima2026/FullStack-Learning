<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Featured Project TagLines </h1>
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
                                <!-- <h4>Update Featured Project taglines Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateprojecttagline/<?= $tagp[0]['id'] ?>" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">
                                                    <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Title</label>
                                                            <div class="col-sm-8">
                                                            <span class="hint">Length required between 15 to 20 characters</span>
                                                                <input type="text" class="form-control required" id="title"  name="title" placeholder="Enter Title" value="<?= $tagp[0]['title'] ?>"  required></input>
                                                                <span class="error-title" id="error-title" style="display: none; color : red ; ">Title length must between 15 to 20 characters</span>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Subtitle</label>
                                                            <div class="col-sm-8">
                                                            <span class="hint">Length required between 50 to 120 characters</span>
                                                                <textarea class="form-control required" id="subtitle" name="subtitle" placeholder="Enter Subtitle" required><?= htmlspecialchars($tagp[0]['subtitle']) ?></textarea>
                                                                <span class="error-subtitle" id="error-subtitle" style="display: none; color : red ; ">Subtitle length must between 50 to 120 characters</span>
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
        
        var titleValue = $('#title').val();
        var minLength = 15;
        var maxLength =20;
        var subtitleValue = $('#subtitle').val();
        var minLength2 = 50;
        var maxLength2 = 120;
        var Pattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;


       
if (!Pattern.test(titleValue)) {
    $('#error-title').show();
    $('#error-title').text("Invalid Title");
    return false;
} else {
    $('#error-title').hide();
}


        if ( titleValue.length < minLength || titleValue.length > maxLength) {
            $('.error-title').show();
            return false;
        } else {
            $('.error-title').hide();
        }
        if (!Pattern.test(subtitleValue)) {
    $('#error-subtitle').show();
    $('#error-subtitle').text("Invalid subtitle");
    return false;
} else {
    $('#error-subtitle').hide();
}
        if ( subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
            $('.error-subtitle').show();
            return false;
        } else {
            $('.error-subtitle').hide();
        }
    });
}); 
</script>
<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>