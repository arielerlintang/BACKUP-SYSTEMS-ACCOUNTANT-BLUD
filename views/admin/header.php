<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Administrator Kasbima</title>
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Kasbima" />
    <meta name="author" content="Arif Nur Rohman, M. Kom dan Rizqa Luviana Musyarofah, M.Kom" />
    <meta
      name="description"
      content="Kasbima adalah aplikasi akuntansi untuk pengelolaan akuntasi pemerintah daerah lampung."
    />
    <meta
      name="keywords"
      content="kasbima, aplikasi, akuntansi"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="<?php echo base_url("dist/css/adminlte.css") ?>" as="style" />
    <!--end::Accessibility Features-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="<?php echo base_url("dist/css/adminlte.css") ?>" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />

    <style>
      table.dataTable { font-size: 12px; }
      table.dataTable th,table.dataTable td { padding: 4px 6px; }
    </style>

  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="<?php echo base_url("dist/assets/img/user2-160x160.jpg") ?>"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline"><?php echo $this->session->userdata("nama") ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="<?php echo base_url("dist/assets/img/user2-160x160.jpg") ?>"
                    class="rounded-circle shadow"
                    alt="<?php echo $this->session->userdata("nama") ?>"
                  />
                  <p><?php echo $this->session->userdata("nama") ?></p>
                </li>
    
                <li class="user-footer">
                  <a href="<?php echo base_url("admin/akun") ?>" class="btn btn-default btn-flat">Akun</a>
                  <a href="<?php echo base_url("welcome/logout") ?>" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="<?php echo base_url("admin/dashboard") ?>" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="<?php echo base_url("dist/assets/img/AdminLTELogo.png") ?>"
              alt="Kasbima Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Kasbima</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              
              <?php $act = $this->uri->segment(2)=="dashboard" ? "active bg-primary":"" ?>
              <li class="nav-item">
                <a href="<?php echo base_url("admin/dashboard") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <?php $act = $this->uri->segment(2)=="rekening" ? "active bg-primary":"" ?>
              <li class="nav-item">
                <a href="<?php echo base_url("admin/rekening") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-bookmark-dash-fill"></i>
                  <p>Rekening</p>
                </a>
              </li>
              <?php $act = $this->uri->segment(2)=="transaksi" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/transaksi") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>Transaksi</p>
                </a>
              </li>
              <?php $act = $this->uri->segment(2)=="ws_rinci" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/ws_rinci") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>WS Rinci</p>
                </a>
              </li>
              <?php $act = $this->uri->segment(2)=="ws_lra" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/ws_lra") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>WS LRA</p>
                </a>
              </li>

              <?php $act = $this->uri->segment(2)=="lra" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/lra") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>LRA</p>
                </a>
              </li>

              <?php $act = $this->uri->segment(2)=="ws_lak" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/ws_lak") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>5 WS LAK</p>
                </a>
              </li>

              <?php $act = $this->uri->segment(2)=="lak" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/lak") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>5 LAK</p>
                </a>
              </li>

              <?php $act = $this->uri->segment(2)=="lap_sal" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/lap_sal") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>5 LAP SAL</p>
                </a>
              </li>

               <?php $act = $this->uri->segment(2)=="bb_belanja" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/bb_belanja") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>4 BB BELANJA</p>
                </a>
              </li>

               <?php $act = $this->uri->segment(2)=="bb_pendapatan" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/bb_pendapatan") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>4 BB PENDAPATAN</p>
                </a>
              </li>

               <?php $act = $this->uri->segment(2)=="bb_sal" ? "active bg-primary":"" ?>
              <li class="nav-item active">
                <a href="<?php echo base_url("admin/bb_sal") ?>" class="nav-link <?php echo $act ?>">
                  <i class="nav-icon bi bi-calculator-fill"></i>
                  <p>4 BB SAL</p>
                </a>
              </li>
              <!-- <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    Widgets
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./widgets/small-box.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Small Box</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./widgets/info-box.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>info Box</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./widgets/cards.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Cards</p>
                    </a>
                  </li>
                </ul>
              </li> -->
              <li class="nav-item">
                <a href="<?php echo base_url("welcome/logout") ?>" class="nav-link">
                  <i class="nav-icon bi bi-power"></i>
                  <p>Logout</p>
                </a>
              </li>
              
              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        