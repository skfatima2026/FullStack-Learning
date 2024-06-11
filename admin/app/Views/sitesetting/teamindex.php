<?php include(INCLUDE_PATH . '/header.php'); ?>
<?php include(INCLUDE_PATH . '/sidebar.php'); ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Teams Setting</h1>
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

                            <div class="pull-right">
                                <a class="btn btn-success btn-flat m-b-10 m-l-5" style="margin-right:15px!important" href="<?= COMMON_DESIGN_PATH ?>/addteam">Add Team</a>
                                <a class="btn btn-success btn-flat m-b-10 m-l-5" style="margin-right:15px!important" href="<?= COMMON_DESIGN_PATH ?>/teamtitle">Team Title</a>

                                <?php /*<input class="btn btn-danger btn-flat m-b-10 m-l-5" style="margin-left:-14px!important"
                                    type="submit" onclick="multiple_delete('<?= CATEGORY_PATH ?>/deleteMultiple')"
                                id="postme" value="Delete" disabled="disabled"> */ ?>
                            </div>
                            <div class="bootstrap-data-table-panel">
                                <table id="bootstrap-data-table-export" class="table  table-responsive table-striped table-bordered nowrap table-responsive" style="width:100%">
                                    <thead>
                                        <tr>
                                            <!--<th><input type='checkbox' name='select_all' id='select_all' value='' />
                                            </th>-->
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Image</th>
                                            <th>Instagram Link</th>
                                            <th>Facebook Link</th>
                                            <th>Twitter Link</th>
                                            <th>LinkedIn Link</th>
                                            <th>Instagram</th>
                                            <th>Facebook</th>
                                            <th>Twitter</th>
                                            <th>Linkedin</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($team)) {
                                            $counter = 1;

                                            foreach ($team as $a) {
                                        ?>
                                                <tr>
                                                    <td><?= $counter ?></td>
                                                    <td><?= $a['name'] ?></td>
                                                    <td><?= $a['position'] ?></td>
                                                    <td><?= $a['image'] ?></td>
                                                    <td><?= $a['instagram_link'] ?></td>
                                                    <td><?= $a['facebook_link'] ?></td>
                                                    <td><?= $a['twitter_link'] ?></td>
                                                    <td><?= $a['linkedin_link'] ?></td>
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change_insta ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['instagram_status'] ?>" <?= $a['instagram_status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change_facebook ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['facebook_status'] ?>" <?= $a['facebook_status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change_twitter ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['twitter_status'] ?>" <?= $a['twitter_status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change_linkedin ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['linkedin_status'] ?>" <?= $a['linkedin_status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change ct_switch" data-id="<?= $a['id'] ?>" value="<?= $a['status'] ?>" <?= $a['status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>&nbsp;&nbsp;<a class="ti-pencil-alt" data-toggle="tooltip" style="color: #00c0ef;" title="Edit images!" href="<?= COMMON_DESIGN_PATH ?>/editteam/<?= $a['id'] ?>"></a>
                                                    </td>

                                                </tr>
                                        <?php
                                          $counter = $counter +1;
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

<?php include(INCLUDE_PATH . '/footer.php'); ?>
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
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_team",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {}
        });
    });
</script>
<script type="text/javascript">
    $(document).on('change', '.status_change_insta ', function() {
        if ($(this).is(":checked")) {
            var visibility = '1';

        } else {
            var visibility = '0';
        }
        var id = $(this).attr('data-id');
        $.ajax({
            type: "POST",
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_insta",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {}
        });
    });
</script>

<script type="text/javascript">
    $(document).on('change', '.status_change_facebook ', function() {
        if ($(this).is(":checked")) {
            var visibility = '1';

        } else {
            var visibility = '0';
        }
        var id = $(this).attr('data-id');
        $.ajax({
            type: "POST",
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_facebook",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {}
        });
    });
</script>


<script type="text/javascript">
    $(document).on('change', '.status_change_twitter ', function() {
        if ($(this).is(":checked")) {
            var visibility = '1';

        } else {
            var visibility = '0';
        }
        var id = $(this).attr('data-id');
        $.ajax({
            type: "POST",
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_twitter",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {}
        });
    });
</script>
<script type="text/javascript">
    $(document).on('change', '.status_change_linkedin ', function() {
        if ($(this).is(":checked")) {
            var visibility = '1';

        } else {
            var visibility = '0';
        }
        var id = $(this).attr('data-id');
        $.ajax({
            type: "POST",
            url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_linkedin",
            data: {
                'id': id,
                'visibility': visibility
            },
            success: function(data) {}
        });
    });
</script>
<?php include(INCLUDE_PATH . '/close.php'); ?>