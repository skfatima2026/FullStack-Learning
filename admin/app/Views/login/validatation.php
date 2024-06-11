<?php 
$customTitle="Add";

include(INCLUDESPATH . '/header.php'); ?>
<?php include(INCLUDESPATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Add New Inventory Stock</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right float-right">
                                <li><a href="<?= INVENTORY_PATH ?>">Machines &nbsp; </a></li>
                                / &nbsp;
                                <li><a>Add Inventory </a></li>
                                <!--	<li class="active">Data Table</li>-->
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-content">

                <!-- Write Content here -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card alert">
                            <div class="bootstrap-data-table-panel">
                                <table class="table table-striped table-bordered">
                                    <a href="<?= INVENTORY_PATH ?>" class="btn btn-outline-danger float-end">BACK</a>
                                    <br><br>
                                    <?php if ($controller->session->getFlashdata('error') != null) { ?>
                                        <div class="col-md-12">
                                            <div id="error_msg" class="alert alert-danger alert-dismissible">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                <strong>Error!</strong>
                                                <?= $controller->session->getFlashData('error'); ?>
                                            </div>
                                        </div>
                                    <?php
                                    } ?>

                                    <div class="form-group">
                                        <label for="tooltype">Tool Name:</label>
                                        <select id="select_tool_type" class="browser-default custom-select" name="select_tool_type">
                                            <option value="0" selected>Choose Tool Name - Code</option>
                                            <?php foreach ($tools as $m) { ?>
                                                <option value="<?= $m['id'] ?>"><?= $m['tool_name'] ?> - <?= $m['tool_no'] ?></option> <?php } ?>
                                        </select>
                                        <span id="tooltype_error_message" style="color:red"></span>
                                    </div>
                                    <div class="form-group">
                                        <label>Tool Quantity:</label>
                                        <input id="tool_quantity" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..?)\../g, '$1');" class="form-control required" type="text" name="tool_quantity" placeholder="Enter tool quantity">
                                        <span id="quantity_error_message" style="color:red"></span>
                                    </div>
                            </div>
                            <div class="form-group">
                                <button onclick="return add()" class="btn btn-outline-primary float-right">Add</button>
                            </div>
                            </table>
                        </div><!-- /# card -->
                    </div><!-- /# column -->
                </div><!-- /# row -->
            </div><!-- /# main content -->
        </div><!-- /# container-fluid -->
    </div><!-- /# main -->
</div><!-- /# content wrap -->
<script>
    function add() {

        var tool_type = $('#select_tool_type').val();
        var tool_quantity = $('#tool_quantity').val();

        if (tool_type === "0") {
            $("#tooltype_error_message").text("Please select tool name");
            $("#quantity_error_message").text("");
            return false;
        } else if (tool_quantity == "") {
            $("#tooltype_error_message").text("");
            $("#quantity_error_message").text("Please enter tool quantity");
            return false;
        } else if (tool_quantity.length > 15) {
            $("#tooltype_error_message").text("");
            $("#quantity_error_message").text("Please enter quantity less than 15 digits");
            return false;
        } else {
            $("#tooltype_error_message").text("");
            $("#quantity_error_message").text("");
            $.ajax({
                url: " <?= INVENTORY_PATH ?>/addInventory",
                type: "POST",
                datatype: "json",
                crossDomain: true,
                data: JSON.stringify({
                    "tool_type": tool_type,
                    "tool_quantity": tool_quantity,
                }),

                headers: ({
                    Authorization: <?= "'" . $controller->session->get('procurementjwtToken') . "'" ?>
                }),
                success: function(data) {
                    if (data.success == true) {
                        window.location.href = "<?= INVENTORY_PATH ?>"
                    } else {
                        window.location.reload();
                    }
                },
                error: function(data) {
                    console.log("error is" + data);
                }
            })
        }
    }
</script>
<?php include(INCLUDESPATH . '/footer.php'); ?>