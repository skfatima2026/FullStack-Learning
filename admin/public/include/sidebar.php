<div class="sidebar sidebar-hide-to-small sidebar-shrink sidebar-gestures">
    <div class="nano">
        <div class="nano-content">
            <ul>
                <li class="active"><a href="<?= DASHBOARD_PATH ?>"><i class="ti-home"></i> Dashboard </a></li>
                <li class="inactive"><a href="<?= ADMIN_PATH ?>"><i class="fa fa-user-circle"></i> Admin </a></li>


                <!-- <li><a class="sidebar-sub-toggle"><i class="fa fa-check"></i> Module 1 <span class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="#"><i class="fa fa-user"></i>Feature 1</a></li>
                        <li><a href="#/add"><i class="fa fa-plus"></i>Feature 2</a></li>
                    </ul>
                </li> -->

                <!-- <li><a class="sidebar-sub-toggle"><i class="fa fa-check"></i> Site Setting <span class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="<?= COMMON_DESIGN_PATH ?>"><i class="fa fa-check"></i>Carousel Setting Section</a></li>

                    </ul>
                </li> -->
                <li><a href="<?= COMMON_DESIGN_PATH ?>"><i class="fa fa-check"></i>Carousel Setting Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/companydetails"><i class="fa fa-check"></i>Company Details Section</a></li> 
                <li><a href="<?= COMMON_DESIGN_PATH ?>/achievement"><i class="fa fa-check"></i>Achievement Section</a></li> 
                <li><a href="<?= COMMON_DESIGN_PATH ?>/featuressetting"><i class="fa fa-check"></i>Industry Services Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/whychooseus"><i class="fa fa-check"></i>Why Choose Us Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/aboutus"><i class="fa fa-check"></i>About us Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/testimonials"><i class="fa fa-check"></i>Testimonials Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/frequentlyaskedquestion"><i class="fa fa-check"></i> Project Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/viewbrand"><i class="fa fa-check"></i>Clients Slider Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/viewbrandassociation"><i class="fa fa-check"></i>Brand Association Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/fact"><i class="fa fa-check"></i>Facts Section</a></li> 
                <li><a href="<?= COMMON_DESIGN_PATH ?>/team"><i class="fa fa-check"></i>Team Section</a></li> 
                <li><a href="<?= COMMON_DESIGN_PATH ?>/pretemplate"><i class="fa fa-check"></i>Contact Us Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/policy"><i class="fa fa-check"></i>Terms and Policy Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/user"><i class="fa fa-check"></i>User Section </a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/insightandtrends"><i class="fa fa-check"></i>Infrastructure Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/category"><i class="fa fa-check"></i>Product Category Section </a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/gallary"><i class="fa fa-check"></i>Products Section </a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/blogcategory"><i class="fa fa-check"></i>Blog Category Section</a></li>
                <li><a href="<?= COMMON_DESIGN_PATH ?>/blogs"><i class="fa fa-check"></i>Blogs Section</a></li>

            </ul>
        </div>
    </div>
</div><!-- /# sidebar -->
<div class="header">
    <div class="pull-left">
        <?php /* <div class="logo"><span><?= strtoupper($this->settings->project_name) ?></span></a></div>*/ ?>
        <div class="hamburger sidebar-toggle">
            <span class="line"></span>
            <span class="line"></span>
            <span class="line"></span>
        </div>
    </div>

    <div class="pull-right p-r-15">
        <ul>
            <li class="header-icon dib">

                <span class="user-avatar"><?php echo $controller->checkLogin()?>
                    <i class="ti-angle-down f-s-10"></i>
                </span>
                <div class="drop-down dropdown-profile">
                    <div class="dropdown-content-body">
                        <ul>

                            <li><a href="<?= ADMIN_PATH . "/profile" ?>"><i class="ti-user"></i>
                                    <span>Profile</span></a>
                            </li>
                            <li><a href="<?= ADMIN_PATH . "/change_password" ?>"></i> <span>Change
                                        Password</span></a></li>
                            <li>
                                <a href="<?= LOGOUT_PATH; ?>">
                                    <i class="ti-power-off"></i> <span>Logout</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>