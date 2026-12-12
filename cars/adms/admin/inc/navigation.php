<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
  <a href="<?php echo base_url ?>admin/" class="brand-link text-sm">
    <img src="<?php echo validate_image($_settings->info('logo')) ?>" alt="Store Logo" class="brand-image img-circle elevation-3" style="opacity: .9;width: 1.65rem;height: 1.65rem;max-height: unset">
    <span class="brand-text font-weight-bold"><?php echo $_settings->info('short_name') ?></span>
  </a>
  <div class="sidebar os-host os-theme-light os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-transition os-host-scrollbar-horizontal-hidden">
    <div class="os-resize-observer-host observed">
      <div class="os-resize-observer" style="left: 0px; right: auto;"></div>
    </div>
    <div class="os-size-auto-observer observed" style="height: calc(100% + 1px); float: left;">
      <div class="os-resize-observer"></div>
    </div>
    <div class="os-content-glue" style="margin: 0px -8px; width: 249px; height: 646px;"></div>
    <div class="os-padding">
      <div class="os-viewport os-viewport-native-scrollbars-invisible" style="overflow-y: scroll;">
        <div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
          <div class="clearfix"></div>
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item dropdown">
                <a href="./" class="nav-link nav-home">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="./?page=models" class="nav-link nav-models">
                  <i class="nav-icon fas fa-car"></i>
                  <p>Car Models</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-table"></i>
                  <p>Vehicles <i class="right fas fa-angle-left"></i></p>
                </a>
                <ul class="nav nav-treeview" style="display: none;">
                  <li class="nav-item">
                    <a href="./?page=vehicles" class="nav-link tree-item nav-vehicles">
                      <i class="fas fa-tags nav-icon"></i>
                      <p>Available Stock</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./?page=vehicles/transactions" class="nav-link tree-item nav-vehicles_transactions">
                      <i class="fa fa-file-invoice nav-icon"></i>
                      <p>Sales Transactions</p>
                    </a>
                  </li>
                </ul>
              </li>
              <?php if((int)$_settings->userdata('type') === 1): ?>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-th-list"></i>
                  <p>Master List <i class="right fas fa-angle-left"></i></p>
                </a>
                <ul class="nav nav-treeview" style="display: none;">
                  <li class="nav-item">
                    <a href="./?page=brands" class="nav-link tree-item nav-brands">
                      <i class="far fa-copyright nav-icon"></i>
                      <p>Brands</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./?page=car_types" class="nav-link tree-item nav-car_types">
                      <i class="fa fa-list nav-icon"></i>
                      <p>Car Types</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item dropdown">
                <a href="./?page=reports" class="nav-link nav-reports">
                  <i class="nav-icon fas fa-file-alt"></i>
                  <p>Monthly Sales Report</p>
                </a>
              </li>
              <li class="nav-header">Administration</li>
              <li class="nav-item dropdown">
                <a href="<?php echo base_url ?>admin/?page=user/list" class="nav-link nav-user_list">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>User List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?php echo base_url ?>admin/?page=system_info" class="nav-link nav-system_info">
                  <i class="nav-icon fas fa-tools"></i>
                  <p>System Information</p>
                </a>
              </li>
              <?php endif; ?>
              <li class="nav-header">Public Portals</li>
              <li class="nav-item">
                <a href="http://localhost/cars/index.php" class="nav-link">
                  <i class="nav-icon fas fa-store"></i>
                  <p>Showroom Storefront</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="http://localhost/cars/car_maintenance_portal.php" class="nav-link">
                  <i class="nav-icon fas fa-wrench"></i>
                  <p>Maintenance Portal</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</aside>
<script>
  $(document).ready(function(){
    var page = '<?php echo isset($_GET['page']) ? htmlspecialchars($_GET['page'], ENT_QUOTES, 'UTF-8') : 'home' ?>';
    page = page.replace(/\//g,'_');
    if($('.nav-link.nav-'+page).length > 0){
      $('.nav-link.nav-'+page).addClass('active');
      if($('.nav-link.nav-'+page).hasClass('tree-item')){
        $('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open');
      }
    }
  });
</script>
