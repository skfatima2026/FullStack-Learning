<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Why Choose Us  </h1>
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
                                <!-- <h4>Update Why choose you Setting</h4> -->
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/updatewhychooseyou/<?= $why['id'] ?>" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">
                                
                                        
                                        </div> <div class="row">
                                       <div class="form-group" >
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn btn-lg btn-primary" style="margin-bottom:10px;">Update</button>
                                            </div>
                                        </div>
                                       </div>
                                        <div class="row">
                                            <div class="col-md-6" style="margin-bottom:10px;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 15 characters</span>
                                                        <input type="text" class="form-control required" id="title" name="title" placeholder="Enter Title" value="<?= $why['title'] ?>" required></textarea>
                                                        <span class="error-title" style="display: none; color : red ; ">title length must between 10 to 20 letters</span>
                                                   </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6" style="margin-bottom:10px;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Subtitle :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 70 to 80 characters</span>

                                                        <input type="text" class="form-control required"  id="subtitle" name="subtitle" placeholder="Enter Subtitle" value="<?= $why['subtitle'] ?>" required>
                                                        <span class="error-subtitle" style="display: none; color : red ; ">Subtitle length must between 70 to 80 characters</span>
                                                   </div>
                                                </div>
                                            </div>

                                        </div>
                                        
                                         <div class="row">
                                            <div class="col-md-6" style="margin-bottom:10px;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Icon :</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" name="icon" class="form-control iconpicker" placeholder="Icon Picker" aria-label="Icone Picker" aria-describedby="basic-addon1" value="<?= $why['icon'] ?>" required/>
                                                   </div>
                                                </div>
                                            </div> 
                                            <div class="col-md-6" style="margin-bottom:10px;">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Color :</label>
                                                    <div class="col-sm-8">
                                                    <input type="color" name="iconcolor" id="colorpicker"  value="<?= $why['iconcolor'] ?>" required >
                                                   </div>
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
<script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script>
<script>
    // initialize the icon picker and done
    $(".iconpicker").iconpicker({
        // customize the icon picker with the following options
        // THANKS FOR WATCHING!
        title: "My Icon Picker",
        selected: false,
        defaultValue: false,
        placement: "bottom",
        collision: "none",
        animation: true,
        hideOnSelect: true,
        showFooter: true,
        searchInFooter: false,
        mustAccept: false,
        selectedCustomClass: "bg-primary",
        fullClassFormatter: function(e) {
            return e;
        },
        input: "input,.iconpicker-input",
        inputSearch: false,
        container: false,
        component: ".input-group-addon,.iconpicker-component",
        templates: {
            popover: '<div class="iconpicker-popover popover" role="tooltip"><div class="arrow"></div>' +
                '<div class="popover-title"></div><div class="popover-content"></div></div>',
            footer: '<div class="popover-footer"></div>',
            buttons: '<button class="iconpicker-btn iconpicker-btn-cancel btn btn-default btn-sm">Cancel</button>' +
                ' <button class="iconpicker-btn iconpicker-btn-accept btn btn-primary btn-sm">Accept</button>',
            search: '<input type="search" class="form-control iconpicker-search" placeholder="Type to filter" />',
            iconpicker: '<div class="iconpicker"><div class="iconpicker-items"></div></div>',
            iconpickerItem: '<a role="button" href="javascript:;" class="iconpicker-item"><i></i></a>',
        },
    });
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1VDDWMRSTH"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag("js", new Date());
    gtag("config", "G-1VDDWMRSTH");
</script>
<script src="/IconPicker/dist/iconpicker-1.5.0.js"></script>
<script>
    try {
        fetch(
                new Request(
                    "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js", {
                        method: "HEAD",
                        mode: "no-cors"
                    }
                )
            )
            .then(function(response) {
                return true;
            })
            .catch(function(e) {
                var carbonScript = document.createElement("script");
                carbonScript.src =
                    "//cdn.carbonads.com/carbon.js?serve=CK7DKKQU&placement=wwwjqueryscriptnet";
                carbonScript.id = "_carbonads_js";
                document.getElementById("carbon-block").appendChild(carbonScript);
            });
    } catch (error) {
        console.log(error);
    }
</script>

<script>

$(document).ready(function() {
    $('button[type="submit"]').click(function() {
        
        var titleValue = $('#title').val();
        var title = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        var minLength = 10;
        var maxLength = 15;

        var subtitleValue = $('#subtitle').val();
        var subtitle = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        var minLength2 = 70;
        var maxLength2 = 80;

        if (!title.test(titleValue)) {
                $('.error-title').show();
                $('.error-title').text("Invalide Title ");
                return false;
            } else {
                $('.error-title').hide();
            }

            if ( titleValue.length < minLength || titleValue.length > maxLength) {
            $('.error-title').show();
            $('.error-title').text("Title length must between 10 to 15 characters");

            return false;
        } else {
            $('.error-title').hide();
        }


            if (!subtitle.test(subtitleValue)) {
                $('.error-subtitle').show();
                $('.error-subtitle').text("Invalide Subtitle ");
                return false;
            } else {
                $('.error-subtitle').hide();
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