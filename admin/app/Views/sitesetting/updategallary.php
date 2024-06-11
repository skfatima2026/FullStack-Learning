<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<style>
    .form-horizontal .form-group {
        margin: 20px;
    }

    .btn {
        margin: 20px;
    }
</style>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Product   </h1>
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

                                <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatebrand/<?= $gallary['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Upload Image:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint"> Image Required in 700x400 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="image">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="image" id="image"  onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o" style="margin-top:-1em;"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name input-flat form-control" type="text" value="<?= $gallary['image'] ?>" readonly="readonly" placeholder="Browse Files" id="fileName">
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div> 
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Category:</label>
                                                    <div class="col-sm-8">
                                                     
                                                        <select class="form-control" id="category" name="category">
                                                <?php foreach ($category as $a) { ?>
                                                    <?php $selected = ($a['id'] == $gallary['category_id']) ? 'selected' : ''; ?>
                                                    <option value="<?= $a['id'] ?>" <?= $selected ?>>
                                                        <?= $a['name'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Product name:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 3 to 32 characters</span>

                                                        <input type="text" class="form-control  " id="name" name="name" placeholder="Enter Name"  value="<?= $gallary['name'] ?>" ></input>
                                                    <span id="name-error" class="name-error"  style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Description:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 100 to 400 characters</span>

                                                        <textarea class="form-control  " id="description" name="description" placeholder="Enter Description"  value="<?= $gallary['description'] ?>" ><?= htmlspecialchars($gallary['description']) ?></textarea>
                                                    <span id="description-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Subtitle:</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 70 to 96 characters</span>
                                                        <input type="text" class="form-control  " id="subtitle" name="subtitle" placeholder="Enter Subtitle"  value="<?= $gallary['subtitle'] ?>" ></input>
                                                        <span id="subtitle-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">  Title1 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 70 characters</span>

                                                        <input type="text" class="form-control  " id="item1" name="item1" placeholder="Enter item1"  value="<?= $gallary['item1'] ?>" ></input>
                                                        <span id="item1-error" class="item1-error"  style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Subtitle1 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 178 to 260 characters</span>

                                                        <textarea class="form-control  " id="subtitle1" name="subtitle1" placeholder="Enter subtitle1"  value="<?= $gallary['subitem1'] ?>" ><?= htmlspecialchars($gallary['subitem1']) ?></textarea>
                                                    <span id="subtitle1-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Title2 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 70 characters</span>

                                                        <input type="text" class="form-control  " id="item2" name="item2" placeholder="Enter item2"  value="<?= $gallary['item2'] ?>" ></input>
                                                    <span id="item2-error" class="item2-error"  style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label"> Subtitle2 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 178 to 260 characters</span>

                                                        <textarea class="form-control  " id="subtitle2" name="subtitle2" placeholder="Enter subtitle2"  value="<?= $gallary['subitem2'] ?>" ><?= htmlspecialchars($gallary['subitem2']) ?></textarea>
                                                    <span id="subtitle2-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title3 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 70 characters</span>

                                                        <input type="text" class="form-control  " id="item3" name="item3" placeholder="Enter item3"  value="<?= $gallary['item3'] ?>" ></input>
                                                    <span id="item3-error" class="item3-error"  style="display: none; color : red ; "></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Subtitle3 :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 178 to 260 characters</span>

                                                        <textarea class="form-control  " id="subtitle3" name="subtitle3" placeholder="Enter subtitle3"  value="<?= $gallary['subitem3'] ?>" ><?= htmlspecialchars($gallary['subitem3']) ?></textarea>
                                                    <span id="subtitle3-error" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                
                                </div>
                                <div class="form-group">
                                    <div class="col-sm-offset-3 col-sm-9">
                                        <button type="submit" class="btn btn-lg btn-primary" id="addData" name="addData"  style="margin-top:-10px;">Update</button>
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
            }else
            {
                $('#addData').removeAttr('disabled');
            }
            

            if (fileSize > maxFileSize) {
                $('#image-error').text("Image size exceeds the maximum allowed size (2MB).");
                $('#image-error').show(); 
                $('#image').val('');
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

                    if (width === 700 && height === 400) {
                        $('#image-error').hide(); 
                        $('#addData').removeAttr('disabled');
                    } else {
                        $('#image-error').text("Image dimensions must be 700x400.");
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

<script>
$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        var Pattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/; //description
       

        var name = $('#name').val();
        var nameMin = 3;
        var nameMax = 32;

        if (!Pattern.test(name)) {
            $('.name-error').show();
            $('.name-error').text("Invalid Product Name");
            return false;
        } else {
            $('.name-error').hide();
        }

        if (name.length < nameMin || name.length > nameMax) {
            $('.name-error').show();
            $('.name-error').text("Product name length must be between 3 to 32 characters");
            return false;
        } else {
            $('.name-error').hide();
        }

       
        var description = $('#description').val();
        var nameMin = 100;
        var nameMax = 400;

        if (!Pattern.test(description)) {
            $('#description-error').show();
            $('#description-error').text("Invalid  description");
            return false;
        } else {
            $('#description-error').hide();
        }

        if (description.length < nameMin || description.length > nameMax) {
            $('#description-error').show();
            $('#description-error').text("Product description length must be between 100 to 400 characters");
            return false;
        } else {
            $('#description-error').hide();
        }
        

        var subtitle = $('#subtitle').val();
        var nameMin = 70;
        var nameMax = 96;

        if (!Pattern.test(subtitle)) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Invalid  subtitle");
            return false;
        } else {
            $('#subtitle-error').hide();
        }

        if (subtitle.length < nameMin || subtitle.length > nameMax) {
            $('#subtitle-error').show();
            $('#subtitle-error').text("Product subtitle length must be between 70 to 96 characters");
            return false;
        } else {
            $('#subtitle-error').hide();
        }

        var item1 = $('#item1').val();
        var nameMin = 10;
        var nameMax = 70;

        if (!Pattern.test(item1)) {
            $('#item1-error').show();
            $('#item1-error').text("Invalid  item1");
            return false;
        } else {
            $('#item1-error').hide();
        }

        if (item1.length < nameMin || item1.length > nameMax) {
            $('#item1-error').show();
            $('#item1-error').text("Product item1 length must be between 10 to 70 characters");
            return false;
        } else {
            $('#item1-error').hide();
        }

        var subtitle1 = $('#subtitle1').val();
        var nameMin = 178;
        var nameMax = 260;

        if (!Pattern.test(item1)) {
            $('#subtitle1-error').show();
            $('#subtitle1-error').text("Invalid  subtitle1");
            return false;
        } else {
            $('#subtitle1-error').hide();
        }

        if (subtitle1.length < nameMin || subtitle1.length > nameMax) {
            $('#subtitle1-error').show();
            $('#subtitle1-error').text("Product subtitle1 length must be between 178 to 260 characters");
            return false;
        } else {
            $('#subtitle1-error').hide();
        }

        
        var item2 = $('#item2').val();
        var nameMin = 10;
        var nameMax = 70;

        if (!Pattern.test(item2)) {
            $('#item2-error').show();
            $('#item2-error').text("Invalid  item2");
            return false;
        } else {
            $('#item2-error').hide();
        }

        if (item2.length < nameMin || item2.length > nameMax) {
            $('#item2-error').show();
            $('#item2-error').text("Product item2 length must be between 10 to 70 characters");
            return false;
        } else {
            $('#item2-error').hide();
        }

        var subtitle2 = $('#subtitle2').val();
        var nameMin = 178;
        var nameMax = 260;

        if (!Pattern.test(subtitle2)) {
            $('#subtitle2-error').show();
            $('#subtitle2-error').text("Invalid  subtitle2");
            return false;
        } else {
            $('#subtitle2-error').hide();
        }

        if (subtitle2.length < nameMin || subtitle2.length > nameMax) {
            $('#subtitle2-error').show();
            $('#subtitle2-error').text("Product subtitle2 length must be between 178 to 260 characters");
            return false;
        } else {
            $('#subtitle2-error').hide();
        }
        var item3 = $('#item3').val();
        var nameMin = 10;
        var nameMax = 70;

        if (!Pattern.test(item3)) {
            $('#item3-error').show();
            $('#item3-error').text("Invalid  item3");
            return false;
        } else {
            $('#item3-error').hide();
        }

        if (item3.length < nameMin || item3.length > nameMax) {
            $('#item3-error').show();
            $('#item3-error').text("Product item3 length must be between 10 to 70 characters");
            return false;
        } else {
            $('#item3-error').hide();
        }

        var subtitle3 = $('#subtitle3').val();
        var nameMin = 178;
        var nameMax = 260;

        if (!Pattern.test(subtitle3)) {
            $('#subtitle3-error').show();
            $('#subtitle3-error').text("Invalid  subtitle3");
            return false;
        } else {
            $('#subtitle3-error').hide();
        }

        if (subtitle3.length < nameMin || subtitle3.length > nameMax) {
            $('#subtitle3-error').show();
            $('#subtitle3-error').text("Product subtitle3 length must be between 178 to 260 characters");
            return false;
        } else {
            $('#subtitle3-error').hide();
        }


    });
});
</script>

<body>
    <!-- <div class="input_fields_wrap">
    <button class="add_field_button">Add More Fields</button>
    <div><input type="text" name="mytext[]"></div>
	 -->
    </div>
</body>

</html>