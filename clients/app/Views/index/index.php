<!DOCTYPE html>
<html lang="en">
<style>
:root {
  --primary: #bc4e16c7; /* 1E60AA */
 --secondary: #bc4e16c7;
 --light: #EDF1FC;
 --dark: #474749;
}
    .searchbody {
        border: 0;
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    .searchbody,
    button,
    input {
        font: 1em Hind, sans-serif;
        line-height: 1.5em;
    }

    .searchbody,
    input {
        color: #171717;
    }

    .searchbody,
    .search-bar {
        display: flex;
    }

    .searchbody {
        background: #f1f1f1;
        /* height: 15%; */
        margin-bottom: 4%;
    }

    .search-bar input,
    .search-btn,
    .search-btn:before,
    .search-btn:after {
        transition: all 0.25s ease-out;
    }

    .search-bar input,
    .search-btn {
        width: 3em;
        height: 3em;
    }

    .search-bar input:invalid:not(:focus),
    .search-btn {
        cursor: pointer;
    }

    .search-bar,
    .search-bar input:focus,
    .search-bar input:valid {
        width: 100%;
    }

    .search-bar input:focus,
    .search-bar input:not(:focus)+.search-btn:focus {
        outline: transparent;
    }

    .search-bar {
        margin: auto;
        padding: 1.5em;
        justify-content: center;
        max-width: 30em;
    }

    .search-bar input {
        background: transparent;
        border-radius: 1.5em;
        box-shadow: 0 0 0 0.4em #171717 inset;
        padding: 0.75em;
        transform: translate(0.5em, 0.5em) scale(0.5);
        transform-origin: 100% 0;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .search-bar input::-webkit-search-decoration {
        -webkit-appearance: none;
    }

    .search-bar input:focus,
    .search-bar input:valid {
        background: #fff;
        border-radius: 0.375em 0 0 0.375em;
        box-shadow: 0 0 0 0.1em #d9d9d9 inset;
        transform: scale(1);
    }

    .search-btn {
        background: #171717;
        border-radius: 0 0.75em 0.75em 0 / 0 1.5em 1.5em 0;
        padding: 0.75em;
        position: relative;
        transform: translate(0.25em, 0.25em) rotate(45deg) scale(0.25, 0.125);
        transform-origin: 0 50%;
    }

    .search-btn:before,
    .search-btn:after {
        content: "";
        display: block;
        opacity: 0;
        position: absolute;
    }

    .search-btn:before {
        border-radius: 50%;
        box-shadow: 0 0 0 0.2em #f1f1f1 inset;
        top: 0.75em;
        left: 0.75em;
        width: 1.2em;
        height: 1.2em;
    }

    .search-btn:after {
        background: #f1f1f1;
        border-radius: 0 0.25em 0.25em 0;
        top: 51%;
        left: 51%;
        width: 0.75em;
        height: 0.25em;
        transform: translate(0.2em, 0) rotate(45deg);
        transform-origin: 0 50%;
    }

    .search-btn span {
        display: inline-block;
        overflow: hidden;
        width: 1px;
        height: 1px;
    }

    /* Active state */
    .search-bar input:focus+.search-btn,
    .search-bar input:valid+.search-btn {
        background: #fd5f17;
        border-radius: 0 0.375em 0.375em 0;
        transform: scale(1);
    }

    .search-bar input:focus+.search-btn:before,
    .search-bar input:focus+.search-btn:after,
    .search-bar input:valid+.search-btn:before,
    .search-bar input:valid+.search-btn:after {
        opacity: 1;
    }

    .search-bar input:focus+.search-btn:hover,
    .search-bar input:valid+.search-btn:hover,
    .search-bar input:valid:not(:focus)+.search-btn:focus {
        background: #fd5f17;
    }

    .search-bar input:focus+.search-btn:active,
    .search-bar input:valid+.search-btn:active {
        transform: translateY(1px);
    }

    @media screen and (prefers-color-scheme: dark) {

        .searchbody,
        input {
            color:var(--dark);
        }

        .searchbody {
            background: var(--dark);
        }

        .search-bar input {
            box-shadow: 0 0 0 0.4em #f1f1f1 inset;
        }

        .search-bar input:focus,
        .search-bar input:valid {
            /* background: #3d3d3d; */
            box-shadow: 0 0 0 0.1em #3d3d3d inset;
        }
        .search-btn {
            background: #f1f1f1;
        }
    }

    .background-carousel {
    background-color: #d9d9d9;
    color: orange;
    opacity: 0.8;
    padding: 1em;
    background: linear-gradient(to right, white 50%, #ec8e5ec7 50%);
    background-size: 200% 100%;
    background-position: right bottom;
    transition: all .5s ease-out;
}

.background-carousel:hover {
    background-position: left bottom;
    color: white;  /* Change text color to white on hover */
    border-color: var(--main-color);
}

    .container-linear12
{
    background-image:linear-gradient(to right, rgb(78 42 46 / 20%) 0%, rgba(244, 200, 208, 0.0) 100%);
    background-size: cover; /* or 'contain' */
    position: absolute;
    width: 28% !important;
    height:16%;
    border-radius: 6%;
}
.container-lineara {
    background-image: linear-gradient(to right, rgb(78 42 46 / 20%) 0%, rgba(244, 200, 208, 0.0) 100%);
    background-size: cover;
    position: absolute;
    width: 94% !important;
    height: 88%;
    margin-top: 4%;
    margin-left: 3.5% !important;
}
.container-linear1
{
    background-image: linear-gradient(to right, rgb(78 42 46 / 20%) 0%, rgba(244, 200, 208, 0.0) 100%);
    background-size: cover; /* or 'contain' */
    position: absolute;
    width: 28% !important;
    height:14.5%;
    border-radius: 4%;
}


    .c {
        color: #000 !important;
        overflow-wrap: break-word;
    }

    .b {
        color: #000 !important;
    }

.c:hover,
.b:hover {
    color: orange; /* Change color to orange on hover */
}

    .bht
    {
        background-color:var(--dark) !important;
        color:white !important;
    }
</style>

<!-- dustech/index-3.html  13 Nov 2019 12:55:20 GMT -->
<?php include("public/include/header.php") ?>
<!-- start of hero -->
<!-- Include Swiper CSS -->
<!-- <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"> -->

<!-- Include Swiper JS -->
<!-- <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script> -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="YOUR_CORRECT_INTEGRITY_HASH" crossorigin="anonymous">

<!-- Your script that uses Swiper -->
<script src="public/assets/js/script.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

<section class="hero-slider hero-style-3">
    <div class="swiper-container">
        <div class="swiper-wrapper">
            <?php if (empty($carousel)) { ?>

                <div class="swiper-slide">
                    <div class="slide-inner slide-bg-image" data-background="public/assets/img/slider/slide-4.jpg">
                        <div class="container">
                            <div data-swiper-parallax="300" class="slide-title">
                                <h2>Quality Never Goes out of Style</h2>
                            </div>
                            <div data-swiper-parallax="400" class="slide-text">
                                <p>Recently cut out of an illustrated magazine and housed in a nice, gilded frame. It showed a lady fitted out with a fur hat and fur boa</p>
                            </div>
                            <div class="clearfix"></div>
                            <div data-swiper-parallax="500" class="slide-btns">
                                <a href="<?= INDEX_PATH ?>#industry" class="theme-btn bht">Our services</a>
                                <a href="<?= GALLARY_PATH ?>" class="theme-btn bht">More about us</a>
                            </div>
                        </div>
                    </div> <!-- end slide-inner -->
                </div> <!-- end swiper-slide -->
            <?php } else { ?>
                <?php foreach ($carousel as $c) { ?>
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="<?php echo FETCH_IMAGE . 'carousel/' . $c['file_url']; ?>">
                            <div class="container background-carousel">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2 class="c"><?= $c['title'] ?></h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p class="b"><?= $c['sub_title'] ?></p>
                                </div>

                                <div class="clearfix"></div>
                                <div data-swiper-parallax="500" class="slide-btns">
                                    <a href="<?= INDEX_PATH ?>#industry" class="theme-btn buttonee">Our services</a>
                                    <a href="<?= GALLARY_PATH ?>" class="theme-btn buttonee">More about us</a>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                <?php } ?>
            <?php } ?>
        </div>
        <!-- end swiper-wrapper -->

        <!-- swipper controls -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>
<!-- end of hero slider -->


<!-- start feature-section-s2 -->
<section class="features-section-s2">

    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <?php foreach ($achivements as $a) { ?>
                    <div class="feature-grids clearfix">
                        <?php if ($a['id'] == 1) { ?>
                            <div class="grid">
                                <div class="icon">
                                    <i class="fi flaticon-star"></i>
                                </div>
                                <span class="count">01.</span>
                                <h4><?= $a['title'] ?></h4>
                            </div>
                        <?php } ?>
                        <?php if ($a['id'] == 2) { ?>
                            <div class="grid" style="background-color: var(--primary);">
                                <div class="icon">
                                    <i class="fi flaticon-trophy" style="color: #fff !important;"></i>
                                </div>
                                <span class="count">02.</span>
                                <h4 style="color: #fff;"><?= $a['title']  ?></h4>
                            </div>
                        <?php } ?>
                        <?php if ($a['id'] == 3) { ?>
                            <div class="grid">
                                <div class="icon">
                                    <i class="fi flaticon-leadership"></i>
                                </div>
                                <span class="count">03.</span>
                                <h4><?= $a['title'] ?></h4>
                            </div>
                    <?php }
                    } ?>
                    </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end feature-section-s2 -->


<!-- start service-section-s2 -->
<section id="industry" class="service-section-s2 section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-md-6">
                <div class="section-title-s2">
                    <span>Our Industry Solutions</span>
                    <?php foreach ($servicetag as $c) {  ?>
                        <h2><?= $c['title'] ?></h2>
                </div>
            </div>
            <div class="col col-md-6">
                <div class="title-text">
                    <p> <?= $c['subtitle'] ?> </p>

                </div>
            <?php } ?>

            </div>
        </div>
 <div class="row">
    <div class="col col-xs-4">
        <div class="input-group mb-3 searchsearvice">
            <input type="text" id="servicessearch" class="form-control" id="searchInput" placeholder="Search Here..." onkeyup="servicesearch()">
        </div>
    </div>
</div>

        <div class="row">
            <div class="col col-xs-12">
                <div class="service-grids clearfix">
                    <?php foreach ($features as $f) { ?>
                        <div class="grid">
                        <div class="container container-linear12"></div>
                            <img src="<?php echo FETCH_IMAGE; ?>services/<?= $f['image'] ?>" alt="" width="" height="">
                            <h4 class="ss" ><a ><?= $f['title'] ?></a></h4>
                            <p class="ss1" ><?= $f['subtitle'] ?></p>
                            <a class="read-more" data-img="<?php echo FETCH_IMAGE; ?>services/<?= $f['image'] ?>" data-title="<?= $f['title'] ?>" data-description="<?= $f['description'] ?>">Read More <i class="fi flaticon-next"></i></a>
                        </div>
                        <div id="myModal" class="modal">
                            <div class="row modal-content">
                                <div class="col-lg-6">  
                                <div class="image-card">
                                        <div class="image-section">
                                        <!-- <div class="container container-lineara"></div> -->
                                        <img class="img-fluid" src="your-image.jpg" alt="Image Description" id="modalImage">
                                        </div>
                                    </div>  </div>
                                    <div class="col-lg-6">  
                                    <span class="close">&times;</span>

                                <div class="modal-header">
                                    <h2 id="modal-header-text" style="margin-top:-5px;margin-bottom:1px">Modal Header</h2>
                                </div>
                                <div class="content-container">
                                    
                                    <div class="description">
                                        <p id="modal-description">Modal Description goes here.</p>
                                    </div>
                                </div>
                                    </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end service-section-s2 -->


<!-- start why-choose-section -->
<section class="why-choose-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                <div class="section-title-s3">
                    <span>Why Choose Us !</span>
                    <?php foreach ($tagw as $tw) { ?>

                        <h2><?= $tw['title'] ?></h2>
                        <p><?= $tw['subtitle'] ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col col-xs-12">
                <div class="why-choose-grids clearfix">
                    <?php foreach ($whychooseus as $w) { ?>
                        <div class="grid">
                            <div class="icon"><i class=" <?= $w['icon'] ?>" style=" color: <?= $w['iconcolor'] ?> ; font-size:45px;"></i></div>
                            <h3><?= $w['title'] ?></h3>
                            <p><?= $w['subtitle'] ?></p>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end why-choose-section -->


<!-- start testimonials-section-s2 -->
<section class="testimonials-section-s2 section-padding" id="testimonials">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-lg-offset-3">
                <div class="section-title-s4">
                    <span>Testimonials</span>
                    <?php foreach ($tagt as $t) { ?>
                        <h2><?= $t['title'] ?></h2>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col col-xs-12">
                <div class="testimonial-grids clearfix">
                    <?php foreach ($testimonials as $t) { ?>
                        <div class="grid">
                            <div class="quote">
                                <p><?= $t['description'] ?></p>
                            </div>
                            <div class="client-info">
                                <div class="img-holder">

                                    <img src="<?php echo FETCH_IMAGE; ?>testimonials/<?= $t['image'] ?>" style="width:63px; height:63%;">
                                </div>
                                <div class="details">
                                    <h5><?= $t['name'] ?></h5>
                                    <p><?= $t['position'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end testimonials-section-s2 -->


<!-- start featured-project  section-s2 -->
<section id="project" class="featured-project-section-s2 section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                <div class="section-title-s5">
                    <?php foreach ($tagp as $p) { ?>
                        <span style="">Featured Projects </span>
                        <h2 style="overflow-wrap:break-word;"> <?= $p['title'] ?></h2></span>
                        <p style="overflow-wrap:break-word;"><?= $p['subtitle'] ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <section class="searchbody" id="search_section">
    <div class="search-bar">
        <input type="search" name="search" id="searchInput" oninput="searchFunction()" required>
        <button class="search-btn" type="button">
            <span>Search</span>
        </button>
    </div>
</section>

    <div class="content-area">
    <div class="project-grids featured-project-slider clearfix" id="project-carousel">
            <?php
            $count = 1;
            foreach ($faq as $f) { ?>
                <div class="grid item">
                    <div class="img-holder">
                    <div class="container container-lineard"></div>

                        <img src="<?php echo FETCH_IMAGE; ?>faq/<?= $f['image'] ?>" alt>
                    </div>
                    <div class="overlay">
                        <span class="count"><?= $count ?>.</span>
                        <h3 class="base" style="overflow-wrap:break-word;"><?= $f['title'] ?></h3>
                        <p class="base" style="overflow-wrap:break-word;"><?= $f['subtitle'] ?></p>
                        <a class="read-more btn btn-orange" data-title="<?= $f['title'] ?>" data-img="<?php echo FETCH_IMAGE; ?>faq/<?= $f['image'] ?>" data-description="<?= $f['description'] ?>">Read More <i class="fi flaticon-next"></i></a>
                    </div>
                </div>
            <?php
                $count++;
            } ?>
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
                    <span style="text-align:center;color:var(--primary);">Brand Association</span>
                </div>
                <div class="partner-grids partners-slider">
                    <?php foreach ($brandassociation as $b) { ?>
                        <div class="grid">
                        <div class="container container-lineardd"></div>
                            <img src="<?php echo FETCH_IMAGE; ?>brandassociation/<?= $b['image'] ?>" style="border:2px solid black;border-radius:8%;">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end partners-section -->

<!-- start fun-fact-section -->
<section class="fun-fact-section">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="fun-fact-grids clearfix">
                    <?php foreach ($fact as $fa) { ?>

                        <div class="grid">
                            <div class="info">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <i class="<?= $fa['icon'] ?>" style="font-size: 3rem;color:var(--dark);"></i>
                                    </div>
                                    <h3><span class="odometer" data-count="<?= $fa['count'] ?>">00</span>+</h3>
                                    <p><?= $fa['title'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end fun-fact-section -->


<!-- start team-section -->
<section class="team-section section-padding" id="team">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                <div class="section-title-s5">
                    <span>Our Team</span>
                    <?php foreach ($tagteam as $t) { ?>

                        <h2><?= $t['title'] ?></h2>
                        <p><?= $t['subtitle'] ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col col-xs-12">
                <div class="team-grids">
                    <?php foreach ($team as $t) { ?>
                        <div class="grid">
                            <div class="img-social">
                                <div class="img-holder">
                                <div class="container container-linearb"></div>

                                    <img src="<?php echo FETCH_IMAGE; ?>team/<?= $t['image'] ?>" alt>
                                </div>
                                <div class="social">
                                    <ul>
                                        <?php if ($t['facebook_status'] == 1) { ?>
                                            <li><a class="social-media-links" href="<?= $t['facebook_link'] ?>"><i class="ti-facebook"></i></a></li>
                                        <?php } ?>

                                        <?php if ($t['twitter_status'] == 1) { ?>
                                            <li><a class="social-media-links" href="<?= $t['twitter_link'] ?>"><i class="ti-twitter-alt"></i></a></li>
                                        <?php } ?>

                                        <?php if ($t['linkedin_status'] == 1) { ?>
                                            <li><a class="social-media-links" href="<?= $t['linkedin_link'] ?>"><i class="ti-linkedin"></i></a></li>
                                        <?php } ?>

                                        <?php if ($t['instagram_status'] == 1) { ?>
                                            <li><a class="social-media-links" href="<?= $t['instagram_link'] ?>"><i class="ti-instagram"></i></a></li>
                                        <?php } ?>
                                    </ul>

                                </div>
                            </div>
                            <div class="details">
                                <h3><?= $t['name'] ?></h3>
                                <span><?= $t['position'] ?></span>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div> <!-- end container -->
</section>
<!-- end team-section -->


<!-- start quote-section-s2 -->
<section class="quote-section quote-section-s2">
    <div class="content-area clearfix">
        <?php foreach ($template as $t) { ?>
            <div class="left-col">
                <h2><?= $t['title'] ?></h2>
                <div class="details">
                    <p><?= $t['subtitle'] ?></p>
                <?php } ?>
                <div class="clearfix">
                    <?php foreach ($points as $p) { ?>
                        <ul>
                            <li><i class="ti-check"></i><?= $p['point'] ?> </li>
                        </ul>
                    <?php } ?>
                </div>
                <div class="btns">
                    <?php foreach ($company as $c) {  ?>
                        <a href="https://wa.me/<?= $c['contactno'] ?>" class="theme-btn">Contact Us through WhatsApp</a>
                    <?php } ?>
                </div>
                </div>
            </div>
            <div class=" form right-col">
                <div class="quote-area">
                    <?php foreach ($contactformtags as $n) { ?>

                        <h2 style="overflow-wrap:break-word;"><?= $n['title'] ?> </h2>
                        <p style="overflow-wrap:break-word;"><?= $n['subtitle'] ?></p>
                    <?php  } ?>
                    <div id="contact">
                        <div style="margin-bottom: 20px;">
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name*" required>
                            <span class="name-error" id="name-error" style=" color : red ; "></span>
                        </div>
                        <div style="margin-bottom: 20px;">

                            <input type="email" class="form-control" name="email" id="email" placeholder="Email*" required>
                            <span class="email-error" id="email-error" style=" color : red ; "></span>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Phone*" required>
                            <span class="mobile-error" id="mobile-error" style=" color : red ; "></span>

                        </div>
                        <div style="margin-bottom: 20px;">
                            <textarea class="form-control" name="description" id="description" placeholder="Case Description..." required></textarea>
                            <span class="description-error" id="description-error" style=" color : red ; "></span>

                        </div>
                        <div class="submit-area" style="margin-bottom: 20px;">
                            <button class="theme-btn" onclick="return addContactus()">Submit</button>
                        </div>
                        <div class="loader-wrapper" style="display:none">
                            <div class="loader">
                                <div class="roller"></div>
                                <div class="roller"></div>
                            </div>
                            <div class="loader loader-2">
                                <div class="roller"></div>
                                <div class="roller"></div>
                            </div>
                            <div class="loader loader-3">
                                <div class="roller"></div>
                                <div class="roller"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </div>
    </div>
</section>
<!-- end quote-section-s2 -->


<!-- start blog-section -->
<section id="Infrastructure" class="blog-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2">
                <div class="section-title-s5">
                    <span> Infrastructure</span>
                    <?php foreach ($tagn as $n) { ?>

                        <h2><?= $n['title'] ?> </h2>
                        <p><?= $n['subtitle'] ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col col-xs-12">
                <div class="blog-grids">
                    <?php foreach ($news as $n) { ?>
                        <div class="grid">
                            <div class="entry-media">
                            <div class="container container-linearc"></div>

                                <img src="<?php echo FETCH_IMAGE; ?>news/<?= $n['image'] ?>" alt>
                            </div>
                            <div class="entry-body">
                                <!-- <div class="cats">Industry, Factory</div> -->
                                <h4><a><?= $n['title'] ?></a></h4>
                                <p class="date" style="overflow-wrap:break-word;"><?= $n['date'] ?></p>
                                <a class="read-more" data-title="<?= $n['title'] ?>" data-img="<?php echo FETCH_IMAGE; ?>news/<?= $n['image'] ?>" data-description="<?= $n['description'] ?>" style="cursor:pointer;">Read More <i class="fi flaticon-next"></i></a>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end blog-section -->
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
<script src="public/assets/js/jquery.min.js"></script>
<script src="public/assets/js/bootstrap.min.js"></script>

<!-- Plugins for this template -->
<script src="public/assets/js/jquery-plugin-collection.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Custom script for this template -->
<script src="public/assets/js/script.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Load the Latest Bootstrap 5 Framework -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>

<!-- <script src="<?= ASSETSPATH ?>/js/iconpicker/bootstrapicon-iconpicker.js"></script> -->

<script src="<?= ASSETSPATH ?>/js/jquery.min.js"></script>
<script src="<?= ASSETSPATH ?>/js/bootstrap.min.js"></script>

<!-- Plugins for this template -->
<script src="<?= ASSETSPATH ?>/js/jquery-plugin-collection.js"></script>



<!-- <script>
    var modal = document.getElementById('myModal');
    var closeButton = document.getElementsByClassName('close')[0];
    var modalDescription = document.getElementById('modal-description');
    var modalTitle = document.getElementById('modal-header-text');
    var modalImage = document.getElementById("modalImage");

    function openModal(description, title, imageSource) {
        modal.style.display = 'block';
        modalDescription.innerHTML = description;
        modalTitle.innerHTML = title;
        modalImage.src = imageSource;
    }

    function closeModal() {
        modal.style.display = 'none';
    }
    var readMoreLinks = document.querySelectorAll('.read-more');
    readMoreLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            var description = this.getAttribute('data-description');
            var title = this.getAttribute('data-title');
            var imageSource = this.getAttribute('data-img');

            openModal(description, title, imageSource);
        });
    });
    closeButton.addEventListener('click', closeModal);
    window.addEventListener('click', function(event) {
        if (event.target == modal) {
            closeModal();
        }
    });
</script> -->
<script>
    var modal = document.getElementById('myModal');
    var closeButton = document.getElementsByClassName('close')[0];
    var modalDescription = document.getElementById('modal-description');
    var modalTitle = document.getElementById('modal-header-text');
    var modalImage = document.getElementById("modalImage");

    function openModal(description, title, imageSource) {
        modal.style.display = 'block';
        modalDescription.innerHTML = description;
        modalTitle.innerHTML = title;
        modalImage.src = imageSource;

        // Get the height of the image
        var imageHeight = modalImage.naturalHeight;
        console.log("Image height:", imageHeight);

        if(imageHeight > 500)
        {
            imageHeight=620;
        }
        // Set max-height of description class
        var descriptionElement = document.querySelector('.description');
        descriptionElement.style.maxHeight = imageHeight + 'px';
    }

    function closeModal() {
        modal.style.display = 'none';
    }
    var readMoreLinks = document.querySelectorAll('.read-more');
    readMoreLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            var description = this.getAttribute('data-description');
            var title = this.getAttribute('data-title');
            var imageSource = this.getAttribute('data-img');

            openModal(description, title, imageSource);
        });
    });
    closeButton.addEventListener('click', closeModal);
    window.addEventListener('click', function(event) {
        if (event.target == modal) {
            closeModal();
        }
    });
</script>



<script>
    function addContactus() {
        //console.log("functiojn is ghetting called");
        var name = $('#name').val();
        var email = $('#email').val();
        var mobile = $('#mobile').val();
        var description = $('#description').val();
     
        var titlePattern = /^(?![\d\W\s]+$)[A-Za-z\d\s\W]{1,}$/;
        if (!titlePattern.test(name)) {
            $('#name-error').show();
            $('#name-error').text("Invalid Name");
            return false;
        } else {
            $('#name-error').hide();
        }

        var mobilePattern = /^[7-9]\d{9}$/;
        if (!mobilePattern.test(mobile)) {
            $('#mobile-error').show();
            $('#mobile-error').text("Invalid Mobile");
            return false;
        } else {
            $('#mobile-error').hide();
        }

        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(email)) {
            $('#email-error').show();
            $('#email-error').text("Invalid Email");
            return false;
        } else {
            $('#email-error').hide();
        }


        if (!titlePattern.test(description)) {
            $('#description-error').show();
            $('#description-error').text("Invalid Description");
            return false;
        } else {
            $('#description-error').hide();
        }


        $('.loader-wrapper').css('display', 'block');
        $.ajax({
            url: "<?= ABOUT_PATH ?>/contact",
            datatype: "json",
            type: 'POST',
            data: JSON.stringify({
                'name': name,
                'email': email,
                'description': description,
                'mobile': mobile
            }),
            success: function(data) {
                console.log(data);
                if (data == "success") {
                    $('.loader-wrapper').css('display', 'none');
                    Swal.fire({
                            icon: 'success',
                            title: 'Contact Us',
                            text: 'Your details have been submitted successfully!!!',
                        })
                        .then(function() {
                            window.location.reload();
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
        return false;
    }
</script>
<script>
    function servicesearch() {
        var input = document.getElementById('servicessearch').value.toLowerCase();
        var grids = document.querySelectorAll('.service-grids .grid');

        grids.forEach(function(grid) {
            var title = grid.querySelector('.ss').textContent.toLowerCase();
            var subtitle = grid.querySelector('.ss1').textContent.toLowerCase();
            
            if (title.includes(input) || subtitle.includes(input)) {
                grid.style.display = 'block'; // Show matching items
            } else {
                grid.style.display = 'none'; // Hide non-matching items
            }
        });
        var overlay = document.querySelector('.container-linear12');
        if (overlay) {
            overlay.style.height = '48%';
        }

    }
</script>


 <script>
  function searchFunction() {
    var input = document.getElementById('searchInput').value.toLowerCase();
    var titles = document.getElementsByClassName('base');

    for (var i = 0; i < titles.length; i++) {
        var title = titles[i].textContent.toLowerCase();
        var item = titles[i].closest('.grid');
        var subtitle = item.querySelector('.base + p').textContent.toLowerCase();
        
        // Combine the title and subtitle content
        var combinedContent = title + ' ' + subtitle;

        if (combinedContent.includes(input)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
            item.style.transition = 'none';
        }
    }
}

</script>

</body>

<!-- dustech/index-3.html  13 Nov 2019 12:55:21 GMT -->

</html>