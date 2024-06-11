<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        All Advertisements
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Advertisement</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= ADVERTISEMENT_PATH ?>">Advertisement</a></li>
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
                <a  href = "<?=ADVERTISEMENT_PATH?>/add_NewAdvertisement" method ="POST" class="btn btn-success btn-sm">Add Advertisement</a>  
                <a href="<?=ADVERTISEMENT_PATH?>/advertise_Due_Schedule/" class="btn btn-success btn-sm">Ending Soon Advertisements</a>
                <div class="col">
                    <div class="row-lg-12">
                        <div class="card alert">
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Subtitle</th>
                                            <th>Image</th>
                                            <th>Video</th>
                                            <th>Is_Image</th>
                                            <th>START</th>
                                            <th>END</th>
                                            <th>Status</th>
                                            <th>Allocate</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($Advertise as $AD){?>
                                            <tr>
                                                <td><?=$AD['id']?></td>
                                                <td><?=$AD['title']?></td>
                                                <td><?=$AD['subtitle']?></td>
                                                <td><?=$AD['ad_image']?></td>
                                                <td><?=$AD['ad_video']?></td>
                                                <td><?=$AD['is_image']?></td>
                                                <td><?=date("d-m-Y",strtotime($AD['ad_start']))?></td>
                                                <td><?=date("d-m-Y",strtotime($AD['ad_end']))?></td>
                                                <td>
                                                    <div>
                                                        <label class="switch">
                                                            <input type="checkbox" class="status_change ct_switch"
                                                                data-id="<?= $AD['id'] ?>"
                                                                value="<?= $AD['status'] ?>"
                                                                <?= $AD['status'] == 1 ? "checked" : "" ?>>
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td><a href="<?=ADVERTISEMENT_PATH?>/advertisement_Location/<?=$AD["id"]?>" class="btn btn-success btn-sm">Allocate</a></td>
                                                <td>&nbsp;&nbsp;
                                                    <a class="ti-pencil-alt" data-toggle="tooltip"
                                                    style="color: #00c0ef;" title="Edit!"
                                                    href="<?= ADVERTISEMENT_PATH ?>/update_Advertisement_Details/<?= $AD["id"]?>">
                                                    </a>&nbsp;&nbsp;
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

<script type="text/javascript">
$(document).on('change', '.status_change ', function() {
    if ($(this).is(":checked")) {
        var visibility = '1';
    } else {
        var visibility = '0';
    }
    var id = $(this).attr('data-id');
    $.ajax({
        type: "POST",
        url: "<?= ADVERTISEMENT_PATH ?>/change_advertisement_visibility",
        data: {
            'id': id,
            'visibility': visibility
        },
        success: function(data) {
            
        }
    });
});
</script>


<?php include(INCLUDE_PATH . "/footer.php") ?>

<?php include(INCLUDE_PATH . "/close.php"); ?>