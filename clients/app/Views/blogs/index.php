    <?php include("public/include/header.php") ?>
<style>
    .searchbody {
	border: 0;
	box-sizing: border-box;
	margin: 0;
	padding: 0;
}

.searchbody, button, input {
	font: 1em Hind, sans-serif;
	line-height: 1.5em;
}
.searchbody, input {
	color: #171717;
}
.searchbody, .search-bar {
	display: flex;
}
.searchbody {
	background: #f1f1f1;
	height: 15%;
    margin-top: 1%;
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
.search-bar input:valid  {
	width: 100%;
}
.search-bar input:focus,
.search-bar input:not(:focus) + .search-btn:focus {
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
	transform: translate(0.5em,0.5em) scale(0.5);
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
	transform: translate(0.25em,0.25em) rotate(45deg) scale(0.25,0.125);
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
	transform: translate(0.2em,0) rotate(45deg);
	transform-origin: 0 50%;
}
.search-btn span {
	display: inline-block;
	overflow: hidden;
	width: 1px;
	height: 1px;
}

/* Active state */
.search-bar input:focus + .search-btn,
.search-bar input:valid + .search-btn {
	background: #fd5f17;
	border-radius: 0 0.375em 0.375em 0;
	transform: scale(1);
}
.search-bar input:focus + .search-btn:before, 
.search-bar input:focus + .search-btn:after,
.search-bar input:valid + .search-btn:before, 
.search-bar input:valid + .search-btn:after {
	opacity: 1;
}
.search-bar input:focus + .search-btn:hover,
.search-bar input:valid + .search-btn:hover,
.search-bar input:valid:not(:focus) + .search-btn:focus {
	background: #0c48db;
}
.search-bar input:focus + .search-btn:active,
.search-bar input:valid + .search-btn:active {
	transform: translateY(1px);
}

@media screen and (prefers-color-scheme: dark) {
	.searchbody, input {
		color: var(--dark);
	}
	.searchbody {
		background:var(--dark);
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
</style>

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


            <!-- start page-title -->
            <section class="page-title">
                <div class="container">
                    <div class="row">
                        <div class="col col-xs-12">
                            <!-- <h2>Blogs</h2> -->
                        </div>
                    </div> <!-- end row -->
                </div> <!-- end container -->
            </section>
            <!-- end page-title -->

<section class="searchbody" id="search_section">
<div class="search-bar">
	<input type="search" name="search" id="searchInput" pattern=".*\S.*" required>
    <button class="search-btn" type="button" onclick="searchFunction()" >
		<span>Search</span>
	</button>
</div>
</section>
            <!-- start blog-pg-section -->
            <section class="blog-pg-section section-padding">
                <div class="container blogcontainer" >
                    <div class="row">
                        <div class="col col-md-7">
                            <div class="blog-content">
                                <?php foreach ($blog as $bl) { ?>
                                    <div class="post format-standard-image item" style="background-color:#f5f9fd; padding:6%;">
                                        <div class="entry-media row justify-content-center">
                                        <div class="container container-lineardg"></div>
                                            <img class="img-fluid"  src="<?php echo FETCH_IMAGE; ?>blog/<?= $bl['image'] ?>" alt style="width: 101%;">
                                        </div>
                                        <div class="rowdata">
                                        <ul class="entry-meta">
                                            <li><a ><i class="ti-time"></i> <?= $bl['date'] ?></a></li>
                                            <li><a href="#"> <span><i class="ti-book"></i> <?= $bl['category_name'] ?></a></li>
                                        </ul>
                                        <h3 ><a class="ff" ><?= $bl['title'] ?></a></h3>
                                        <?php
                                        $description = $bl['description'];
                                        $desiredLength = strlen($description) / 4;
 
                                        $parts = [];
                                        $currentPart = '';

                                        $words = str_word_count($description, 1); // Get an array of words

                                        foreach ($words as $word) {
                                            $currentPart .= $word . ' ';

                                            if (strlen($currentPart) >= $desiredLength - 50 && strlen($currentPart) <= $desiredLength + 50) {
                                                $parts[] = trim($currentPart);
                                                $currentPart = '';
                                            }
                                        }

                                        if (!empty($currentPart)) {
                                            $parts[] = trim($currentPart);
                                        }

                                        $counter = 0;

                                        foreach ($parts as $index => $part) {
                                            if ($counter == 2) {
                                                echo '<div class="row" style="border-left: 2px var(--primary) solid; padding-left: 15%; padding-right:10%;">
                                                            <p  style="color:var(--primary); padding-top: 15px; text-align: justify;">' . $bl['tagline'] . '</p>
                                                        </div>';
                                            }

                                            echo "<p class='ff'>$part</p>";
                                            $counter++;

                                        }
                                        ?>

                                        <div class="row" style="background-color:var(--dark); ">
                                        <div class="grow">
                                            <div class="col-md-2">
                                            <div class="container container-lineardd"></div>
                                                <img class="img-fluid" src="<?php echo FETCH_IMAGE; ?>blog/<?= $bl['empimage'] ?>" style="border-radius:50%;width:80px;height:80px;margin-top:3%;margin-bottom:3%;" alt>
                                            </div>
                                            <div class="col-md-7 mt-2">
                                                <h4 style="padding-top:10px;color:var(--primary);"><?= $bl['empname'] ?></h4>
                                                <h5 style="color:#fff;text-align:left;"><?= $bl['empposition'] ?></h5>
                                            </div>
                                    </div>
                                        </div>

                                    <?php } ?>
                                    </div>
                                    
                                    </div>
                            </div>
                        </div>
                        <div class="col col-md-5">
                            <div class="blog-sidebar">
                               
                                <!-- <div class="widget search-widget">
                                    <h3>Search</h3>
                                    <form>
                                        <div>
                                            <input type="text" class="form-control" placeholder="Search Post..">
                                            <button type="submit"><i class="ti-search"></i></button>
                                        </div>
                                    </form>
                                </div> -->
                                <div class="widget category-widget">
                                <h2>Our Related Blogs</h2>
                                <?php foreach($realted_blog as $b ) { ?>
                                    
                                    <div class="post format-standard item" style="margin-top:10px;">
                                        <ul class="entry-meta">
                                            <li><i class="ti-time"></i><?= $b['date'] ?>
                                            <i class="ti-book"></i><?= $b['category_name'] ?></li>
                                        </ul>
                                        <div class="row">
                                            <div class="col-md-3">
                                            <div class="container container-lineardd"></div>

                                                <img  class="img-fluid" src="<?php echo FETCH_IMAGE; ?>blog/<?= $b['image'] ?>"  style="width:130px;height:100px;" alt>
                                            </div>
                                            <div class="col-mg-9 sideblogrow">
                                                <h3><a style="font-size:15px;"><p class="ff" style="color:#131e4a;" ><?= $b['title'] ?></p></a></h3>

                                            </div>

                                        </div>
                                        <p class="ff" ><?= $b['subtitle'] ?></p>

                                        <a  href="<?= BLOGS_PATH ?>?id=<?= $b['id'] ?>" class="theme-btn">Read More</a>

                                        </div>
                                        <?php } ?>

                                    </div>

                                    <div class="widget category-widget">
                                <h2>Our Latest Blogs</h2>
                                <?php foreach($blogs as $b ) { ?>
                                    
                                    <div class="post format-standard item" style="margin-top:10px;">
                                        <ul class="entry-meta">
                                            <li><i class="ti-time"></i><?= $b['date'] ?>
                                            <i class="ti-book"></i><?= $b['category_name'] ?></li>
                                        </ul>
                                        <div class="row">
                                            <div class="col-md-3">
                                            <div class="container container-lineardd"></div>

                                                <img class="img-fluid"  src="<?php echo FETCH_IMAGE; ?>blog/<?= $b['image'] ?>"  style="width:130px;height:100px;" alt>
                                            </div>
                                            <div class="col-mg-9 sideblogrow">
                                                <h3 class="ff" ><a class="ff" style="font-size:15px;"><?= $b['title'] ?></a></h3>

                                            </div>

                                        </div>
                                        <p class="ff" ><?= $b['subtitle'] ?></p>

                                        <a href="<?= BLOGS_PATH ?>?id=<?= $b['id'] ?>" class="theme-btn">Read More</a>

                                        </div>
                                        <?php } ?>

                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                        </div>
                    </div>
                </div> <!-- end container -->
            </section>
            <!-- end blog-pg-section -->



            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"  crossorigin="anonymous">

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
document.getElementById('searchInput').addEventListener('keyup', searchFunction);

function searchFunction() {
    var input = this.value.trim().toLowerCase();
    var posts = document.querySelectorAll('.post'); // Select all elements with class "post"
    posts.forEach(function(post) {
        var postText = '';

        var elementsToSearch = post.querySelectorAll('p, h3, h4, a');

        elementsToSearch.forEach(function(element) {
            postText += element.textContent.toLowerCase() + ' '; // Collect text content of elements
        });

        if (postText.includes(input)) {
            post.style.display = 'block';
        } else {
            post.style.display = 'none'; 
        }
    });
}


</script>

    </body>

    <!-- dustech/blog.html  13 Nov 2019 12:56:16 GMT -->

    </html>