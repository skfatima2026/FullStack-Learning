<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Testimonial TagLines</h1>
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
                                <!-- <h4>Update testimonial taglines Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatetestimonialtagline/<?= $tagt[0]['id'] ?>" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">
                                                    <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Title</label>
                                                            <div class="col-sm-8">
                                                            <span class="hint">Length required between 10 to 20 characters</span>
                                                                <input type="text" class="form-control required" id="title"  name="title" placeholder="Enter Title" value ="<?= $tagt[0]['title'] ?>" required></input>
                                                                <span class="error-title" style="display: none; color : red ; ">Title length must between 10 to 20 letters</span>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group">
                                                            <label class="col-sm-4 control-label">Subtitle</label>
                                                            <div class="col-sm-8">
                                                            <span class="error-subtitle" style="display: none; color : red ; ">Subtitle length must between 10 to 100 letters</span>
                                                                <textarea class="form-control required" id="subtitle"  name="subtitle" placeholder="Enter Subtitle" required><?= $tagt[0]['subtitle'] ?></textarea>
                                                            </div>
                                                        </div> -->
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
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        
        var titleValue = $('#title').val();
        var title = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        var minLength = 10;
        var maxLength = 20;

        // var subtitleValue = $('#subtitle').val();
        // var subtitle =/^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;

        // var minLength2 = 10;
        // var maxLength2 = 100;



        if (!title.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide Title ");
                return false;
            } else {
                $('.error-title').hide();
            }
            // if (!subtitle.test(subtitleValue)) {
            //     $('.error-subtitle').show();
            //     $('.error-subtitle').text("Invalide Subtitle ");
            //     return false;
            // } else {
            //     $('.error-subtitle').hide();
            // }
            
        if ( titleValue.length < minLength || titleValue.length > maxLength) {
            $('.error-title').show();
            return false;
        } else {
            $('.error-title').hide();
        }
        // if ( subtitleValue.length < minLength2 || subtitleValue.length > maxLength2) {
        //     $('.error-subtitle').show();
        //     return false;
        // } else {
        //     $('.error-subtitle').hide();
        // }
    });
}); 
</script>
<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>