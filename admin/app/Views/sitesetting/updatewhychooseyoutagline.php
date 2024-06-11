
<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Why Choose Us TagLines </h1>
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

                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatewhychooseustagline/<?= $tagw[0]['id'] ?>" method="post" accept-charset="utf-8" id="editPackagingteam">
                                        <div class="row">


                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"> Title:</label>
                                                <div class="col-sm-8">
                                                <span class="hint">Length required between 10 to 25 characters</span>
                                                    <input type="text" class="form-control required" name="title" id="title" placeholder="Enter  Title" value="<?= $tagw[0]['title'] ?>" required></input>
                                                    <span id="title-error" style="display: none; color : red ; "></span>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Subtitle:</label>
                                                <div class="col-sm-8">
                                                <span class="hint">Length required between 3 to 200 characters</span>

                                                    <textarea class="form-control required" name="subtitle" id="subtitle" placeholder="Enter  SubTitle" required><?= htmlspecialchars($tagw[0]['subtitle']) ?></textarea>
                                                    <span id="subtitle-error" style="display: none; color : red ; ">Subtitle length must between 3 to 200 letters</span>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn btn-lg btn-primary" style="margin-left:200px">Update</button>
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
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        var titleValue = $('#title').val();
        var minLength = 10;
        var maxLength = 25;
        var subtitleValue = $('#subtitle').val();
        var minLength2 = 3;
        var maxLength2 = 200;

       
          
        if (!titlePattern.test(titleValue)) {
            $('#title-error').show();
            $('#title-error').text("Invalid Title");
            return false;
        } else {
            $('#title-error').hide();
        }
        if (titleValue.length < minLength || titleValue.length > maxLength) {
            $('#title-error').show();
            $('#title-error').text("Title length must be between 10 to 25 characters");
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
            $('#subtitle-error').text("Subtitle length must be between 3 to 200 characters");
            return false;
        } else {
            $('#subtitle-error').hide();
        }

        
    });
});

</script>

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>