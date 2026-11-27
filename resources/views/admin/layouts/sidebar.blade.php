<!-- Main Sidebar Container -->

<aside class="main-sidebar sidebar-dark-primary elevation-4">

  <!-- Brand Logo -->

  <a href="/" class="brand-link">

    <!--<img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">-->

    <span class="brand-text font-weight-light">KasirKu <small style="opacity:0.8">AdminLTE</small></span>

  </a>

  <!-- Sidebar -->

  <div class="sidebar">

    <!-- Sidebar Menu -->

    <nav class="mt-2">

      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">

          <a href="/" class="nav-link {{ Request::is('/') || Request::is('admin/dashboard') || Request::is('user/dashboard') ? 'active' : '' }}">

            <i class="nav-icon fas fa-th"></i>

            <p>Dashboard</p>

          </a>

        </li>

          @auth
            @if(auth()->user()->email === 'admin@gmail.com')
              <li class="nav-item">

                <a href="/admin/user" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}">

                  <i class="nav-icon fas fa-users"></i>

                  <p>User</p>

                </a>

              </li>
              <li class="nav-item">

                <a href="/admin/kategori" class="nav-link {{ Request::is('admin/kategori*') ? 'active' : '' }}">

                  <i class="nav-icon fas fa-list"></i>

                  <p>Kategori</p>

                </a>

              </li>
              <li class="nav-item">

                <a href="/admin/produk" class="nav-link {{ Request::is('admin/produk*') ? 'active' : '' }}">

                  <i class="nav-icon fas fa-box"></i>

                  <p>Produk</p>

                </a>

              </li>
              <li class="nav-item">

                <a href="/admin/transaksi" class="nav-link {{ Request::is('admin/transaksi*') ? 'active' : '' }}">

                  <i class="nav-icon fas fa-exchange-alt"></i>

                  <p>Transaksi</p>

                </a>

              </li>
            @else
              <li class="nav-item">

                <a href="/admin/transaksi" class="nav-link {{ Request::is('admin/transaksi*') ? 'active' : '' }}">

                  <i class="nav-icon fas fa-exchange-alt"></i>

                  <p>Transaksi</p>

                </a>

              </li>
            @endif
          @endauth

      </ul>

    </nav>

    <!-- /.sidebar-menu -->

  </div>

  <!-- /.sidebar -->

</aside>

<div class="content-wrapper">

