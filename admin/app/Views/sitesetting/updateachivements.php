<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<style>
    .error-message {
        color: red;
    }
</style>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Achivements </h1>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                            <?php if (isset($error_message) && $error_message != '') {  ?>
                                        <div class="alert alert-danger">
                                            <strong>Error!</strong> <?= $error_message ?>
                                        </div>
                                    <?php  } ?>

                                        <?php
                                        if (isset($success_message) && $success_message != '') {
                                        ?>
                                            <div class="alert alert-success alert-dismissable">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                <strong>Success!</strong>
                                                <?php echo $success_message; ?>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                <!-- <li class="active">Data Table</li> -->
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-content">
            

                <!-- Write Content here -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card alert">
                            <div class="card-header">
                                <!-- <h4>Update Achivements Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">
                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateachivements/<?= $achivements['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">
                                    
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <span id="title_error" class="text-danger ms-3"></span>
                                                <label class="col-sm-4 control-label">Title:</label>
                                                <div class="col-sm-8">
                                                <span class="hint">Length required between 5 to 20 characters</span>
                                                    <input id="title" name="title" class="form-control required" type="text" value="<?= $achivements['title'] ?>" placeholder="Enter Title" required>
                                                    <span class="error-title" style="display: none; color : red ; ">title length must between 5 to 20 characters</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="update btn btn-lg btn-primary">update</button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="public/assets/js/jquery.min.js"></script>
<script src="public/assets/js/jquery-plugin-collection.js"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        
        var titleValue = $('#title').val();
        var minLength = 5;
        var maxLength = 20;

        if ( titleValue.length < minLength || titleValue.length > maxLength) {
            $('.error-title').show();
            return false;
        } else {
            $('.error-title').hide();
        }


        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;

        if (!titlePattern.test(titleValue)) {
            $('.error-title').show();
            $('.error-title').text("Invalid Title");
            return false;
        } else {
            $('.error-title').hide();
        }
    });
}); 
</script>





<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php');
?>
