<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        Ending Soon Ads
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Ending Soon Advertisements</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= ADVERTISEMENT_PATH ?>">Advertisement</a></li>
                                <li><a >Ending Soon Advertisements</a></li>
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
                <div class="col">
                    <div class="row-lg-12">
                        <div class="card alert">
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                <a href="<?=ADVERTISEMENT_PATH?>" class="btn btn-danger float-end">BACK</a>
                                    <br><br>
                                    <thead>
                                        <title>
                                            Ending Soon Advertisements
                                        </title>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Subtitle</th>
                                            <th>Image</th>
                                            <th>Video</th>
                                            <th>Is_Image</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($DueAds as $AD){?>
                                            <tr>
                                                <td><?=$AD->id?></td>
                                                <td><?=$AD->title?></td>
                                                <td><?=$AD->subtitle?></td>
                                                <td><?=$AD->ad_image?></td>
                                                <td><?=$AD->ad_video?></td>
                                                <td><?=$AD->is_image?></td>
                                                </td>
                                            </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
            </div><!-- /# main content -->
        </div><!-- /# container-fluid -->
    </div><!-- /# main -->
</div><!-- /# content wrap -->



<?php include(INCLUDE_PATH . "/footer.php") ?>

<?php include(INCLUDE_PATH . "/close.php"); ?>