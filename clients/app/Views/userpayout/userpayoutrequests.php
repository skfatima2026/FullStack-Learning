<?php

use Predis\Command\ListTrim;

include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        All Users Payout Requests
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>All User Payout Requests</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= PAYOUT_REQUEST_PATH ?>">All Users Payout Request</a></li>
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
                            <div class="card-header">
                                <h4>All Users Payout Request</h4>
                                    </div>
                                        <div class="card-body">
                                            <hr>
                                                <div class="bootstrap-data-table-panel">
                                                    <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                                        <thead>
                                                                <tr>
                                                                    <th colspan="3">All Users Payout Request</th>
                                                                </tr>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>USERID</th>
                                                                    <th>FINIX</th>
                                                                    <th>CREATED</th>
                                                                    <th>UPDATED</th>
                                                                    <th>STATUS</th>
                                                                    <th>UPDATESTATUS</th>
                                                                </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($PayoutRequest as $PR) {?>
                                                                <tr>
                                                                    <td><?=$PR['id']?></td>
                                                                    <td><?=$PR['user_id']?></td>
                                                                    <td><?=$PR['finix']?></td>
                                                                    <td><?=date("d-m-Y",strtotime($PR['created']))?></td>
                                                                    <td><?=date("d-m-Y",strtotime($PR['updated']))?></td>
                                                                    <td>
                                                                        <?php switch($PR['status']) {
                                                                            case 0:?>Deleted<?php break;?>
                                                                            <?php case 1:?>Requested<?php break;?>
                                                                            <?php case 2:?>InProgress<?php break;?>
                                                                            <?php case 3:?>Completed<?php break;?>
                                                                            <?php case 4:?>Failed<?php break;?>
                                                                            <?php default:?>Cancelled<?php break;?>
                                                                            <?php }?>
                                                                         
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <select id="payout<?= $PR['id']?>">
                                                                                <option value="ChooseOption">Choose Update Status</option>
                                                                                <option value="Deleted">Deleted</option>
                                                                                <option value="Requested">Requested</option>
                                                                                <option value="InProgress">InProgress</option>
                                                                                <option value="Completed">Completed</option>
                                                                                <option value="Failed">Failed</option>
                                                                                <option value="Cancelled">Cancelled</option>
                                                                            </select>
                                                                        </div>
                                                                        <button class="btn btn-success" data-toggle="tooltip" title="Edit!"
                                                                                onclick = "changeUpdate('<?= PAYOUT_REQUEST_PATH ?>/change_PayoutStatus/<?= $PR['id']?>',<?=$PR['id']?>)">Submit
                                                                        </button>
                                                                        <!-- <p id="PAYOUT"></p> -->
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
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

<script>
function changeUpdate(url,id) {

    status = document.getElementById("payout"+id).value;
        customAlertBox("", "Do you want to update status?", "success", "true", "btn-success", "Ok");
        $('.sweet-alert').find('.confirm').click(function(e) {
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    'status': status
                },
                success: function(data) {
                    window.location.reload();
                }
            });

        })
    
}
</script>

<?php include(INCLUDE_PATH . '/close.php'); ?>
