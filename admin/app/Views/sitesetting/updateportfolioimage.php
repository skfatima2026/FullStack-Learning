<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Edit Common Setting</h1>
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
                                <h4>Edit Portfolio Images</h4>
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">
                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateimages/<?= $portfolio_images['id'] ?>" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="editPackagingteam">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Type:</label>
                                                    <div class="col-sm-8">
                                                        <select id="file_type" class="browser-default custom-select" name="file_type">
                                                            <option value="0">select File Type</option>
                                                            <option value="1">Image</option>
                                                            <option value="2">Video</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" id="imageDiv" style="display: none;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Image:</label>
                                                    <div class="col-sm-8">
                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="inputFile-2">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="inputFile-2">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat" type="text" readonly="readonly" placeholder="Browse Files">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" id="videoDiv" style="display: none;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Video URL:</label>
                                                    <div class="col-sm-8">
                                                        <input id="video_url" maxlength="1000" class="form-control required" type="text" value="<?= $portfolio_images['file_url'] ?>" name="video_url" placeholder="Enter url">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title:</label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control required" name="title" value="" placeholder=" Enter Title" required><?= htmlspecialchars($portfolio_images['file_title']) ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Image Type:</label>
                                                    <div class="col-sm-8">
                                                        <select id="image_type" class="browser-default custom-select" name="image_type">
                                                            <option value="0">select Image Type</option>
                                                            <option value="1">App</option>
                                                            <option value="2">Product</option>
                                                            <option value="3">Branding</option>
                                                            <option value="4">Books</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Description:</label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control required" name="description" value="" placeholder=" Enter Description" required><?= htmlspecialchars($portfolio_images['file_description']) ?></textarea>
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
    $(document).ready(function() {
        var fileType = <?= $portfolio_images['file_type'] ?>;
        if (fileType == 1) {
            const element = document.getElementById("file_type");
            const optionElement = element.querySelector(`option[value="${fileType}"]`);
            optionElement.selected = true;
            document.getElementById("imageDiv").style.display = "block";
            document.getElementById("videoDiv").style.display = "none";
            document.getElementById('video_url').value = ''
        } else {
            const element = document.getElementById("file_type");
            const optionElement = element.querySelector(`option[value="${fileType}"]`);
            optionElement.selected = true;
            document.getElementById('inputFile-2').value = ''
            document.getElementById("imageDiv").style.display = "none";
            document.getElementById("videoDiv").style.display = "block";
        }
        var imageType = <?= $portfolio_images['type'] ?>;
        const element1 = document.getElementById("image_type");
        const optionElement = element1.querySelector(`option[value="${imageType}"]`);
        optionElement.selected = true;


    });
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