<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<style>
     a.my-link {
        color: #02245B;
    }

    .h {
        height: 750px;
    }

    .w-100.team-width {
        height: 90px !important;
    }

</style>


<!-- model popup end-->
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Blogs Setting</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">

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
                            <div class="card-header">
                                <!-- <h4> Gallery Slider Setting</h4> -->
                                <div class="pull-right">
                                    
                                <a class="btn btn-success btn-flat m-b-10 m-l-5" style="margin-right:15px!important" href="<?= COMMON_DESIGN_PATH ?>/addblogs">Add Blogs</a>
                                <?php /*<input class="btn btn-danger btn-flat m-b-10 m-l-5" style="margin-left:-14px!important"
                                    type="submit" onclick="multiple_delete('<?= CATEGORY_PATH ?>/deleteMultiple')"
                                id="postme" value="Delete" disabled="disabled"> */ ?>
                            </div>
                            </div>



                            <div class="card-body">
                                <div class="menu-upload-form">

                                <div class="bootstrap-data-table-panel">
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type='checkbox' name='select_all' id='select_all' value='' />
                                            </th> -->
                                            <th>Id</th>                                            
                                            <th>Title</th>                                            
                                            <th>Date</th>
                                            <th>Employee</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($blogs)) {
                                            $counter = 1;
                                            foreach ($blogs as $a) {
                                        ?>
                                                <tr>
                                                    <td><?= $counter ?></td>
                                                    <td><?= $a['title'] ?></td>
                                                    <td><?= $a['date'] ?></td>
                                                    <td><?= $a['empname'] ?></td>
                                                    <td><?= $a['empposition'] ?></td>
                                                
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                            <input type="checkbox" class="status_change ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['status'] ?>" <?= $a['id'] == 1 ? "checked disabled" : ($a['status'] == 1 ? "checked" : "") ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>&nbsp;&nbsp;<a class="ti-pencil-alt" data-toggle="tooltip" style="color: #00c0ef;" title="Edit images!" href="<?= COMMON_DESIGN_PATH ?>/editblog/<?= $a['id'] ?>"></a>
                                                    </td>

                                                </tr>
                                        <?php
                                          $counter = $counter+1;
                                          }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                                </div>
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
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_blogs",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {
                alert("status updated");
            }
        });
    });
</script>
<!-- Add this script after including jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>







<?php include(INCLUDE_PATH . '/close.php'); ?>