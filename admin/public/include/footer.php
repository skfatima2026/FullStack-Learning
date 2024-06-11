 <script src="<?php echo ASSETSPATH; ?>js/lib/jquery.min.js"></script><!-- jquery vendor -->
 <script src="<?php echo ASSETSPATH; ?>js/lib/jquery.nanoscroller.min.js"></script><!-- nano scroller -->
 <script src="<?php echo ASSETSPATH; ?>js/lib/sidebar.js"></script><!-- sidebar -->
 <!--<script src="<?php echo ASSETSPATH; ?>js/lib/bootstrap.min.js"></script>-->
 <!-- bootstrap -->
 <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->
 <script src="<?php echo ASSETSPATH; ?>js/lib/mmc-common.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/owl-carousel/owl.carousel.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/scripts.js"></script><!-- scripit init-->
 <script type="text/javascript" src="<?php echo ASSETSPATH; ?>js/charts/Chart.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/datatables.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/dataTables.buttons.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/buttons.flash.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/jszip.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/pdfmake.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/vfs_fonts.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/buttons.html5.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/buttons.print.min.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/data-table/datatables-init.js"></script>
 <script src="<?php echo ASSETSPATH; ?>js/lib/sweetalert/sweetalert.min.js"></script>
 <script type="text/javascript" src="<?php echo ASSETSPATH; ?>js/1.9.jquery.validate.js"></script>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <!-- Load the Latest Bootstrap 5 Framework -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/"></script>
 <!-- <script src="<?php echo ASSETSPATH; ?>js/iconpicker/bootstrap.bundle.min.js"></script> -->
 <!-- Load the Icon Picker's JavaScript -->
 <script src="<?php echo ASSETSPATH; ?>js/iconpicker/bootstrapicon-iconpicker.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>

 <script type="text/javascript">
     function customAlertBox(title, text, type, showCancelButton, confirmButtonClass, confirmButtonText) {
         if (showCancelButton == "false") {
             showCancelButton = false;
         } else {
             showCancelButton = true;
         }
         //alert(showCancelButton)
         swal({
             title: title,
             text: text,
             type: type,
             showCancelButton: showCancelButton,
             confirmButtonClass: confirmButtonClass,
             confirmButtonText: confirmButtonText
         });

     }

     function delete_status(url, id, value = false) {
         // alert();
         customAlertBox("", "Are you sure want to delete this record?", "error", "true", "btn-danger", "Ok");
         $('.sweet-alert').find('.confirm').click(function(e) {
             $.ajax({
                 type: "POST",
                 url: url,
                 data: {
                     'id': id,
                     'value': value
                 },
                 success: function(data) {
                     window.location.reload();
                 }
             });

         })

     }

     function multiple_delete(url) {
         var checkValues = $('input[name=checked_id]:checked').map(function() {
             return $(this).val();
         }).get();

         customAlertBox("", "Are you sure to delete ?", "error", "true", "btn-danger", "Ok");
         $('.sweet-alert').find('.confirm').click(function(e) {
             $.ajax({
                 type: "POST",
                 url: url,
                 data: {
                     'id': checkValues
                 },
                 success: function(data) {
                     window.location.reload();
                 }
             });

         })
     }

     $(document).on('click', '#select_all', function() {
         if (this.checked) {
             $('.checkbox').each(function() {
                 this.checked = true;
                 $('#postme').removeAttr('disabled');
             });
         } else {
             $('.checkbox').each(function() {
                 this.checked = false;
                 $('#postme').attr('disabled', 'disabled');
             });
         }
     });

     $(document).on('click', '.checkbox', function() {
         $('#postme').prop('disabled', !$('.checkbox:checked').length);
         if ($('.checkbox:checked').length == $('.checkbox').length) {
             $('#select_all').prop('checked', true);
         } else {
             $('#select_all').prop('checked', false);
         }
     });

     //******************************** New 1 */

     $(document).on('click', '#select_all1', function() {
         if (this.checked) {
             $('.checkbox2').each(function() {
                 this.checked = true;
                 $('#postme1').removeAttr('disabled');
             });
         } else {
             $('.checkbox2').each(function() {
                 this.checked = false;
                 $('#postme1').attr('disabled', 'disabled');
             });
         }
     });

     $(document).on('click', '.checkbox2', function() {
         $('#postme1').prop('disabled', !$('.checkbox2:checked').length);
         if ($('.checkbox2:checked').length == $('.checkbox2').length) {
             $('#select_all1').prop('checked', true);
         } else {
             $('#select_all1').prop('checked', false);
         }
     });
     //******************************** */

     //******************************** New 2 */

     $(document).on('click', '#select_all2', function() {
         if (this.checked) {
             $('.checkbox3').each(function() {
                 this.checked = true;
                 $('#postme2').removeAttr('disabled');
             });
         } else {
             $('.checkbox3').each(function() {
                 this.checked = false;
                 $('#postme2').attr('disabled', 'disabled');
             });
         }
     });

     $(document).on('click', '.checkbox3', function() {
         $('#postme2').prop('disabled', !$('.checkbox3:checked').length);
         if ($('.checkbox3:checked').length == $('.checkbox3').length) {
             $('#select_all2').prop('checked', true);
         } else {
             $('#select_all2').prop('checked', false);
         }
     });

     //******************************** */
 </script>