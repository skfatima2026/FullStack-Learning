<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Customer enquiry</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="<?= DASHBOARD_PATH ?>">Dashboard</a></li>
                               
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

                <!-- Write Content here -->
                <div class="row">
                    <div class="col-lg-12">

                        <div class="card alert">

                            <div class="pull-right">
                               
                                <?php /*<input class="btn btn-danger btn-flat m-b-10 m-l-5" style="margin-left:-14px!important"
                                    type="submit" onclick="multiple_delete('<?= CATEGORY_PATH ?>/deleteMultiple')"
                                id="postme" value="Delete" disabled="disabled"> */?>
                            </div>
                            <div class="bootstrap-data-table-panel">
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th><input type='checkbox' name='select_all' id='select_all' value='' />
                                            </th>

                                            <th>Id</th>
                                            <th>contactus name</th>
                                            <th>contactus email</th>
                                            <th>contactus phone</th>
                                            <th>title</th>
                                            <th>message</th>
                                           <th>Status</th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                             
                                          <?php
                                          if (!empty($staff)) {
                                              $html = '';
                                              foreach ($staff as $row) { ?>
                                          <tr>
                                              <td><input type='checkbox' name='checked_id' id='checkbox1' class='checkbox'
                                                      value='<?= $row['id'] ?>' /></td>
                                              <td><?= $row['id'] ?></td>
  
                                            <td><?= $row['contactus_name'] ?></td>
                                            <td><?= $row['contactus_email'] ?></td>
                                            <td><?= $row['contactus_phone'] ?></td>
                                            <td><?= $row['title'] ?></td>
                                            <td><?= $row['message']?></td>
                                             <td>
                                             <div>
                                                    <label class="switch">
                                                        <input type="checkbox" class="status_change ct_switch"
                                                            data-id="<?=$row['id']?>" value="<?=$row['status']?>"
                                                            <?=$row['status']==1?"checked": ""?>>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div>
                                            </td>
                                          

                                        </tr>
                                        <?php
                                            }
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

<?php include(INCLUDE_PATH . '/footer.php');?>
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
        url: "<?=SUPPORT_PATH?>/change_visibility",
        data: {
            'id': id,
            'visibility': visibility
        },
        success: function(data) {}
    });
});
</script>
<?php include(INCLUDE_PATH . '/close.php'); ?>