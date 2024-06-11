 <script src="public/assets/js/jquery.min.js"></script><!-- jquery vendor -->


 <!-- bootstrap -->
 <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->
 <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
 <script src="<?php

use App\Controllers\Blogs;

 echo ASSETSPATH; ?>js/script.js"></script><!-- scripit init-->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha384-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" crossorigin="anonymous">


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

 <!-- start lets get in touch section -->
 <section id="letkeepintouch" class="cta-section">
     <div class="container">
         <div class="row">
             <div class="col col-lg-6 col-md-6">
                 <div class="cta-text">
                    <?php foreach($footertag as $f) { ?>
                     <h3><?= $f['title'] ?></h3>
                     <p style="text-align:justify;"><?= $f['subtitle']?></p>
                <?php } ?>
                    </div>
             </div>
             <div class="col col-lg-6 col-lg-offset-1 col-md-6" style="display: contents;">
                 <div class="contact-info">
                     <div>
                         <?php foreach ($company as $c) {  ?>
                             <i class="fa-solid fa-phone custom-icon "></i>
                             <h4>Call us </h4>
                             <p class="cont"><a href="tel:+91<?= $c['contactno'] ?>">+91 <?= $c['contactno'] ?></a></p>
                         <?php } ?>
                     </div>
                     <div>
                         <?php foreach ($company as $c) {  ?>
                             <i class="fa-regular fa-envelope custom-icon mailt"></i>
                             <h4 class="mailtext">Email us </h4>
                             <p class="mailt"><a href="mailto:<?= $c['email'] ?>" ><?= $c['email'] ?></a></li>
                             <p>
                             <?php } ?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>
 <!-- end lets get in touch section -->

 <!-- start site-footer -->
 <footer class="site-footer">
     <div class="upper-footer">
         <div class="container">
             <div class="row">
                 <div class="col col-lg-4 col-md-4 col-sm-6">
                     <div class="widget about-widget">
                         <?php foreach ($company as $c) {  ?>
                             <div class="logo widget-title">
                                 <a href="<?= INDEX_PATH ?>"> <img src="<?php echo FETCH_IMAGE; ?>company/<?= $c['logo'] ?>" alt=""> </a>
                             </div>
                             <p><?= $c['tagline'] ?></p>
                             <div class="social-icons">
                             <ul>
    <?php foreach ($company as $c) { ?>
        <?php if ($c['facebook_status'] == 1) { ?>
            <li><a href="<?= $c['facebook'] ?>"><i class="ti-facebook"></i></a></li>
        <?php } ?>
        <?php if ($c['twitter_status'] == 1) { ?>
            <li><a href="<?= $c['twitter'] ?>"><i class="ti-twitter-alt"></i></a></li>
        <?php } ?>
        <?php if ($c['linkedin_status'] == 1) { ?>
            <li><a href="<?= $c['linkedin'] ?>"><i class="ti-linkedin"></i></a></li>
        <?php } ?>
        <?php if ($c['google_status'] == 1) { ?>
            <li><a href="<?= $c['google'] ?>"><i class="ti-instagram"></i></a></li>
        <?php } ?>
    <?php } ?>
</ul>

                             </div>
                     </div>
                 </div>
                 <div class="col col-lg-4 col-md-4 col-sm-6">
                     <div class="widget link-widget">
                         <div class="widget-title">
                             <h3>Useful Links</h3>
                         </div>
                         <ul style="text-align: left;">
                             <li><a href="<?= ABOUT_PATH ?>">About Us</a></li>
                             <li><a href="<?= INDEX_PATH ?>#industry">Our services</a></li>
                             <li><a href="<?= INDEX_PATH ?>#contact">Contact Us</a></li>
                             <li><a href="<?= INDEX_PATH ?>#team">Meet Team</a></li>

                         </ul>
                         <ul>
                             <li><a href="<?= TERMS_PATH ?>">Terms & Policy</a></li>
                             <li><a href="<?= INDEX_PATH ?>#testimonials">Testimonials</a></li>
                             <li><a href="<?= BLOGS_PATH ?>?id=1">Blogs</a></li>
                             <li><a href="<?= INDEX_PATH ?>#Infrastructure">Infrastructure</a></li>

                         </ul>
                     </div>
                 </div>
                 <div class="col col-lg-4 col-md-4 col-sm-6">
                     <div class="widget contact-widget service-link-widget">
                         <div class="widget-title">
                             <h3>Our Address</h3>
                         </div>
                         <ul>

                             <li style="padding-bottom: 25px;"><a  href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3780.381016517333!2d73.84659627600158!3d18.646890665301804!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c7c7286df15b%3A0x36c007e6aacf6582!2sJai%20Ganesh%20Samrajya!5e0!3m2!1sen!2sin!4v1699516516173!5m2!1sen!2sin" target="blank" style="color:#545050;" ><?= $c['address'] ?></li>
                             <li><span>Phone: </span><a href="tel:+91<?= $c['contactno'] ?>" style="color:#545050;">+91 <?= $c['contactno'] ?></a></li>
                             <li><span>Email: </span> <a href="mailto:<?= $c['email'] ?>"  style="color:#545050;"><?= $c['email'] ?></a></li>
                             <!-- <li><span>Office Time: </span><?= $c['officetime'] ?></li> -->
                             <?php
                                $officeTime = $c['officetime']; // Assuming $c['officetime'] holds the time range "12:00 - 23:09"

                                // Splitting the time range into start and end times
                                $timeRange = explode(" - ", $officeTime);

                                $start_time = $timeRange[0]; // Extracting start time
                                $end_time = $timeRange[1];   // Extracting end time

                                // Formatting start time
                                $start_time_parts = explode(':', $start_time);
                                $start_hour = intval($start_time_parts[0]);
                                $start_minute = intval($start_time_parts[1]);
                                $start_am_pm = ($start_hour >= 12) ? 'PM' : 'AM';

                                if ($start_hour > 12) {
                                    $start_hour -= 12;
                                }

                                $formatted_start_time = sprintf("%02d:%02d %s", $start_hour, $start_minute, $start_am_pm);

                                // Formatting end time
                                $end_time_parts = explode(':', $end_time);
                                $end_hour = intval($end_time_parts[0]);
                                $end_minute = intval($end_time_parts[1]);
                                $end_am_pm = ($end_hour >= 12) ? 'PM' : 'AM';

                                if ($end_hour > 12) {
                                    $end_hour -= 12;
                                }

                                $formatted_end_time = sprintf("%02d:%02d %s", $end_hour, $end_minute, $end_am_pm);
                                ?>

                             <li><span>Office Time: </span><?= $formatted_start_time ?> - <?= $formatted_end_time ?></li>

                             <li><span>Working Days: </span><?= $c['workingday'] ?></li>
                         </ul>
                     </div>
                 </div>
             <?php } ?>
             </div>
         </div> <!-- end container -->
     </div>
     <div class="lower-footer">
         <div class="container">
             <div class="row">
                 <div class="separator"></div>
                 <div class="col col-xs-12">
                     <p class="copyright"><a href="templateshub.net">Templates Hub</a></p>
                     <div class="extra-link">
                         <ul>
                             <li><a href="<?= TERMS_PATH ?>">Terms & Policy</a></li>
                             <li><a href="<?= ABOUT_PATH ?>">About us</a></li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>