<div class="sidebar sidebar-hide-to-small sidebar-shrink sidebar-gestures">
    <div class="nano">
        <div class="nano-content">
            <ul>
                <li class="active"><a href="<?= DASHBOARD_PATH ?>"><i class="ti-home"></i> Dashboard </a></li>
                <li class="inactive"><a href="<?=ADMIN_PATH ?>"><i class="fa fa-user-circle"></i> Admin </a></li>
                <li><a class="sidebar-sub-toggle"><i class="fa fa-bell"></i> Push Notifications <span
                            class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="<?= PUSH_NOTIFICATIONS_PATH ?>/add"><i class="fa fa-info-circle"></i>Add Push
                                Notification</a></li>
                        <li><a href="<?= PUSH_NOTIFICATIONS_PATH ?>"><i class="fa fa-id-card"></i>View Push
                                Notifications</a></li>
                    </ul>
                </li>
                <li><a class="sidebar-sub-toggle"><i class="fa fa-check"></i> Module 1 <span
                            class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="#"><i class="fa fa-user"></i>Feature 1</a></li>
                        <li><a href="#/add"><i class="fa fa-plus"></i>Feature 2</a></li>
                    </ul>
                </li>

                <li><a class="sidebar-sub-toggle"><i class="fa fa-check"></i> Site Setting <span
                            class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="<?= FEATURES_PATH ?>"><i class="fa fa-check"></i>Features</a></li>
                        <li><a href="<?= BANNER_PATH ?>"><i class="fa fa-check"></i> Banner</a></li>
                    </ul>
                </li>

                <li><a class="sidebar-sub-toggle"><i class="fa fa-check"></i> Finix Coin Setting <span
                            class="sidebar-collapse-icon ti-angle-down"></span></a>
                    <ul>
                        <li><a href="<?=FINIX_COIN_SETTINGS_PATH ?>"><i class="fa fa-check"></i>Coin Setting</a></li>
                        <li><a href="<?= TRANSACTION_SLAB_SETTINGS_PATH ?>"><i class="fa fa-check"></i>Transaction Slab Setting</a></li>
                    </ul>
                </li>
                
                <li><a href="<?= SUPPORT_PATH ?>"><i class="fa fa-check"></i>Customer Enquiry</a></li>
      
                <li><a href="<?= USERS_PATH ?>"><i class="fa fa-users"></i>All Users Details</a></li>
                <li><a href="<?= ADVERTISEMENT_PATH ?>"><i class="fa fa-check"></i> Advertisement</a></li>
                <li><a href="<?= LOCATION_PATH ?>"><i class="fa fa-check"></i>Location</a></li>
              
               
                <li><a href="<?= PAYOUT_REQUEST_PATH ?>"><i class="fa fa-check"></i> Payout Request</a></li>
                <li><a href="<?= SETTINGS_PATH ?>"><i class="fa fa-cog "></i>Master Settings</a></li>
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

            <span class="user-avatar"><?php echo $controller->checkLogin()  ?>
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