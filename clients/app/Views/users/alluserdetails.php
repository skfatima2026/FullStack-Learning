<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        All User Details
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>All User Details</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= USER_PATH ?>">All User Details</a></li>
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
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>FIRSTNAME</th>
                                            <th>LASTNAME</th>
                                            <th>CONTACT</th>
                                            <th>EMAIL</th>
                                            <th>LOCATION_ID</th>
                                            <th>STATUS</th>
                                            <th>USERDETAILS</th>
                                            <th>ADDTRANSACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($Users as $AD) {?>
                                            <tr>
                                                <td><?=$AD['id']?></td>
                                                <td><?=$AD['first_name']?></td>
                                                <td><?=$AD['last_name']?></td>
                                                <td><?=$AD['user_contact']?></td>
                                                <td><?=$AD['user_email']?></td>
                                                <td><?=$AD['location_id']?></td>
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
                                                <td><a href="<?=USER_PATH?>/userdetails/<?=$AD["id"]?>" class="btn btn-success btn-sm">User Details</a></td>
                                                <td><a href="<?=USER_PATH?>/add_User_transactions/<?=$AD["id"]?>" class="btn btn-success btn-sm">Add Transaction</a></td>
                                            </tr>
                                        <?php } ?>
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
        url: "<?= USER_PATH ?>/change_user_visibility",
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