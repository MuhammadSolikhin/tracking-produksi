<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link">
    <img src="<?= base_url('config/assets/') ?>dist/img/AdminLTELogo.png" alt="AdminLTE Logo"
      class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">Tracking Produksi</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?= base_url('config/assets/') ?>dist/img/user2-160x160.jpg" class="img-circle elevation-2"
          alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= $_SESSION['user']['name'] ?></a>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <?php
    $current_path = $_SERVER['REQUEST_URI'];
    ?>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="<?= base_url('dashboard/' . $_SESSION['user']['role'] . '/') ?>"
            class="nav-link <?= strpos($current_path, '/dashboard/' . $_SESSION['user']['role'] . '/') !== false && substr_count($current_path, '/') <= 3 ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
          <!-- Manajemen Pengguna -->
          <li
            class="nav-item has-treeview <?= strpos($current_path, '/dashboard/admin/user/') !== false ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-users-cog"></i>
              <p>
                Pengguna
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('dashboard/admin/user/index.php') ?>"
                  class="nav-link <?= strpos($current_path, '/dashboard/admin/user/') !== false ? 'active' : '' ?>">
                  <i class="fas fa-user nav-icon"></i>
                  <p>Kelola User</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Manajemen Order -->
          <li
            class="nav-item has-treeview <?= strpos($current_path, '/dashboard/admin/order/') !== false ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-box"></i>
              <p>
                Order
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('dashboard/admin/order/index.php') ?>"
                  class="nav-link <?= strpos($current_path, '/dashboard/admin/order/index.php') !== false ? 'active' : '' ?>">
                  <i class="fas fa-list nav-icon"></i>
                  <p>Daftar Order</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <?php if ($_SESSION['user']['role'] === 'user'): ?>
          <!-- Order Saya -->
          <li
            class="nav-item has-treeview <?= strpos($current_path, '/dashboard/user/order/') !== false ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-box-open"></i>
              <p>
                Order Saya
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('dashboard/user/order/index.php') ?>"
                  class="nav-link <?= strpos($current_path, '/dashboard/user/order/index.php') !== false ? 'active' : '' ?>">
                  <i class="fas fa-list nav-icon"></i>
                  <p>Riwayat Order</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('dashboard/user/order/create.php') ?>"
                  class="nav-link <?= strpos($current_path, '/dashboard/user/order/create.php') !== false ? 'active' : '' ?>">
                  <i class="fas fa-plus nav-icon"></i>
                  <p>Order Baru</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item">
          <a href="<?= base_url('login/logout.php') ?>" class="nav-link" id="logoutButton">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>


    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>