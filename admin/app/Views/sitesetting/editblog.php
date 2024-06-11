<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<style>
    .form-horizontal .form-group {
        margin: 20px;
    }

    .btn {
        margin: 20px;
    }

    label {
        text-align: left;
    }
</style>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Blog </h1>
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
                        <div class="card alert" style="height: 110%;">
                            <div class="card-header">
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updateblogs/<?= $blogs['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">

                                        <div class="row">
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Main Blog Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 660x429 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="image">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="image" onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o" style="margin-top:-95%;"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat form-control" type="text" readonly="readonly" placeholder="Browse Files" value="<?=$blogs['image'] ?>" id="fileName">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Employee Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 183x183 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="empimage">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="empimage" id="empimage" onchange="displayempFileName(this)">
                                                                    <i class="fa fa-file-archive-o" style="margin-top:-95%;"></i>
                                                                    <div class="row fileuploadvalid"></div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat form-control" type="text" readonly="readonly" placeholder="Browse Files" id="empfileName" value="<?=$blogs['empimage'] ?>" >
                                                        </div>
                                                        <div class="empimage-error" id="empimage-error" style="color: red;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Blog Title :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 50 to 90 characters</span>
                                                        <textarea class="form-control " id="title" name="title" placeholder="Enter  Title" value="<?=$blogs['title'] ?>"  ><?= htmlspecialchars($blogs['title']) ?></textarea>
                                                        <span id="title-error" class="title-error" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style="text-align : right">TagLine :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 200 to 280 characters</span>

                                                        <div class=""><textarea  id="tag" name="tag" class="form-control"  placeholder="Enter Tagline" value="<?=$blogs['tagline']?>"><?= htmlspecialchars($blogs['tagline']) ?></textarea></div>
                                                        <span id="tag-error" class="tag-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style="text-align : right">SubTitle :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 100 to 150 characters</span>

                                                        <div class=""><textarea id="subtitle" name="subtitle" class="form-control"  placeholder="Enter Subtitle" value="<?=$blogs['subtitle'] ?>"><?= htmlspecialchars($blogs['subtitle']) ?></textarea></div>
                                                        <span id="subtitle-error" class="subtitle-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style="text-align : right">Blog Date: </label>
                                                    <div class="col-sm-8">
                                                        <span id="date-error" class="date-error" style="display: none; color : red ; "></span>
                                                        <div class=""><input type="date" id="date" name="date" class="form-control" style="width:350px; height: 40px;" value="<?=$blogs['date'] ?>" required></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">

                                           
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Description:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 1000 to 1500 characters</span>

                                                        <textarea class="form-control required" id="description" name="description" placeholder="Enter Description" value="<?=$blogs['description']?>"><?= htmlspecialchars($blogs['description']) ?></textarea>
                                                        <span id="description-error" class="description-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style="text-align : right"> Employee Position :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 50 characters</span>

                                                        <div class=""><input type="text" id="position" name="position" class="form-control"  placeholder="Enter Position" value="<?=$blogs['empposition'] ?>"></div>
                                                        <span id="position-error" class="position-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Category : </label>
                                                    <div class="col-sm-8">
                                                        <!-- <select class="form-control" id="category" name="category" required>
                                                            <?php foreach ($blogcategory as $a) { ?>

                                                                <option value="<?= $a['id'] ?>"> <?= $a['name'] ?></option>

                                                            <?php } ?>
                                                        </select> -->

                                            <select class="form-control" id="category" name="category">
                                                <?php foreach ($blogcategory as $a) { ?>
                                                    <?php $selected = ($a['id'] == $blogs['category_id']) ? 'selected' : ''; ?>
                                                    <option value="<?= $a['id'] ?>" <?= $selected ?>>
                                                        <?= $a['name'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label" style="text-align : right">Employee Name : </label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 2 to 50 characters</span>

                                                        <div class=""><input type="text" id="empname" name="empname" class="form-control" placeholder="Enter Name" value="<?=$blogs['empname'] ?>"></div>
                                                        <span id="name-error" class="name-error" style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                </div>


                            </div>
                            <div class="form-group">
                                <div class="col-sm-offset-3 col-sm-9">
                                    <button type="submit" class="btn btn-lg btn-primary"  id="subbutton"  class="subbutton"  style="margin-top:-10px; margin-left:30%">Update</button>
                                </div>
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
<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script>
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>
<script>
    function displayempFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('empfileName').value = fileName;
        }
    }
</script>

<body>
    <!-- <div class="input_fields_wrap">
    <button class="add_field_button">Add More Fields</button>
    <div><input type="text" name="mytext[]"></div>
	 -->
    </div>
    <script>
        $(document).ready(function() {
            $('button[type="submit"]').click(function() {

               

              

                var Pattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
                var titleValue = $('#title').val();
                var minLength1 = 50;
                var maxLength1 = 90;


                if (!Pattern.test(titleValue)) {
                    $('#title-error').show();
                    $('#title-error').text("Invalid Title");
                    return false;
                } else {
                    $('#title-error').hide();
                }
                if (titleValue.length < minLength1 || titleValue.length > maxLength1) {
                    $('#title-error').show();
                    $('#title-error').text("Title length must be between 50 to 90 letters");
                    return false;
                } else {
                    $('#title-error').hide();
                }

                var tagValue = $('#tag').val();
                var minLength = 200;
                var maxLength = 280;

                if (!Pattern.test(tagValue)) {
                    $('#tag-error').show();
                    $('#tag-error').text("Invalid TagLine");
                    return false;
                } else {
                    $('#tag-error').hide();
                }
                if (tagValue.length < minLength || tagValue.length > maxLength) {
                    $('#tag-error').show();
                    $('#tag-error').text("TagLine length must be between 200 to 280 letters");
                    return false;
                } else {
                    $('#tag-error').hide();
                }

                var subtitleValue = $('#subtitle').val();
                var minLength = 100;
                var maxLength = 150;

                if (!Pattern.test(subtitleValue)) {
                    $('#subtitle-error').show();
                    $('#subtitle-error').text("Invalid subtitle");
                    return false;
                } else {
                    $('#subtitle-error').hide();
                }
                if (subtitleValue.length < minLength || subtitleValue.length > maxLength) {
                    $('#subtitle-error').show();
                    $('#subtitle-error').text("subtitle length must be between 100 to 150 letters");
                    return false;
                } else {
                    $('#subtitle-error').hide();
                }

                var descriptionValue = $('#description').val();
                var minLength = 1000;
                var maxLength = 1500;


                if (!Pattern.test(descriptionValue)) {
                    $('#description-error').show();
                    $('#description-error').text("Invalid description");
                    return false;
                } else {
                    $('#description-error').hide();
                }
                if (descriptionValue.length < minLength || descriptionValue.length > maxLength) {
                    $('#description-error').show();
                    $('#description-error').text("Description length must be between 1000 to 1500 letters");
                    return false;
                } else {
                    $('#description-error').hide();
                }

                var positionValue = $('#position').val();
                var minLength = 2;
                var maxLength = 50;

                if (!Pattern.test(positionValue)) {
                    $('#position-error').show();
                    $('#position-error').text("Invalid position");
                    return false;
                } else {
                    $('#position-error').hide();
                }
                if (positionValue.length < minLength || positionValue.length > maxLength) {
                    $('#position-error').show();
                    $('#position-error').text("position length must be between 2 to 50 letters");
                    return false;
                } else {
                    $('#subtitle-error').hide();
                }


                var empnameValue = $('#empname').val();
                var minLength = 2;
                var maxLength = 50;

                if (!Pattern.test(empnameValue)) {
                    $('#name-error').show();
                    $('#name-error').text("Invalid name");
                    return false;
                } else {
                    $('#name-error').hide();
                }

                if (empnameValue.length < minLength || empnameValue.length > maxLength) {
                    $('#name-error').show();
                    $('#name-error').text("name length must be between 2 to 50 letters");
                    return false;
                } else {
                    $('#name-error').hide();
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#empimage').change(function() {
                var input = this;

                var allowedExtensions = ["jpg", "jpeg", "png", "webp"];
                var maxFileSize = 2 * 1024 * 1024; // 4 MB

                if (input.files && input.files[0]) {
                    var file = input.files[0];
                    var fileName = file.name;
                    var fileSize = file.size;
                    var fileExtension = fileName.split('.').pop().toLowerCase();

                    if (!allowedExtensions.includes(fileExtension)) {
                        $('#empimage-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg,.webp).");
                        $('#empimage-error').show();
                        $('#empimage').val('');
                        $('#subbutton').attr('disabled','disabled')
                        return;
                    } else {
                        $('#subbutton').removeAttr('disabled')
                    }

                    if (fileSize > maxFileSize) {
                        $('#empimage-error').text("Image size exceeds the maximum allowed size (2MB).");
                        $('#empimage-error').show();
                        $('#empimage').val('');
                        $('#subbutton').attr('disabled','disabled')
                        return;
                    }
                    else{
                        $('#subbutton').removeAttr('disabled')
                    }

                    var reader = new FileReader();

                    reader.onload = function(e) {
                        var image = new Image();
                        image.src = e.target.result;

                        image.onload = function() {
                            var width = this.width;
                            var height = this.height;

                            if (width === 183 && height === 183) {
                                $('#empimage-error').hide(); // Hide the error message
                                $('#subbutton').removeAttr('disabled')

                            } else {
                                $('#empimage-error').text("Image dimensions must be 183x183 .");
                                $('#empimage-error').show();
                                $('#empimage').val('');
                                $('#subbutton').attr('disabled','disabled')

                            }
                        };
                    };

                    reader.readAsDataURL(file);
                } else {
                    $('#empimage-error').text("Please upload an image.");
                    $('#empimage-error').show();
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#image').change(function() {
                var input = this;

                var allowedExtensions = ["jpg", "jpeg", "png", "webp"];
                var maxFileSize = 2 * 1024 * 1024; // 4 MB

                if (input.files && input.files[0]) {
                    var file = input.files[0];
                    var fileName = file.name;
                    var fileSize = file.size;
                    var fileExtension = fileName.split('.').pop().toLowerCase();

                    if (!allowedExtensions.includes(fileExtension)) {
                        $('#image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg,.webp).");
                        $('#image-error').show();
                        $('#image').val('');
                        $('#subbutton').attr('disabled','disabled')
                        return;
                    }
                    else{
                        $('#subbutton').removeAttr('disabled')

                    }

                    if (fileSize > maxFileSize) {
                        $('#image-error').text("Image size exceeds the maximum allowed size (2MB).");
                        $('#image-error').show();
                        $('#image').val('');
                        $('#subbutton').attr('disabled','disabled')

                        return;
                    }else{
                        $('#subbutton').removeAttr('disabled')

                    }

                    var reader = new FileReader();

                    reader.onload = function(e) {
                        var image = new Image();
                        image.src = e.target.result;

                        image.onload = function() {
                            var width = this.width;
                            var height = this.height;

                            if (width === 660 && height === 429) {
                                $('#image-error').hide(); // Hide the error message
                                $('#subbutton').removeAttr('disabled')

                            } else {
                                $('#image-error').text("Image dimensions must be 660x429.");
                                $('#image-error').show();
                                $('#image').val('');
                                $('#subbutton').attr('disabled','disabled')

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

</body>