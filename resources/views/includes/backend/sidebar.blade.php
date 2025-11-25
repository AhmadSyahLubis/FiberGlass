<div class="sidebar-wrapper h-100">
    <nav class="sidebar-main">
        <div id="sidebar-menu">
            <ul class="sidebar-links custom-scrollbar">
                <li class="back-btn">
                    <a href="#">
                        <img class="img-fluid" src="#" alt="">
                    </a>
                    <div class="mobile-back text-right">
                        <span>Back</span>
                        <i class="fa fa-angle-right pl-2" aria-hidden="true"></i>
                    </div>
                </li>

                <li class="sidebar-main-title pt-0">
                    <div>
                        <h6 style="color: #0D6DFA;">Halaman Utama</h6>
                        <p>Dashboard & Overview</p>
                    </div>
                </li>

                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title link-nav" href="{{ url('admin') }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-main-title">
                    <div>
                        <h6 style="color: #0D6DFA;">Kelola Kategori & Produk</h6>
                        <p>Data Kategori & Produk</p>
                    </div>
                </li>

                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#">
                        <i data-feather="grid"></i>
                        <span>Kategori</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li class="active">
                            <a href="{{ url('/admin/categories') }}">
                                Data Kategori 
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/admin/categories/create') }}">
                                Tambah Kategori 
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#">
                        <i data-feather="package"></i>
                        <span>Katalog Produk</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{ url('/admin/menus') }}">
                                Semua Daftar Produk
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/admin/menus/create') }}">
                                Tambah Produk Baru
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </nav>
</div>
