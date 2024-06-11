<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>

</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Update Advertisement</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= ADVERTISEMENT_PATH ?>">Advertisement</a></li>
                                <li><a>Add Advertisement</a></li>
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
                                    <a href="<?=USER_PATH?>" class="btn btn-danger float-end">BACK</a>

                                    <form action="<?=USER_PATH?>/update_User_transactions/<?=$ID?>/<?=$USER_ID?>" method="POST">
                                    <br><br>
                                    <div class="form-group">
                                        <label>Finix</label>
                                        <input id="finix" type="number"  pattern="[0-9]+" max="10000000000" name="finix" class="form-control" required>
                                        <span id="finix_error"></span> 
                                    </div>
                                   
                                    <div class="form-group">
                                        <label>Transaction Id</label>
                                        <input id="transaction" type="text"  minlength ="2" maxlength="30" name="transaction_id" class="form-control" required>
                                        <span id="transaction_error"></span> 
                                    </div>
                                    <td>
                                    <div class = "form-group">
                                        <label>Transaction Type</label>
                                        <select class="form-control" name = "transactiondropdown" id="transaction" >
                                            <option>Choose transaction type</option>
                                            <option  value="0">Offline</option>
                                            <option value="1">Visa</option>
                                            <option  value="2">Mastercard</option>
                                        </select>                   
                                    </div>
                                    <div class = "form-group">
                                        <button class="btn btn-success" data-toggle="tooltip" title="Edit!"
                                            onclick = "return errorMessage()">Submit
                                        </button>
                                    </div>
                                    </td>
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


<script type="text/javascript">

function errorMessage() {
    var finix_error = document.getElementById("finix_error")
    var transaction_error = document.getElementById("transaction_error")
    if ((document.getElementById("finix").value)) 
    {
        finix_error.textContent = ""
        
    } else {

        finix_error.textContent = "Please enter a valid Number"
        finix_error.style.color = "red"
    }

    if ((document.getElementById("transaction").value)) 
    {
        transaction_error.textContent = ""
        return true;
        
    } else {

        transaction_error.textContent = "Please enter a valid ID"
        transaction_error.style.color = "red"
        return false;
    }

}
</script>


<?php include(INCLUDE_PATH . "/footer.php") ?>

<?php include(INCLUDE_PATH . "/close.php") ?>
