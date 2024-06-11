<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        User Details
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>User Details</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= USER_PATH ?>">All User Details</a></li>
                                <li><a >User Details</a></li>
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
                        <a href="<?=USER_PATH?>" class="btn btn-danger float-end">BACK</a>            
                        <div class="card alert">
                            <h4>User Bank Details</h4><br>
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>USERID</th>
                                            <th>BANKDETAILS</th>
                                            <th>BANKIFSC</th>
                                            <th>BANKBRANCH</th>
                                            <th>ACCOUNTNUMBER</th>
                                            <th>USERNAME</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?=$BankDetails['id']?></td>
                                            <td><?=$BankDetails['user_id']?></td>
                                            <td><?=$BankDetails['bank_name']?></td>
                                            <td><?=$BankDetails['bank_ifsc']?></td>
                                            <td><?=$BankDetails['bank_branch']?></td>
                                            <td><?=$BankDetails['account_number']?></td>
                                            <td><?=$BankDetails['user_name']?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
                <div class="col">
                    <div class="row-lg-12">
                        <div class="card alert">
                            <h4>User FINIX Coin Details</h4><br>
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>USERID</th>
                                            <th>FINIXCOIN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?=$FinixDetails['id']?></td>
                                            <td><?=$FinixDetails['user_id']?></td>
                                            <td><?=$FinixDetails['finix']?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
                <div class="col">
                    <div class="row-lg-12">
                        <div class="card alert">
                            <h4>User Transactions Details</h4><br>
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>USERID</th>
                                            <th>TRANSACTIONID</th>
                                            <th>FINIX</th>
                                            <th>PREVFINIX</th>
                                            <th>TRANSACTIONTYPE</th>
                                            <th>EDITTRANSACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($TransactionDetails as $TD){?>
                                            <tr>
                                                <td><?=$TD['id']?></td>
                                                <td><?=$TD['user_id']?></td>
                                                <td><?=$TD['transaction_id']?></td>
                                                <td><?=$TD['finix']?></td>
                                                <td><?=$TD['prev_finix']?></td>
                                                <td><?=$TD['transaction_type']?></td>
                                                <td>&nbsp;&nbsp;
                                                    <a class="ti-pencil-alt" data-toggle="tooltip"
                                                    style="color: #00c0ef;" title="Edit!"
                                                    href="<?=USER_PATH?>/update_User_transactions/<?=$TD['id']?>/<?=$TD['user_id']?>">
                                                    </a>&nbsp;&nbsp;
                                                </td>
                                            </tr>
                                        <?php 
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
                <div class="col">
                    <div class="row-lg-12">
                        <div class="card alert">
                            <h4>User Sent Notifications</h4><br>
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>NOTIFICATION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($Notifications as $Notification){?>
                                            <tr>
                                                <td><?=$Notification['id']?></td>
                                                <td><?=$Notification['notification']?></td>
                                            </tr>
                                        <?php 
                                        }
                                        ?>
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