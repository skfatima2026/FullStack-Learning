<?php include("public/include/header.php") ?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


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

        <!-- //[{"id":"20","name":"Sneha Yadav","category_id":"3","image":"1701837531761.jpeg","description":"qwert assdff qwert assdff qwert assdff qwert assdff qwert assdff ","status":"1","created":"2023-12-06","updated":"2023-12-06"}] -->

        <div class="container py-md-3">
            <div class="row">
                <div class="col-md-8 productdetailscard">
                    <h2 class="productname"><?= $gallery[0]['name'] ?></h2>
                    <div class="d-flex justify-content-center">
                    <div class="container container-lineardy"></div>

                        <img src="<?php echo FETCH_IMAGE; ?>gallary/<?= $gallery[0]['image'] ?>" class="img-responsive productimage">
                    </div>
                    <h6>
                        <ul class="product-ul">
                            <li>
                                <i class="fas fa-check"></i> <?= $gallery[0]['item1'] ?>
                                <p class="description" >
                                <?= $gallery[0]['subitem1'] ?>
                                </p>
                            </li>
                            <li>
                                <i class="fas fa-check"></i> <?= $gallery[0]['item2'] ?>
                                <p class="description">
                                <?= $gallery[0]['subitem2'] ?>
                                </p>
                            </li>
                            <li>
                                <i class="fas fa-check"></i> <?= $gallery[0]['item3'] ?>
                                <p class="description">
                                <?= $gallery[0]['subitem3'] ?>
                                </p>
                            </li>

                        </ul>
                    </h6>
                    <p class="description"><?= $gallery[0]['description'] ?></p>
                </div>

                <div class="col-md-4 sideproducts">
                    <h2>Related</h2>
                    <?php foreach ($productmore as $b) { ?>
                        <div class="sidebar">
                            <div class="">
                                <ul class="entry-meta col-12">
                                    <li><?= $b['name'] ?></li>
                                </ul>
                                <div class="col-12">
                                <div class="container container-lineardx"></div>
                                    <img src="<?php echo FETCH_IMAGE; ?>gallary/<?= $b['image'] ?>" class="pimg" alt="">
                                </div>
                                <div class="col-12">
                                    <h5><?= $b['subtitle'] ?></h5>
                                </div>
                            </div>
                            <a href="<?= PRODUCT_DETAILS ?>?id=<?= $b['id'] ?>" class="theme-btn" style="width:100%;text-align:center;">Read More</a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>







    </div>
    </a>
    </div>

    </div>
    </div>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
</body>

<!-- dustech/blog.html  13 Nov 2019 12:56:16 GMT -->

</html>