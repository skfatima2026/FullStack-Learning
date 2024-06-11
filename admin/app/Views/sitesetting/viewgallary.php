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

    .modal {
            display: none;
            position: fixed;
            z-index: 3;
            left: 0;
            top: 0;
            max-width: 100%;
            max-height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
            overflow:auto  !important;
        }

        .right-col {
            width: 300px;
            height: 400px;
        }


.modal-content {
    width: 600px !important;  /* Adjust the width as needed */
    height: 600px !important;  /* Adjust the width as needed */
    background-color: #fff !important;
    margin: 150px auto; /* Center the modal horizontally */
    margin-top:100px !important;
    /* display: grid; */
    grid-template-rows: auto auto;
    grid-template-columns: 1fr; /* Adjust the column widths as needed */
    gap: 10px; /* Add some spacing between elements */
    padding: 20px;
}


/* Style the header */
.modal-header {
    grid-row: 1;
    grid-column: 1 / 3; /* Header spans both columns */
    margin-top:-50px;
}

/* Style the content container */
.content-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

/* Style the left column containing the image */
.image-card {
    grid-row: 2;
    grid-column: 1;
}

/* Style the image within the image card */
.image-section img {
        width: 100%;
        height: 450px;
        /* Make the image responsive */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
        border-radius: 20px;
    }

/* Style the right column containing the description */
.description {
    grid-row: 2;
    grid-column: 2;
    margin-left: 20px;
}

/* Style the close button (if needed) */
.close {
    margin-left:550px;
    grid-row: 1 / 3;
    grid-column: 3;
    cursor: pointer;
    font-size: 24px;
    justify-self: center;
}
</style>
<div id="myModal" class="modal" data-id="">
        <div class="modal-content">
            <span class="close">&times;</span>
           
    <table id="example" class="table table-striped table-bordered">
    <thead>
        <tr>
            <!-- <th>Id</th> -->
            <th>Points</th>
        </tr>
    </thead>
    <tbody id="tableBody">
        <!-- Data will be appended here -->
    </tbody>
</table>

        </div>
</div>

