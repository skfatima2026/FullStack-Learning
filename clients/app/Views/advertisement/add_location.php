<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<head>
    <title>
        Add Locations for Ad
    </title>
</head>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Ad ID : <?= $ad_id ?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= ADVERTISEMENT_PATH ?>">Advertisement</a></li>
                                <li><a >Not Allocated Locations</a></li>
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
                                <h4>Not Allocated Locations</h4>
                                    </div>
                                        <div class="card-body">
                                            <hr>
                                                <div class="bootstrap-data-table-panel">
                                                    <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                                        <thead>
                                                                <tr>
                                                                    <th colspan="3">Not Allocated Locations</th>
                                                                </tr>
                                                                <tr>
                                                                    <th><input type='checkbox' name='select_all1' id='select_all1'
                                                                        value='' />
                                                                    </th>
                                                                    <th>Location
                                                                    </th>
                                                                </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            if (!empty($notallocated)) {
                                                                $html = '';
                                                                
                                                                foreach ($notallocated as $add) {
                                                                    ?>
                                                                <tr>
                                                                    <td><input type='checkbox' name='checked_id2' id='checkbox2'
                                                                            class='checkbox2' value='<?= $add->id ?>' /></td>
                                                                    <td><?= $add->location_name ?></td>        
                                                                </tr>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                    <div class="pull-right">
                                                        <input class=" btn btn-success btn-flat" type="submit"
                                                            onclick="addMultiple('<?= ADVERTISEMENT_PATH ?>/addlocationfinal/<?= $ad_id ?>')"
                                                            id="postme1" value="Add" disabled="disabled">
                                                    </div>
                                                <br>
                                            </div>
                                        </div><!-- /# card -->
                                    </div><!-- /# column -->
                                </div><!-- /# row -->
                            </div><!-- /# main content -->
                        </div><!-- /# container-fluid -->
                    </div><!-- /# main -->
                </div><!-- /# content wrap -->

<?php include(INCLUDE_PATH . '/footer.php'); ?>
<script type="text/javascript">
function addMultiple(url) {
    var checkValues = $('input[name=checked_id2]:checked').map(function() {
        return $(this).val();
    }).get();
        console.log(checkValues);
        customAlertBox("", "Are you sure to add ?", "success", "true", "btn-success", "Ok");
        $('.sweet-alert').find('.confirm').click(function(e) {
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    'id': checkValues,
                },
                success: function(data) {
                    window.location.reload();
                },error:function(data,a){
                    console.log(data+" and "+a);
                }
            });

        })
    
}

function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if (charCode != 46 && charCode > 31 &&
        (charCode < 48 || charCode > 57))
        return false;

    return true;
}
</script>
<?php include(INCLUDE_PATH . '/close.php'); ?>