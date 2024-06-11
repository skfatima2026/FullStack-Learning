<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>

<head>

    <!-- <link rel="stylesheet" href="/IconPicker/dist/iconpicker-1.5.0.css">
    <link rel="stylesheet" href="/IconPicker/dist/fontawesome-5.11.2/css/all.min.css"> -->


    <!-- <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css" /> -->
    <!-- Load the Latest Bootstrap 5 Stylesheet -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
    <!-- Load the Latest Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" />
    <!-- Load the Icon Picker's Stylesheet -->
    <link href="<?= ASSETSPATH ?>/css/iconpicker/bootstrapicons-iconpicker.css" rel="stylesheet" />
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1> Add Why Choose Us </h1>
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
                                <!-- <h4>Add Why choose us Setting</h4> -->    
                            </div>
                            <div class="card-body">
                                <div class="menu-upload-form">

                                   <form class="form-horizontal" action="<?= COMMON_DESIGN_PATH ?>/whychooseyouaddData" method="post" enctype="multipart/form-data" accept-charset="utf-8" id="editPackagingteam">
                                       <div class="row">
                                       <div class="form-group pull-right">
                                            <div class="col-sm-offset-3 col-sm-9">
                                                <button type="submit" class="btn center btn-lg btn-primary">Add</button>
                                            </div>
                                        </div>
                                       </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Title :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 10 to 15 characters</span>
                                                        <input type="text" class="form-control required" id="title" name="title" placeholder="Enter Title" required></input>
                                                        <span class="error-title" style="display: none; color : red ; "></span>
                                                   </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Subtitle :</label>
                                                    <div class="col-sm-8">
                                                    <span class="hint">Length required between 70 to 80 characters</span>
                                                        <input type="text" class="form-control required" id="subtitle" name="subtitle" placeholder="Enter Subtitle" required>
                                                        <span class="error-subtitle" style="display: none; color : red ; "></span>
                                                   </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div></div>
                                        
                                         <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Icon :</label>
                                                    <div class="col-sm-8">
                                                    <input type="text" name="icon" class="form-control iconpicker" placeholder="Icon Picker" aria-label="Icone Picker" aria-describedby="basic-addon1" required/>
                                                   </div>
                                                </div>
                                            </div> 
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-sm-4 control-label">Select Color :</label>
                                                    <div class="col-sm-8">
                                                    <input type="color" name="iconcolor" id="colorpicker"  value="#000000" required>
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

<?php include(INCLUDE_PATH . '/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load the Latest Bootstrap 5 Framework -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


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
            $('.error-title').text("title length must between 10 to 15 characters");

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
            $('.error-subtitle').text("Subtitle length must between 70 to 80 characters ");

            return false;
        } else {
            $('.error-subtitle').hide();
        }

        
    });
}); 
</script>


<?php include(INCLUDE_PATH . '/close.php'); ?>