<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="page-header">
                        <div class="page-title">
                            <h1> Products Setting</h1>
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
                                <!-- <h4> Gallary Slider Setting</h4> -->
                                <div class="pull-right">

                                    <a class="btn btn-success btn-flat m-b-10 m-l-5" style="margin-right:15px!important"
                                        href="<?= COMMON_DESIGN_PATH ?>/addimage">Add Product</a>
                                    <?php /*<input class="btn btn-danger btn-flat m-b-10 m-l-5" style="margin-left:-14px!important"
                                    type="submit" onclick="multiple_delete('<?= CATEGORY_PATH ?>/deleteMultiple')"
                                    id="postme" value="Delete" disabled="disabled"> */ ?>
                                </div>
                            </div>



                            <div class="card-body">
                                <div class="menu-upload-form">

                                    <div class="bootstrap-data-table-panel">
                                        <table id="bootstrap-data-table-export"
                                            class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <!--<th><input type='checkbox' name='select_all' id='select_all' value='' />
                                            </th>-->
                                                    <th>Id</th>
                                                    <th>Name</th>  
                                                    <th>Subtitle</th>                                          
                                                    <th>Image</th>
                                                    <th>Category</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                        if (!empty($gallary)) {
                                            $counter = 1;
                                            foreach ($gallary as $a) {

                                        ?>
                                                <tr>
                                                    <td><?= $counter ?></td>
                                                    <td><?= $a['name'] ?></td>
                                                    <td><?= $a['subtitle'] ?></td>
                                                    <td><?= $a['image'] ?></td>
                                                    <td><?= $a['category_name'] ?></td>
                                                    <!-- <td><a href="#" style="color:#2196F3" class="view-detail-link" data-id="<?= $a['id'] ?>" >view</a></td>  
                                                   <td><a href="#" style="color:#2196F3"  class="view-detail-link2" data-id="<?= $a['id'] ?>">view</a></td>
                                                     -->
                                                    <td>
                                                        <div>
                                                            <label class="switch">
                                                                <input type="checkbox" class="status_change ct_switch"
                                                                    data-id="<?= $a['id'] ?>"
                                                                    value="<?= $a['status'] ?>"
                                                                    <?= $a['status'] == 1 ? "checked" : "" ?>>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>&nbsp;&nbsp;<a class="ti-pencil-alt" data-toggle="tooltip"
                                                            style="color: #00c0ef;" title="Edit images!"
                                                            href="<?= COMMON_DESIGN_PATH ?>/editgallary/<?= $a['id'] ?>"></a>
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
        url: "<?= COMMON_DESIGN_PATH ?>/change_visibility_gallary",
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
<?php include(INCLUDE_PATH . '/close.php'); ?>
<!-- <script type="text/javascript">
    $(".view-detail-link").click(function(e) {
        e.preventDefault(); // Prevent the default behavior of the anchor tag
        var dataId = $(this).data("id");

        $.ajax({
            url: "<?= COMMON_DESIGN_PATH ?>/status_data/" + dataId,
            type: 'POST',
            success: function(data) {
                var tableBody = document.getElementById("tableBody");
                tableBody.innerHTML = ""; // Clear existing content

                if (data.sub1.length == 0) {
                    var noDataCell = document.createElement("td");
                    noDataCell.textContent = "No data available";
                    noDataCell.setAttribute("colspan", "2"); // Set colspan to 5
                    noDataCell.style.textAlign = "center";
                    var row = document.createElement("tr");
                    row.appendChild(noDataCell);
                    tableBody.appendChild(row);
                }

                for (let i = 0; i < data.sub1.length; i++) {
                    var subject1 = data.sub1[i];
                    var row = document.createElement("tr");
                    // Create and append cells for each field
                    // var idCell = document.createElement("td");
                    // idCell.textContent = subject1.id;
                    // row.appendChild(idCell);

                    var enquiryIdCell = document.createElement("td");
                    enquiryIdCell.textContent = subject1.points;
                    row.appendChild(enquiryIdCell);

                    tableBody.appendChild(row);
                }
            },
            error: function(error) {
                // Handle errors
            }
        });

        $("#myModal").attr("data-id", dataId);
        $("#myModal").css("display", "block");
    });
    // When the close button or outside the modal is clicked, close the modal
        $(".close, .modal").click(function() {
            $("#myModal").css("display", "none");
        });

        // Prevent the modal from closing when clicking inside the modal content
        $(".modal-content").click(function(e) {
            e.stopPropagation();
        });
</script>

<script type="text/javascript">
    $(".view-detail-link2").click(function(e) {
        e.preventDefault(); // Prevent the default behavior of the anchor tag
        var dataId2 = $(this).data("id");

        $.ajax({
            url: "<?= COMMON_DESIGN_PATH ?>/status_data2/" + dataId2,
            type: 'POST',
            success: function(data) {
                var tableBody = document.getElementById("tableBody");
                tableBody.innerHTML = ""; // Clear existing content

                if (data.sub2.length == 0) {
                    var noDataCell = document.createElement("td");
                    noDataCell.textContent = "No data available";
                    noDataCell.setAttribute("colspan", "2"); // Set colspan to 5
                    noDataCell.style.textAlign = "center";
                    var row = document.createElement("tr");
                    row.appendChild(noDataCell);
                    tableBody.appendChild(row);
                }

                for (let i = 0; i < data.sub2.length; i++) {
                    var subject1 = data.sub2[i];
                    var row = document.createElement("tr");
                    // Create and append cells for each field
                    // var idCell = document.createElement("td");
                    // idCell.textContent = subject1.id;
                    // row.appendChild(idCell);

                    var enquiryIdCell = document.createElement("td");
                    enquiryIdCell.textContent = subject1.points;
                    row.appendChild(enquiryIdCell);

                    tableBody.appendChild(row);
                }
            },
            error: function(error) {
                // Handle errors
            }
        });

        $("#myModal").attr("data-id", dataId2);
        $("#myModal").css("display", "block");
    });
    // When the close button or outside the modal is clicked, close the modal
        $(".close, .modal").click(function() {
            $("#myModal").css("display", "none");
        });

        // Prevent the modal from closing when clicking inside the modal content
        $(".modal-content").click(function(e) {
            e.stopPropagation();
        });
</script> -->

