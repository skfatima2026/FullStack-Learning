<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        Update Banner
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Banner</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= BANNER_PATH ?>">Banner</a></li>
                                <li><a>Update Banner</a></li>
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
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card alert">
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <a href="<?=BANNER_PATH?>" class="btn btn-danger float-end">BACK</a>

                                    <form action="<?=BANNER_PATH?>/updateBannerDetails/<?=$ID?>" method="POST" enctype="multipart/form-data" >
                                    <br><br>
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input id="title" type="text" pattern ="^[a-zA-Z_]*$" minlength ="2" maxlength="20" placeholder="Enter Title" name="Title" class="form-control">
                                        <span id="title_error"></span>  
                                    </div>
                                    <div class="form-group">
                                        <label>Subtitle</label>
                                        <input id="subtitle" type="text" pattern ="^[a-zA-Z_]*$" minlength ="2" maxlength="20" placeholder="Enter Subtitle" name="Subtitle" class="form-control">
                                        <span id="subtitle_error"></span>  
                                    </div>
                                    <div class="form-group">
                                        <div class="Image bar">Select Image 
                                            <input id = "image" type="file" pattern = "(?i)\.(jpg|png|gif)$" class="form-control" id="Image" name="image" required>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="form-group">
                                        <button onclick = "return errorMessage()" type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                    </form>
                                </table>
                            </div> 
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
            </div><!-- /# main content -->
        </div><!-- /# container-fluid -->
    </div><!-- /# main -->
</div><!-- /# content wrap -->


<script>
$(document).ready(function(){
 var imgWidth = $('#Image').width();
 var imgHeight = $('#Image').height();
 if(imgWidth > 400 || imgHeight > 200){
 alert('Your image is too big, it must be less than 200x400');
}
});
</script>

<script type="text/javascript">

function errorMessage() {
    var title_error = document.getElementById("title_error")
    var subtitle_error = document.getElementById("subtitle_error")
    if ((document.getElementById("title").value)) 
    {
        title_error.textContent = ""
        
    } else {

        title_error.textContent = "Please enter a valid title"
        title_error.style.color = "red"
    }

    if ((document.getElementById("subtitle").value)) 
    {
        subtitle_error.textContent = ""
        return true;
        
    } else {

        subtitle_error.textContent = "Please enter a valid subtitle"
        subtitle_error.style.color = "red"
        return false;
    }

}
</script>



<?php include(INCLUDE_PATH . "/footer.php") ?>

<?php include(INCLUDE_PATH . "/close.php"); ?>