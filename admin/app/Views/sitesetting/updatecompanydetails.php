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
                            <h1>Update Company Details </h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">

                                <!--    <li class="active">Data Table</li>-->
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
                                <!-- <h4>Update Company Details </h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatecomanydetails/<?= $company['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Name :</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" name="name" value="<?= $company['name'] ?>" required>
                                                        <span class="error-name" style="display: none;color :red;">Required</span>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Tagline :</label>
                                                    <div class="col-sm-8">
                                                        <span class="hint">Length required between 20 to 25 characters</span>

                                                        <input type="text" class="form-control" name="tagline" id="tagline" value="<?= $company['tagline'] ?>" required>
                                                        <span class="error-title" style="display: none;color :red;">Tagline length between 20 to 25 characters</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Email :</label>
                                                    <div class="col-sm-8">
                                                        <input type="email" class="form-control" name="email" value="<?= $company['email'] ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Company Logo :</label>
                                                    <div class="col-sm-8">
                                                        <span class="hint"> Image Required in 190x190 Dimensions</span>

                                                        <div class="form-control file-input dark-browse-input-box">
                                                            <label for="image">
                                                                <span class="btn btn-danger dark-input-button image-custom">
                                                                    <input type="file" name="logo" id="image" value="<?= $company['logo'] ?>" onchange="displayFileName(this)">
                                                                    <i class="fa fa-file-archive-o"></i>
                                                                    <div class="row fileuploadvalid">
                                                                    </div>
                                                                </span>
                                                            </label>
                                                            <input class="file-name form-control input-flat" type="text" id="fileName" readonly="readonly" placeholder="Browse Files" value="<?= $company['logo'] ?>" required>
                                                        </div>
                                                        <div class="error-message" id="image-error" style="color: red;"></div> <!-- Add this line -->
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Contact Number :</label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control" type="tel" id="mobile" name="contactno" pattern="[0-9]{10}" placeholder="Enter your mobile number" value="<?= $company['contactno'] ?>" required>
                                                        <span class="error-message" id="mobile-no" style="display: none">10-Digit Mobile Number Require</span>

                                                    </div>
                                                </div>
                                            </div>
                                            <?php $time = $company['officetime'] ?>
                                            <?php
                                            // Assuming $time holds the time range "09:00 - 09:00"
                                            $timeRange = explode(" - ", $time);

                                            $start_time = $timeRange[0]; // Extracting start time
                                            $end_time = $timeRange[1];   // Extracting end time
                                            ?>

                                            <div class="col-md-6">
                                                <div class="form-group">

                                                    <label for="start_time">Office Start Time:</label>
                                                    <input type="time" id="start_time" name="start_time" value="<?= $start_time ?>">

                                                    <label for="end_time">Office End Time:</label>
                                                    <input type="time" id="end_time" name="end_time" value="<?= $end_time ?>">
                                                </div>
                                                <p id="error_message" style="color: red; display: none;">Start and End times cannot be the same.</p>
                                                <p id="error_difference_message" style="color: red; display: none;">Time difference must be 1 hours.</p>
                                            </div>
                                        </div>




                                        <div class="row">
                                            <?php
                                            // Assuming $workingday holds a string like "Monday - Saturday"
                                            $workingday =  $company['workingday'];
                                            $workingDays = explode(" - ", $workingday);

                                            $startDay = $workingDays[0]; // Extracting the start day
                                            $endDay = $workingDays[1];   // Extracting the end day
                                            ?>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Working Days:</label>
                                                    <div class="col-sm-8">
                                                        <label for="day1" class="col-sm-6 control-label">Start Working Day:</label>
                                                        <div class="col-sm-6">
                                                            <select name="day1" id="day1" class="form-control">
                                                                <option value="Monday" <?= ($startDay === 'Monday') ? 'selected' : '' ?>>Monday</option>
                                                                <option value="Tuesday" <?= ($startDay === 'Tuesday') ? 'selected' : '' ?>>Tuesday</option>
                                                                <option value="Wednesday" <?= ($startDay === 'Wednesday') ? 'selected' : '' ?>>Wednesday</option>
                                                                <option value="Thursday" <?= ($startDay === 'Thursday') ? 'selected' : '' ?>>Thursday</option>
                                                                <option value="Friday" <?= ($startDay === 'Friday') ? 'selected' : '' ?>>Friday</option>
                                                                <option value="Saturday" <?= ($startDay === 'Saturday') ? 'selected' : '' ?>>Saturday</option>
                                                            </select>
                                                        </div>
                                                        <label for="day2" class="col-sm-6 control-label">End Working Day:</label>
                                                        <div class="col-sm-6">
                                                            <select name="day2" id="day2" class="form-control">
                                                                <option value="Monday" <?= ($endDay === 'Monday') ? 'selected' : '' ?>>Monday</option>
                                                                <option value="Tuesday" <?= ($endDay === 'Tuesday') ? 'selected' : '' ?>>Tuesday</option>
                                                                <option value="Wednesday" <?= ($endDay === 'Wednesday') ? 'selected' : '' ?>>Wednesday</option>
                                                                <option value="Thursday" <?= ($endDay === 'Thursday') ? 'selected' : '' ?>>Thursday</option>
                                                                <option value="Friday" <?= ($endDay === 'Friday') ? 'selected' : '' ?>>Friday</option>
                                                                <option value="Saturday" <?= ($endDay === 'Saturday') ? 'selected' : '' ?>>Saturday</option>
                                                            </select>
                                                        </div>
                                                        <span id="error_workingday" style="color: red; display: none;">Start and End day cannot be the same.</span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Twitter:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="twitter_status" name="twitter_status" class="status_change ct_switch" value="<?= $company['twitter_status'] ?>" <?= $company['twitter_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Twitter Link: </label>
                                                    <div class="col-sm-8">
                                                        <span id="twitter-error" style="display: none; color : red ;"></span>
                                                        <input class="form-control required" type="text" id="twitter_link" value="<?= $company['twitter'] ?>" name="twitter_link" placeholder="Enter Twitter Link" required>
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Facebook:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="facebook_status" name="facebook_status" class="status_change ct_switch" value="<?= $company['facebook_status'] ?>" <?= $company['facebook_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Facebook Link:</label>
                                                    <div class="col-sm-8">
                                                        <span id="facebook-error" class="facebook-error" style="display: none; color : red ;"></span>

                                                        <input class="form-control required" id="facebook_link" type="text" value="<?= $company['facebook'] ?>" name="facebook_link" placeholder="Enter FB Link" required>
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">LinkedIn:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="linkedin_status" name="linkedin_status" class="status_change ct_switch" value="<?= $company['linkedin_status'] ?>" <?= $company['linkedin_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">LinkedIn Link:</label>
                                                    <div class="col-sm-8">
                                                        <span id="linkedIn-error" style="display: none; color : red ;"></span>
                                                        <input class="form-control required" type="text" id="linkedin_link" value="<?= $company['linkedin'] ?>" name="linkedin_link" placeholder="Enter Linkedin Link" required>
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Instagram:</label>
                                                    <label class="switch">
                                                        <input type="checkbox" id="google_status" name="google_status" class="status_change ct_switch" value="<?= $company['google_status'] ?>" <?= $company['google_status'] == 1 ? "checked" : "" ?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Instagram Link:</label>
                                                    <div class="col-sm-8">
                                                        <span id="insta-error" class="insta-error" style="display: none; color : red ;"></span>

                                                        <input class="form-control required" type="text" id="instagram_link" value="<?= $company['google'] ?>" name="google_link" placeholder="Enter instagram Link" required>
                                                        <!-- <input id="sub_Name" pattern="[a-zA-Z]*" class="form-control required" type="text" value="" name="sub_Name" placeholder="Enter Sub Name" required> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Address :</label>
                                                    <div class="col-sm-8">
                                                    <span class="imagehint">Length required between 5 to 250 characters</span>

                                                        <input class="form-control required" type="text" id="address" value="<?= $company['address'] ?>" name="address" placeholder="Enter address" required>
                                                        <span id="error-address" class="error-address" style="display: none; color : red ;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </div>

                                <div class="row">
                                    <div class="form-group">
                                        <div class="col-sm-offset-3 col-sm-9">
                                            <button type="submit" id="addData" name="addData" class="btn btn-lg btn-primary">Update</button>
                                        </div>
                                    </div>
                                </div>


                                </form>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->

            </div><!-- /# main content -->
        </div><!-- /# container-fluid -->
    </div><!-- /# main -->
</div><!-- /# content wrap -->
<script>
    function displayFileName(input) {
        if (input.files && input.files[0]) {
            var fileName = input.files[0].name;
            document.getElementById('fileName').value = fileName;
        }
    }
</script>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // $('#mobile').on('input', function() {
        //     var mobileValue = $(this).val();
        //     var pattern = /^[6-9]\d{9}$/;

        //     if (pattern.test(mobileValue)) {
        //         $('.error-message').hide();
        //     } else {
        //         $('.error-message').show();
        //     }
        // });

        // $('#experience').on('input', function() {
        //     var expValue = $(this).val();
        //     var exp = /^[0-9+\.]+$/;

        //     if (!exp.test(expValue)) {
        //         $('.error-experience').show();
        //     } else {
        //         $('.error-experience').hide();
        //     }
        // });

        $('#address').on('input', function() {
    var address = $(this).val();
    var Pattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;

    if (!Pattern.test(address)) {
        $('.error-address').show();
        $('.error-address').text("Invalid Address");
        return false;
    } else {
        $('.error-address').hide();
    }

    if (address.length < 5 || address.length > 250) {
        $('.error-address').show();
        $('.error-address').text("Address length must be between 5 to 250 characters");
        return false;
    } else {
        $('.error-address').hide();
    }
});
        $('button[type="submit"]').click(function() {
            var mobileValue = $('#mobile').val();
            var pattern = /^[6-9]\d{9}$/;            
            var taglineValue = $('#tagline').val();
            var minLength = 20;
            var maxLength = 25;
            // var experience = $('#experience').val();
            var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
            var insta = $('#instagram_link').val();
            var fb = $('#facebook_link').val();
            var tw = $('#twitter_link').val();
            var linkedin = $('#linkedin_link').val();

            var name = $('#name').val();
            var namepattern = /\S+/;
            if (!namepattern.test(name)) {
                $('.error-name').show();
                return false;
            } else {
                $('.error-name').hide();
            }

            if (!pattern.test(mobileValue)) {
                $('#mobile-no').show();
                $('#mobile-no').text("Invalide Contact Number");

                return false;
            } else {
                $('#mobile-no').hide();
            }

            var startDay = $('#day1').val();
            var endDay = $('#day2').val();
            if (startDay === endDay) {
                // console.log(startDay);

                $('#error_workingday').show();
                return false;
            } else {
                // console.log(startDay);

                $('#error_workingday').hide();
            }

            if (!titlePattern.test(taglineValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide tagline  ");
                return false;
            } else {
                $('.error-title').hide();
            }
            if (taglineValue.length < minLength || taglineValue.length > maxLength) {
                $('.error-title').show();
                return false;
            } else {
                $('.error-title').hide();
            }

            var startTime = $('#start_time').val();
            var endTime = $('#end_time').val();

            var start = new Date('01/01/2000 ' + startTime);
            var end = new Date('01/01/2000 ' + endTime);

            var differenceInHours = Math.abs(end - start) / 36e5; // Difference in hours

            if (startTime === endTime) {
                $('#error_message').show();
                $('#error_difference_message').hide();
                return false;
            } else if (differenceInHours <= 1) {
                $('#error_difference_message').show();
                $('#error_message').hide();
                return false;
            } else {
                $('#error_message').hide();
                $('#error_difference_message').hide();
                return true; // Allow form submission
            }


            var patt = /^https?:\/\/(?:www\.)?twitter\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
            if (!patt.test(tw)) {
                $('#twitter-error').show();
                $('#twitter-error').text("Invalid Twitter Link");
                return false;
            } else {
                $('#twitter-error').hide();

            }

            var patf = /^https?:\/\/(?:www\.)?facebook\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;

            if (!patf.test(fb)) {
                $('#facebook-error').show();
                $('#facebook-error').text("Invalid  Facebook Link");
                return false;
            } else {
                $('#facebook-error').hide();
            }

            var patl = /^https?:\/\/(?:www\.)?linkedin\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
            if (!patl.test(linkedin)) {
                $('#linkedIn-error').show();
                $('#linkedIn-error').text("Invalid LinkedIn Link");
                return false;
            } else {
                $('#linkedIn-error').hide();
            }
            var pati = /^https?:\/\/(?:www\.)?instagram\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;
            if (!pati.test(insta)) {
                $('#insta-error').show();
                $('#insta-error').text("Invalid Instagram Link");
                return false;
            } else {
                $('#insta-error').hide();
            }



            var patf = /^https?:\/\/(?:www\.)?facebook\.com\/(?!(?:\w)*(\.\w{2,4})?\/?$).+$/i;

            if (!patf.test(fb)) {
                $('#facebook-error').show();
                $('#facebook-error').text("Invalid  Facebook Link");
                return false;
            } else {
                $('#facebook-error').hide();
            }

        });
    });
</script>

<script type="text/javascript">
    $(document).on('change', '#twitter_status', function() {
        if ($(this).is(":checked")) {
            //   alert('checked');

            $('#twitter_status').val("1");
            console.log($(this).val());
        } else {

            // alert('unchecked');
            $('#twitter_status').val("0");
            console.log($(this).val());

        }
    });
</script>

<script type="text/javascript">
    $(document).on('change', '#facebook_status', function() {
        if ($(this).is(":checked")) {
            $('#facebook_status').val("1");
            console.log($(this).val());


        } else {
            // alert('unchecked');
            $('#facebook_status').val("0");
            console.log($(this).val());


        }

    });
</script>
<script type="text/javascript">
    $(document).on('change', '#google_status', function() {
        if ($(this).is(":checked")) {
            $('#google_status').val("1");
            console.log($(this).val());


        } else {
            // alert('unchecked');
            $('#google_status').val("0");
            console.log($(this).val());
        }

    });
</script>
<script type="text/javascript">
    $(document).on('change', '#linkedin_status', function() {
        if ($(this).is(":checked")) {
            $('#linkedin_status').val("1");
            console.log($(this).val());


        } else {
           // alert('unchecked');
            $('#linkedin_status').val("0");
            console.log($(this).val());

        }

    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#image').change(function() {
            var input = this;

            var allowedExtensions = ["jpg", "jpeg", "png"];
            var maxFileSize = 4 * 1024 * 1024; // 4 MB

            if (input.files && input.files[0]) {
                var file = input.files[0];
                var fileName = file.name;
                var fileSize = file.size;
                var fileExtension = fileName.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(fileExtension)) {
                    $('#image-error').text("Invalid file extension. Please upload an image with extension only (.png, .jpeg, .jpg).");
                    $('#image-error').show();
                    $('#image').val('');
                    $('#addData').attr('disabled', 'disabled');

                    return;
                } else {
                    $('#addData').removeAttr('disabled');

                }

                if (fileSize > maxFileSize) {
                    $('#image-error').text("Image size exceeds the maximum allowed size (4MB).");
                    $('#image-error').show();
                    $('#image').val('');
                    $('#addData').attr('disabled', 'disabled');

                    return;
                } else {
                    $('#addData').removeAttr('disabled');

                }

                var reader = new FileReader();

                reader.onload = function(e) {
                    var image = new Image();
                    image.src = e.target.result;

                    image.onload = function() {
                        var width = this.width;
                        var height = this.height;

                        if (width === 190 && height === 190) {
                            $('#image-error').hide(); // Hide the error message
                            $('#addData').removeAttr('disabled');

                        } else {
                            $('#image-error').text("Image dimensions must be 190x190.");
                            $('#image-error').show(); // Show the error message
                            $('#image').val('');
                            $('#addData').attr('disabled', 'disabled');

                        }
                    };
                };

                reader.readAsDataURL(file);
            } else {
                $('#image-error').text("Please upload an image.");
                $('#image-error').show(); // Show the error message
            }
        });
    });
</script>

<?php include(INCLUDE_PATH . '/footer.php');
include(INCLUDE_PATH . '/close.php'); ?>