<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        Allocated Locations to Ad
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Allocated Locations for Advertisement </h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= ADVERTISEMENT_PATH ?>">Advertisement</a></li>
                                <li><a>Allocated Locations for Advertisement </a></li>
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
                        <div class="pull-right">
                                <a class="btn btn-success btn-flat m-b-10 m-l-5" style="margin-right:15px!important"
                                    href="<?= ADVERTISEMENT_PATH ?>/addlocation/<?= $ad_id?>">Allocate Location for Ad
                                </a>
                                <br><br>     
                            </div>
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">  
                                <a href="<?=ADVERTISEMENT_PATH?>" class="btn btn-danger float-end">BACK</a> 
                                    <br><br>        
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>LOCATION_NAME</th>
                                            <th>STATUS</th>
                                            <th>DELETELOCATION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <?php if(!empty($Advertise_Location)){
                                            foreach($Advertise_Location as $row){
                                            ?>
                                            <tr>
                                                <td><?=$row['id']?></td>
                                                <td><?=$row['location_name']?></td>
                                                <td>
                                                    <div>
                                                        <label class="switch">
                                                            <input type="checkbox" class="status_change ct_switch"
                                                                data-id="<?= $row['id'] ?>"
                                                                value="<?= $row['status'] ?>"
                                                                <?= $row['status'] == 1 ? "checked" : "" ?>>
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td><a onclick="deleteLocation('<?= ADVERTISEMENT_PATH ?>/remove_Advertisement_Location/<?= $row['id'] ?>')" class="btn btn-danger">Delete</a></td>
                                            </tr>
                                            <?php }}?>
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
        url: "<?= ADVERTISEMENT_PATH ?>/change_user_visibility",
        data: {
            'id': id,
            'visibility': visibility
        },
        success: function(data) {
            console.log($data)
        }
    });
});
</script>

<script type="text/javascript">
function deleteLocation(url) {
        customAlertBox("", "Are you sure to delete ?", "success", "true", "btn-success", "Ok");
        $('.sweet-alert').find('.confirm').click(function(e) {
            $.ajax({
                type: "POST",
                url: url,
                data: {
                },
                success: function(data) {
                    window.location.reload();
                },error:function(data,a){
                    console.log(data);
                }
            });

        })
    
}
</script>


<?php include(INCLUDE_PATH . "/footer.php") ?>

<?php include(INCLUDE_PATH . "/close.php"); ?>