<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>UD Generasi Fiberglass – Tahan Lama, Terpercaya, Berkualitas!</title>

    <meta name="title" content="Restawrant — Harga Kaki Lima Rasa Kaki Lima!">
    <meta name="description" content="  Restawrant adalah restoran yang menyediakan berbagai macam kategori makanan mulai dari minuman,
                        dessert dan lain lain dengan harga kaki lima namun rasanya bintang lima. Outlet kita selalu
                        rame, jadi jangan lupa reservasi ya!">
    <link rel="icon" href="{{ url('cuba/assets/images/icon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('cuba/assets/images/icon.png') }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@xz/fonts@1/serve/plus-jakarta-display.min.css" />

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Scripts -->
    <script src="https://kit.fontawesome.com/4d516d4246.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.0.2/dist/css/splide.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.0.2/dist/css/splide.min.css">
    
    <!-- Custom CSS for hover effects -->
    <style>
        /* Hover lift effect for cards */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
        }
        
        /* Slide Content Styles */
        .splide__slide {
            position: relative;
            overflow: hidden;
        }
        
        .slide-content {
            position: relative;
            z-index: 2;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 1rem;
            max-width: 500px;
        }
        
        .slide-content h1 {
            color: #0C6AF3;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .slide-content p {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
        
        .slide-content .btn {
            background-color: #0C6AF3;
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .slide-content .btn:hover {
            background-color: #0a56c7;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
    </style>

</head>

<body>

    <!-- ------------------------ Mobile Header Section ------------------------ -->
    <nav class="navbar navbar-light bg-white d-block d-sm-block d-md-block d-lg-none py-3 border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">UD Generasi Fiber Glass</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel">
                        UD Generasi FiberGlass
                    </h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body" style="margin-top: -24px">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <hr />
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('menus.index') }}">Produk</a>
                        </li>
                    </ul>
                    <hr />
                </div>
            </div>
        </div>
    </nav>

    <!-- ------------------------ Double Header Section ------------------------ -->
    <nav class="py-1 bg-white border-bottom d-none d-sm-none d-md-none d-lg-block text-grey">
        <div class="container d-flex flex-wrap fs-15">
            <ul class="nav me-auto">
                <li class="nav-item me-2">
                    <a href="/" class="nav-link link-dark text-grey px-2 active" aria-current="page">Beranda</a>
                </li>
                <li class="nav-item me-2">
                    <a href="{{ route('about') }}" class="nav-link link-dark text-grey px-2">Tentang Kami</a>
                </li>
                <li class="nav-item me-2">
                    <a href="{{ route('categories.index') }}" class="nav-link link-dark text-grey px-2">Kategori</a>
                </li>
                <li class="nav-item me-2">
                    <a href="{{ route('menus.index') }}" class="nav-link link-dark text-grey px-2">Produk</a>
                </li>
            </ul>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link link-dark text-grey px-2 no-effect-hover">Nomor Telepon</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link link-dark text-grey px-2 no-effect-hover">|</a>
                </li>
                <li class="nav-item">
                    <a href="https://wa.me/6281370217347" class="nav-link link-dark text-grey px-2" target="_blank">
                        +6281370217347</a>
                </li>
        </div>
    </nav>

    <header class="py-3 mb-4 border-bottom d-none d-sm-none d-md-none d-lg-block bg-white sticky-top">
        <div class="container d-flex flex-wrap justify-content-center">
            <a href="/" class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto text-dark text-decoration-none">
                <span class="fs-3 fw-bold">UD Generasi Fiber Glass</span>
            </a>
            <form action="{{ route('menus.index') }}" method="GET" class="d-flex" style="min-width: 300px;" id="searchForm">
                <div class="input-group">
                    <input type="text" name="q" id="searchInput" class="form-control" placeholder="Cari produk..." value="{{ request('q') }}" aria-label="Cari produk" aria-describedby="button-search">
                    <button class="btn text-white" type="submit" id="button-search" style="background-color: #0C6AF3; border-color: #0C6AF3;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const searchForm = document.getElementById('searchForm');
                    const searchInput = document.getElementById('searchInput');
                    
                    searchForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const searchTerm = searchInput.value.trim();
                        const url = new URL(window.location.href);
                        
                        // Update or remove search parameter
                        if (searchTerm) {
                            url.searchParams.set('q', searchTerm);
                        } else {
                            url.searchParams.delete('q');
                        }
                        
                        // Remove page parameter when searching
                        url.searchParams.delete('page');
                        
                        // Redirect to new URL
                        window.location.href = url.toString();
                    });
                });
            </script>
        </div>
    </header>

    <!-- ------------------------ Main Content Section ------------------------ -->
    <main>
        {{ $slot }}
    </main>

    <!-- --------------------------- Footer Section ---------------------------- -->
    <footer class="bg-dark text-white py-5 border-top border-primary border-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="pe-lg-4">
                        <h4 class="fw-bold text-primary mb-3">UD Generasi Fiber Glass</h4>
                        <p class="text-light opacity-75 mb-4">
                            Spesialis pembuatan produk fiberglass berkualitas tinggi dengan pengalaman bertahun-tahun. 
                            Kami menyediakan berbagai macam produk fiberglass untuk kebutuhan rumah, kantor, dan komersial 
                            dengan kualitas terbaik dan harga kompetitif.
                        </p>
                        <div class="d-flex gap-3 mb-4">
                            <a href="https://www.tiktok.com/@adifiber?_t=ZS-8yg9oof6ro2&_r=1" class="text-white opacity-75 hover-primary">
                                <i class="fab fa-tiktok"></i>
                            </a>
                            <a href="https://wa.me/6281370217347" class="text-white opacity-75 hover-primary">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h5 class="fw-bold mb-3 text-uppercase small">Navigasi</h5>
                    <ul class="nav flex-column">
                        <li class="mb-2">
                            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none hover-primary">
                                Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/tentang-kami') }}" class="text-white-50 text-decoration-none hover-primary">
                                Tentang Kami
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/categories') }}" class="text-white-50 text-decoration-none hover-primary">
                                Kategori
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ url('/menus') }}" class="text-white-50 text-decoration-none hover-primary">
                                Produk
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <h5 class="fw-bold mb-3 text-uppercase small">Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex">
                            <i class="fas fa-map-marker-alt text-primary mt-1 me-2"></i>
                            <span class="text-white-50">Jalan Kebanggaan, bandar khalipah, Kec. Percut Sei Tuan, Kabupaten Deli Serdang, Sumatera Utara 20371</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-phone-alt text-primary mt-1 me-2"></i>
                            <a href="tel:+6281234567890" class="text-white-50 text-decoration-none hover-primary">+62 813-7021-7347</a>
                        </li>
                        <li class="d-flex">
                            <i class="fas fa-clock text-primary mt-1 me-2"></i>
                            <span class="text-white-50">Operasional: 07.00 - 17.00 WIB</span>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <h5 class="fw-bold mb-3 text-uppercase small">Kategori</h5>
                    <ul class="nav flex-column">
                         @php
                            $categories = \App\Models\Category::take(3)->get();
                        @endphp

                        @forelse($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('categories.show', $category->id) }}" class="text-white-50 text-decoration-none hover-primary">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @empty
                            <li class="mb-2">
                                <span class="text-white-50">Belum ada kategori</span>
                            </li>
                        @endforelse
                        <li>
                            <a href="{{ url('/categories') }}" class="text-white-50 text-decoration-none hover-primary">
                                Lainnya
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 border-secondary">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-white-50 small">
                        &copy; {{ date('Y') }} UD Generasi Fiber Glass. All Rights Reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .hover-primary {
            transition: all 0.3s ease;
        }
        .hover-primary:hover {
            color: var(--bs-primary) !important;
            transform: translateX(3px);
        }
    </style>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous">
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1000,
                once: true
            });
        });
    </script>

    <!-- Splide JS -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.0.2/dist/js/splide.min.js"></script>

    <!-- Initializing Hero Section Splide JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var splide = new Splide('.splide', {
                type: 'loop',
                padding: '80px',
                gap: '24px',
                autoplay: true,
                arrows: false,
                breakpoints: {
                    576: {
                        type: 'loop',
                        perPage: 1,
                        gap: '8px',
                        padding: '8px',
                    },
                }
            });
            splide.mount();
        });
    </script>

    <!-- Initializing Feature Section Splide JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var splide = new Splide('.splide2', {
                type: 'fade',
                rewind: true,
                autoplay: true,
                arrows: false,
            });
            splide.mount();
        });
    </script>

    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Initialize Testimonial Swiper -->
    <script>
        var swiper = new Swiper(".testimonial-swiper", {
            slidesPerView: 1,
            spaceBetween: 12,
            pagination: {
                el: ".swiper-pagination",
            },
            breakpoints: {
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 12,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 12,
                },
            },
        });
    </script>

    <!-- Initialize Menu Swiper -->
    <script>
        var swiper = new Swiper(".menu-swiper", {
            slidesPerView: 1,
            spaceBetween: 12,
            pagination: {
                el: ".swiper-pagination",
            },
            breakpoints: {
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 12,
                },
                1024: {
                    slidesPerView: 4.3,
                    spaceBetween: 12,
                },
            },
        });

        // Live Search Functionality
        $(document).ready(function() {
            let searchTimeout;
            
            $('input[name="search"]').on('input', function() {
                clearTimeout(searchTimeout);
                const searchTerm = $(this).val().trim();
                
                if (searchTerm.length === 0) {
                    window.location.href = '{{ route("menus.index") }}';
                    return;
                }
                
                searchTimeout = setTimeout(function() {
                    window.location.href = '{{ route("menus.index") }}?search=' + encodeURIComponent(searchTerm);
                }, 500); // 500ms delay before search
            });
            
            // Submit form on search button click
            $('form[action="{{ route("menus.index") }}"]').on('submit', function(e) {
                e.preventDefault();
                const searchTerm = $('input[name="search"]').val().trim();
                window.location.href = '{{ route("menus.index") }}?search=' + encodeURIComponent(searchTerm);
            });
        });
    </script>
</body>

</html>
