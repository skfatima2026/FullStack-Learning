<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update About Us</h1>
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
                                <!-- <h4>About Us Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateaboutus/<?= $aboutus[0]['id'] ?>" method="post" accept-charset="utf-8" id="editPackagingteam">
                                        <div class="row1">
                                            <hr>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Title</label>
                                                <div class="col-sm-8">
                                                <span class="hint">Length required between 3 to 20 characters</span>
                                                    <input type="text" class="form-control required" id="title" name="title" placeholder="Enter Title" value="<?= $aboutus[0]['title'] ?>" required></input>
                                                    <span class="error-title" style="display: none; color : red ; "></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Value</label>
                                                <div class="col-sm-8">
                                                <span class="hint">Length required between 25 to 250 characters</span>
                                                    <textarea class="form-control required" id="description" name="aboutus" placeholder="Enter Value" required><?= htmlspecialchars($aboutus[0]['about_us_description']) ?></textarea>
                                                    <span class="error-description" style="display: none; color : red ; "></span>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn btn-lg btn-primary" style="margin-left:90px">Update</button>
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
<script>
    $(document).ready(function() {
        $('button[type="submit"]').click(function()
         {
            var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var descriptionValue = $('#description').val();
            var titleValue = $('#title').val();
            var mintitle = 3;
            var maxtitle = 20;

            var minLength3 = 25;
            var maxLength3 = 250;

          

            if (!titlePattern.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide Title ");
                return false;
            } else {
                $('.error-title').hide();
            }
            if (titleValue.length < mintitle || titleValue.length > maxtitle) 
            {
                $('.error-title').show();
                $('.error-title').text("Title length must between 3 to 20 characters");
                return false;
            } 
            else{
                $('.error-title').hide();
            }


            

            if (!titlePattern.test(descriptionValue)) {
                $('.error-description').show();
                $('.error-description').text("Invalide Description ");
                return false;
            } else {
                $('.error-description').hide();
            }
            if (descriptionValue.length < minLength3  || descriptionValue.length > maxLength3) {
                $('.error-description').show();
                $('.error-description').text("Description length must be between 25 to 250 characters");
                return false;
            } else {
                $('.error-description').hide();
            }
        });
    });
</script>