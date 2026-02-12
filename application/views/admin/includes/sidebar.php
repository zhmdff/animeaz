<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <img src="<?php print_r(base_url('uploads/admin_profile/'.$_SESSION['admin_data']['admin_img']))?>" alt="" style="height: 50px!important; width: 50px!important; border-radius: 50%; object-fit: cover">
                    <span style="font-size: 20px"><?php echo print_r($_SESSION['admin_data']['admin_username'], TRUE) ; ?></span>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>
                <li class="sidebar-item <?php if ($this->uri->segment(1) == 'admin_dashboard'){echo 'active';} ?>">
                    <a href="<?php echo base_url('admin_dashboard'); ?>" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Accaunt Settings</li>

                <li class="sidebar-item <?php if ($this->uri->segment(1) == 'admin_ads_add'){echo 'active';} ?>">
                    <a onclick="return confirm('Hesabınızdan çıxış olunacaq! Davam edilsin?')" href="<?php echo base_url('admin_log_out')?>" class='sidebar-link'>
                        <i style="font-size: 20px;position: relative; bottom: 2px" class="bi bi-box-arrow-right"></i>
                        <span>Sign Out</span>
                    </a>
                </li>
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>