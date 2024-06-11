<!DOCTYPE html>
<html lang="en">

<!-- dustech/index-3.html  13 Nov 2019 12:55:20 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="irstheme">

    <title> Siddhatva </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link href="public/assets/css/themify-icons.css" rel="stylesheet">
    <link href="public/assets/css/flaticon.css" rel="stylesheet">
    <link href="public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/assets/css/animate.css" rel="stylesheet">
    <link href="public/assets/css/owl.carousel.css" rel="stylesheet">
    <link href="public/assets/css/owl.theme.css" rel="stylesheet">
    <link href="public/assets/css/slick.css" rel="stylesheet">
    <link href="public/assets/css/slick-theme.css" rel="stylesheet">
    <link href="public/assets/css/swiper.min.css" rel="stylesheet">
    <link href="public/assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="public/assets/css/owl.transitions.css" rel="stylesheet">
    <link href="public/assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="public/assets/css/style1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        @media screen and (max-width: 768px) {
            h5 {
                color: #666;
                overflow-wrap: break-word;
                text-align: justify;
                margin: 5%;
            }
        }


        .contactusbtn {
            font-size: 16px;
            color: var(--color-white);
            background: var(--color-primary);
            padding: 8px 23px;
            border-radius: 4px;
            transition: 0.3s;
            font-family: var(--font-secondary);
            outline: none;
            border: none;
            box-shadow: none;

        }

        .contactusbtn:hover {
            background: var(--color-primary-dark);
        }

        .aboutus {
            transition: 1.5s;
        }

        .center {
            margin: auto;
            max-width: 60%;
            width: 60%;
            height: auto;
            border: 5px solid #EEEEE4;
            padding: 183px;
        }

        .aboutus:hover {
            transform: scale(1.3);

            z-index: 2;

        }

        #cover-spin::after {
            content: '';
            display: block;
            position: absolute;
            left: 48%;
            top: 40%;
            width: 40px;
            height: 40px;
            border-style: solid;
            border-color: black;
            border-top-color: transparent;
            border-width: 4px;
            border-radius: 50%;
            -webkit-animation: spin .8s linear infinite;
            animation: spin .8s linear infinite;
        }

        /* Roller coaster loader */

        .loader-wrapper {
            position: fixed;
            z-index: 9999;
            height: 20%;
            width: 10%;
            margin: auto;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
        }

        .loader-wrapper:before {
            content: '';
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .loader-wrapper .loader {
            width: 148px;
            height: 100px;
            top: 0;
            left: 0;
            position: absolute;
        }

        .loader-wrapper .loader:after {
            content: "";
            top: auto;
            position: absolute;
            display: block;
            animation: shadow 1.2s infinite linear;
            -moz-animation: shadow 1.2s infinite linear;
            bottom: 0em;
            left: 0;
            height: 0.25em;
            width: 1em;
            border-radius: 50%;
            background-color: #034466;
            opacity: 0.3;
        }

        .loader-wrapper .loader .roller,
        .loader-wrapper .loader .roller:last-child {
            width: 70px;
            height: 70px;
            position: absolute;
            top: 0;
            left: 0;
            -webkit-animation: rollercoaster 1.2s infinite linear;
            -webkit-transform: rotate(135deg);
            -moz-animation: rollercoaster 1.2s infinite linear;
            -moz-transform: rotate(135deg);
            animation: rollercoaster 1.2s infinite linear;
            transform: rotate(135deg);
        }

        .loader-wrapper .loader .roller:last-child {
            left: auto;
            right: 0;
            -webkit-transform: rotate(-45deg);
            -webkit-animation: rollercoaster2 1.2s infinite linear;
            -moz-transform: rotate(-45deg);
            -moz-animation: rollercoaster2 1.2s infinite linear;
            transform: rotate(-45deg);
            animation: rollercoaster2 1.2s infinite linear;
        }

        .loader-wrapper .loader .roller:before,
        .loader-wrapper .loader .roller:last-child:before {
            content: "";
            display: block;
            width: 15px;
            height: 15px;
            background: #000;
            border-radius: 50%;
        }

        .loader-wrapper .loader.loader-2:after {
            -webkit-animation-delay: 0.15s;
            animation-delay: 0.15s;
        }

        .loader-wrapper .loader.loader-2 .roller {
            -webkit-animation-delay: 0.15s;
            animation-delay: 0.15s;
        }

        .loader-wrapper .loader.loader-3:after {
            -webkit-animation-delay: 0.3s;
            animation-delay: 0.3s;
        }

        .loader-wrapper .loader.loader-3 .roller {
            -webkit-animation-delay: 0.3s;
            animation-delay: 0.3s;
        }

        @-webkit-keyframes rollercoaster {
            0% {
                -webkit-transform: rotate(135deg);
            }

            8% {
                -webkit-transform: rotate(240deg);
            }

            20% {
                -webkit-transform: rotate(300deg);
            }

            40% {
                -webkit-transform: rotate(380deg);
            }

            45% {
                -webkit-transform: rotate(440deg);
            }

            50% {
                -webkit-transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                -webkit-transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                -webkit-transform: rotate(495deg);
                opacity: 0;
            }
        }

        @-webkit-keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                -webkit-transform: rotate(-45deg);
            }

            58% {
                -webkit-transform: rotate(-160deg);
            }

            70% {
                -webkit-transform: rotate(-240deg);
            }

            80% {
                -webkit-transform: rotate(-300deg);
            }

            90% {
                -webkit-transform: rotate(-340deg);
            }

            100% {
                -webkit-transform: rotate(-405deg);
            }
        }

        @-webkit-keyframes shadow {
            0% {
                opacity: 0.3;
                -webkit-transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                -webkit-transform: translateX(30px) scale(2, 2);
            }

            13% {
                -webkit-transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                -webkit-transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                -webkit-transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                -webkit-transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                -webkit-transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                -webkit-transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                -webkit-transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                -webkit-transform: translateX(60px);
                opacity: 0.3;
            }
        }

        /* Moz */
        @-moz-keyframes rollercoaster {
            0% {
                -moz-transform: rotate(135deg);
            }

            8% {
                -moz-transform: rotate(240deg);
            }

            20% {
                -moz-transform: rotate(300deg);
            }

            40% {
                -moz-transform: rotate(380deg);
            }

            45% {
                -moz-transform: rotate(440deg);
            }

            50% {
                -moz-transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                -moz-transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                -moz-transform: rotate(495deg);
                opacity: 0;
            }
        }

        @-moz-keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                -moz-transform: rotate(-45deg);
            }

            58% {
                -moz-transform: rotate(-160deg);
            }

            70% {
                -moz-transform: rotate(-240deg);
            }

            80% {
                -moz-transform: rotate(-300deg);
            }

            90% {
                -moz-transform: rotate(-340deg);
            }

            100% {
                -moz-transform: rotate(-405deg);
            }
        }

        @-moz-keyframes shadow {
            0% {
                opacity: 0.3;
                -moz-transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                -moz-transform: translateX(30px) scale(2, 2);
            }

            13% {
                -moz-transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                -moz-transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                -moz-transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                -moz-transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                -moz-transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                -moz-transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                -moz-transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                -moz-transform: translateX(60px);
                opacity: 0.3;
            }
        }

        /* No-prefix */
        @keyframes rollercoaster {
            0% {
                transform: rotate(135deg);
            }

            8% {
                transform: rotate(240deg);
            }

            20% {
                transform: rotate(300deg);
            }

            40% {
                transform: rotate(380deg);
            }

            45% {
                transform: rotate(440deg);
            }

            50% {
                transform: rotate(495deg);
                opacity: 1;
            }

            50.1% {
                transform: rotate(495deg);
                opacity: 0;
            }

            100% {
                transform: rotate(495deg);
                opacity: 0;
            }
        }


        @keyframes rollercoaster2 {
            0% {
                opacity: 0;
            }

            49.9% {
                opacity: 0;
            }

            50% {
                opacity: 1;
                transform: rotate(-45deg);
            }

            58% {
                transform: rotate(-160deg);
            }

            70% {
                transform: rotate(-240deg);
            }

            80% {
                transform: rotate(-300deg);
            }

            90% {
                transform: rotate(-340deg);
            }

            100% {
                transform: rotate(-405deg);
            }
        }

        @keyframes shadow {
            0% {
                opacity: 0.3;
                transform: translateX(65px) scale(0.5, 0.5);
            }

            8% {
                transform: translateX(30px) scale(2, 2);
            }

            13% {
                transform: translateX(0px) scale(1.3, 1.3);
            }

            30% {
                transform: translateX(-15px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            50% {
                transform: translateX(60px) scale(1.2, 1.2);
                opacity: 0.3;
            }

            60% {
                transform: translateX(130px) scale(2, 2);
                opacity: 0.05;
            }

            65% {
                transform: translateX(145px) scale(1.2, 1.2);
            }

            80% {
                transform: translateX(120px) scale(0.5, 0.5);
                opacity: 0.1;
            }

            90% {
                transform: translateX(80px) scale(0.8, 0.8);
            }

            100% {
                transform: translateX(60px);
                opacity: 0.3;
            }
        }

       

        .mission-vision-values {
            background-color: #f9f9f9;
            padding: 40px 0;
            text-align: center;
        }

        .custom-icon {
            color: var(--primary);
            font-size: 2.8125rem;
            /* Adjust the font size as needed */
            /* Add more custom styles here */
        }

        .card {
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 20px;
            margin: 20px;
            transition: transform 0.2s;
        }

        .card h3 {
            font-size: 24px;
            color: #333;
        }

        .card p {
            font-size: 16px;
            color: #666;
            text-align: justify;
            overflow-wrap: break-word;

        }

        .card:hover {
            transform: scale(1.05);
            /* Add a slight scale effect on hover for a card-like interaction */
        }
    </style>
</head>

<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        <div class="preloader">
            <div class="loader">
                <div class="gear two">
                    <svg viewbox="0 0 100 100" fill="var(--dark)">
                        <path d="M97.6,55.7V44.3l-13.6-2.9c-0.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7l-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6      c-3.3,0.8-6.4,2.1-9.3,3.9l-11.7-7.6l-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c0.8,3.3,2.1,6.4,3.9,9.3      l-7.6,11.7l8,8L32.1,80c2.9,1.7,6,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-0.8,6.4-2.1,9.3-3.9l11.7,7.6l8-8L80,67.9      c1.7-2.9,3.1-6,3.9-9.3L97.6,55.7z M50,65.6c-8.7,0-15.6-7-15.6-15.6s7-15.6,15.6-15.6s15.6,7,15.6,15.6S58.7,65.6,50,65.6z"></path>
                    </svg>
                </div>
                <div class="gear three">
                    <svg viewbox="0 0 100 100" fill="var(--primary)">
                        <path d="M97.6,55.7V44.3l-13.6-2.9c-0.8-3.3-2.1-6.4-3.9-9.3l7.6-11.7l-8-8L67.9,20c-2.9-1.7-6-3.1-9.3-3.9L55.7,2.4H44.3l-2.9,13.6      c-3.3,0.8-6.4,2.1-9.3,3.9l-11.7-7.6l-8,8L20,32.1c-1.7,2.9-3.1,6-3.9,9.3L2.4,44.3v11.4l13.6,2.9c0.8,3.3,2.1,6.4,3.9,9.3      l-7.6,11.7l8,8L32.1,80c2.9,1.7,6,3.1,9.3,3.9l2.9,13.6h11.4l2.9-13.6c3.3-0.8,6.4-2.1,9.3-3.9l11.7,7.6l8-8L80,67.9      c1.7-2.9,3.1-6,3.9-9.3L97.6,55.7z M50,65.6c-8.7,0-15.6-7-15.6-15.6s7-15.6,15.6-15.6s15.6,7,15.6,15.6S58.7,65.6,50,65.6z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <!-- end preloader -->

        <?php include("public/include/header.php") ?>


        <section id="carousel" class="hero-slider hero-style-3  carousel-item active">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" style="background-image: url( 'public/assets/img/a3.png');">
                            <div class="container">
                                <div class="slide-title">
                                    <h2>About Us </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- swiper controls -->

            </div>
        </section>
        <!-- contact us section  -->
        <section id="about" class="quote-section quote-section-s2">
            <div class="container">
                <div class="row justify-content-center">

                    <div class="content-area clearfix">
                        <?php foreach ($company as $c) { ?>

                            <div class="about">
                                <h1 style="color: var(--primary);"><?= $c['name'] ?></h1>
                                <div class="details">
                                <?php } ?>

                                <?php foreach ($about as $ab) { ?>
                                    <p>
                                    <h3><?= $ab['title'] ?></h3>
                                    <p style="color:#666 ; overflow-wrap:break-word;text-align:justify;"><?= $ab['about_us_description'] ?></p>
                                    </p>
                                <?php } ?>

                                </div>
                            </div>
                    </div>
                </div>
        </section>
        <!-- end contact us section  -->

        <section class="mission-vision-values">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="card" style="height: 300px;">
                            <?php foreach ($mission as $m) { ?>
                                <div class="card-body">
                                    <h3><?= $m['title'] ?></h3>
                                    <p><?= $m['about_us_description'] ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="card" style="height: 300px;">
                            <?php foreach ($vission as $v) { ?>
                                <div class="card-body">
                                    <h3><?= $v['title'] ?></h3>
                                    <p><?= $v['about_us_description'] ?></p>
                                </div>
                            <?php  } ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="card" style="height: 300px;">
                            <?php foreach ($value as $vl) {
                            ?>
                                <div class="card-body">
                                    <h3><?= $vl['title'] ?></h3>
                                    <p><?= $vl['about_us_description'] ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<!-- start partners-section -->
<section id="partners" class="partners-section" style="margin-top:5%;margin-bottom:5%">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="section-title-s5">
                    <span style="text-align:center;color:var(--primary);">Clients</span>
                </div>
                <div class="partner-grids partners-slider">
                    <?php foreach ($brand as $b) { ?>
                        <div class="grid">
                        <div class="container container-lineardd"></div>
                            <img src="<?php echo FETCH_IMAGE; ?>brand/<?= $b['image'] ?>" style="border:2px solid black;border-radius:8%;">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end partners-section -->



        <!-- end site-footer -->
        <?php include("public/include/footer.php") ?>


    </div>
    <!-- end of page-wrapper -->



    <!-- All JavaScript files
    ================================================== -->
    <script src="public/assets/js/jquery.min.js"></script>
    <script src="public/assets/js/bootstrap.min.js"></script>

    <!-- Plugins for this template -->
    <script src="public/assets/js/jquery-plugin-collection.js"></script>

    <!-- Custom script for this template -->
    <script src="public/assets/js/script.js"></script>

    <script>
        // Get the modal element
        var modal = document.getElementById('myModal');

        // Get the <span> element that closes the modal
        var closeButton = document.getElementsByClassName('close')[0];

        // Get the description element in the modal
        var modalDescription = document.getElementById('modal-description');

        // Function to open the modal and set the description
        function openModal(description) {
            modal.style.display = 'block';
            modalDescription.innerHTML = description;
        }

        // Function to close the modal
        function closeModal() {
            modal.style.display = 'none';
        }

        // Event listener for clicking "Read More" links
        var readMoreLinks = document.querySelectorAll('.read-more');
        readMoreLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                var description = this.getAttribute('data-description');
                openModal(description);
            });
        });

        // Event listener for the close button
        closeButton.addEventListener('click', closeModal);

        // Event listener for clicking outside the modal to close it
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });


        function addContactus() {
            var name = $('#name').val();
            var email = $('#email').val();
            var mobile = $('#mobile').val();
            var description = $('#description').val();
            $('.loader-wrapper').css('display', 'block');
            $.ajax({
                url: "<?= ABOUT_PATH ?>/contact",
                datatype: "json",
                type: 'POST',
                data: JSON.stringify({
                    'name': name,
                    'email': email,
                    'mobile': mobile,
                    'description': description
                }),
                success: function(data) {
                    console.log(data);
                    if (data == "success") {
                        $('.loader-wrapper').css('display', 'none');
                        swal({
                                icon: 'success',
                                title: 'Contact Us',
                                text: 'Your details have been submitted successfully!!!',
                            })
                            .then(function() {
                                //   window.location.reload();
                            })

                    } else {
                        $('.loader-wrapper').css('display', 'none');
                        $("#error-message").html(data);
                    }

                },
                error: function(data) {
                    $('.loader-wrapper').css('display', 'none');
                    console.log("error is" + JSON.stringify(data));
                }
            });
        }
    </script>
</body>

<!-- dustech/index-3.html  13 Nov 2019 12:55:21 GMT -->

</html>