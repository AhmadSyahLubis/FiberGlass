<x-guest-layout>

    <!-- ------------------------ Splide Hero Section ------------------------ -->
    <section class="splide my-4" aria-label="Splide Basic HTML Example">
        <div class="splide__track">
            <ul class="splide__list">
                <li class="splide__slide position-relative">
                    <img src="{{ url('images/splide/landing-page/hero-slide-1.png') }}" class="d-block w-100" style="border-radius:8px; height: 500px; object-fit: cover;" alt="UD Generasi Fiber Glass">
                    <div class="container position-absolute top-0 start-0 h-100 d-flex align-items-center">
                        <div class="text-white ms-5" style="max-width: 600px;">
                            <h1 class="display-4 fw-bold mb-3">Mewujudkan Inovasi Lewat Kekuatan Fiberglass</h1>
                            <p class="lead mb-4"><span class="fw-bold">UD Generasi Fiber Glass</span> hadir dengan solusi fiberglass terbaik — dari pembuatan hingga pemasangan, semua dikerjakan dengan kualitas unggulan dan kepercayaan pelanggan.</p>
                            <a href="{{ url('/tentang-kami') }}" class="btn btn-primary btn-lg px-4">Tentang Kami</a>
                        </div>
                    </div>
                </li>
                <li class="splide__slide position-relative">
                    <img src="{{ url('images/splide/landing-page/hero-slide-2.png') }}" class="d-block w-100" style="border-radius:8px; height: 500px; object-fit: cover;" alt="Produk Fiberglass">
                    <div class="container position-absolute top-0 start-0 h-100 d-flex align-items-center">
                        <div class="text-white ms-5" style="max-width: 600px;">
                            <h1 class="display-4 fw-bold mb-3">Kualitas yang Menguatkan Setiap Struktur</h1>
                            <p class="lead mb-4">UD Generasi Fiber Glass menghadirkan produk berkualitas tinggi untuk ketahanan jangka panjang.</p>
                        </div>
                    </div>
                </li>

                <li class="splide__slide position-relative">
                    <img src="{{ url('images/splide/landing-page/hero-slide-6.png') }}" class="d-block w-100" style="border-radius:8px; height: 500px; object-fit: cover;" alt="Custom Fiberglass">
                    <div class="container position-absolute top-0 start-0 h-100 d-flex align-items-center">
                        <div class="text-white ms-5" style="max-width: 600px;">
                            <h1 class="display-4 fw-bold mb-3">Presisi dan Inovasi dalam Setiap Desain</h1>
                            <p class="lead mb-4">Kami melayani kebutuhan fiberglass custom dengan hasil rapi dan presisi tinggi.</p>
                        </div>
                    </div>
                </li>

                <li class="splide__slide position-relative">
                    <img src="{{ url('images/splide/landing-page/hero-slide-4.png') }}" class="d-block w-100" style="border-radius:8px; height: 500px; object-fit: cover;" alt="Kontak Kami">
                    <div class="container position-absolute top-0 start-0 h-100 d-flex align-items-center">
                        <div class="text-white ms-5" style="max-width: 600px;">
                            <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
                            <p class="lead mb-4">Punya pertanyaan atau butuh informasi lebih lanjut? Tim kami siap membantu Anda dengan solusi terbaik untuk kebutuhan fiberglass Anda.</p>
                            <a href="https://wa.me/6281370217347" class="btn btn-primary btn-lg px-4">Hubungi Sekarang</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- Materials Section -->
    <section class="materials-section">
        <div class="container-fluid">
            <div class="section-header text-center mb-4">
                <h2>Material Kami</h2>
            </div>
            
            <div class="materials-slider">
                <div class="materials-track">
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p>Resin Polyester</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                            </svg>
                        </div>
                        <p>Fiber Glass Mat</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <p>Pigment Color</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <p>Gelcoat</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                            </svg>
                        </div>
                        <p>Chopped Strand</p>
                    </div>
                    <!-- Duplicate untuk smooth loop -->
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p>Resin Polyester</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                            </svg>
                        </div>
                        <p>Fiber Glass Mat</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <p>Pigment Color</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <p>Gelcoat</p>
                    </div>
                    <div class="material-item">
                        <div class="material-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                            </svg>
                        </div>
                        <p>Chopped Strand</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .materials-section {
            background: #ffffff;
            padding: 50px 0;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
        }

        .section-header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0;
        }

        .materials-slider {
            overflow: hidden;
            padding: 20px 0;
            position: relative;
        }

        .materials-track {
            display: flex;
            gap: 40px;
            animation: scroll 30s linear infinite;
        }

        .materials-track:hover {
            animation-play-state: paused;
        }

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .material-item {
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 20px 30px;
            background: #f9fafb;
            border-radius: 8px;
            transition: all 0.3s ease;
            min-width: 180px;
        }

        .material-item:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
        }

        .material-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
        }
        
        .material-icon svg {
            width: 100%;
            height: 100%;
        }

        .material-item p {
            font-size: 14px;
            font-weight: 500;
            color: #4b5563;
            margin: 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .materials-section {
                padding: 30px 0;
            }
            
            .section-header h2 {
                font-size: 20px;
            }
            
            .material-item {
                min-width: 140px;
                padding: 15px 20px;
            }
            
            .material-icon {
                width: 36px;
                height: 36px;
            }
            
            .material-item p {
                font-size: 13px;
            }
        }
    </style>

<!-- ------------------------ Menu Card Section ------------------------ -->
<section class="my-100">
    <div class="container">
        <!-- Section Header -->
        <div class="row mt-5 text-center">
        <span class="d-inline-block text-primary fw-semibold mb-2" style="font-size: 0.875rem; letter-spacing: 0.5px;">
            PRODUK UNGGULAN
        </span>
        <h1 class="fw-bold">Produk Fiberglass Berkualitas</h1>
            <p>Temukan solusi fiberglass terbaik untuk kebutuhan Anda</p>
        </div>
        
        <!-- Products Swiper -->
        <div class="row mt-4">
            <div class="container">
                <div class="swiper menu-swiper">
                    <div class="swiper-wrapper">
                        @forelse ($menus as $menu)
                            <div class="swiper-slide">
                                <div class="card product-card h-100 border-0 shadow-sm overflow-hidden">
                                    @php
                                        $imagePath = str_replace('public/', 'storage/', $menu->image);
                                        $defaultImage = asset('images/default-product.jpg');
                                        $finalImage = file_exists(public_path($imagePath)) ? asset($imagePath) : $defaultImage;
                                    @endphp
                                    
                                    <!-- Image Container with Overlay -->
                                    <div class="position-relative product-image-wrapper">
                                        <img src="{{ $finalImage }}" 
                                            alt="{{ $menu->name }}"
                                            class="w-100 h-100 product-image"
                                            style="object-fit: cover;"
                                            onerror="this.onerror=null; this.src='{{ $defaultImage }}'" />
                                        
                                        <!-- Dark Overlay -->
                                        <div class="product-overlay"></div>
                                        
                                        <!-- Content Over Image -->
                                        <div class="product-content position-absolute w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center p-4">
                                            <!-- Category Badge -->
                                            <div class="mb-3">
                                                @if($menu->category)
                                                    <span class="badge-category">
                                                        {{ strtoupper($cat->name) }}
                                                    </span>
                                                @else
                                                    <span class="badge-category">
                                                        PRODUK FIBERGLASS
                                                    </span>
                                                @endif
                                            </div>
                            
                                            <!-- Product Title -->
                                            <h3 class="product-title text-white fw-bold text-uppercase mb-4">
                                                {{ $menu->name }}
                                            </h3>
                                            
                                            <!-- Button -->
                                            <a href="{{ url('/menus/' . $menu->id) }}" 
                                               class="btn btn-product-view">
                                                LIHAT PRODUK
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <p class="text-muted">Tidak ada produk tersedia</p>
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            
            <!-- View All Button -->
            <div class="container mt-5">
                <div class="row">
                    <div class="col-12 text-center">
                        <a href="{{ url('/menus') }}"
                    class="btn btn-primary text-white px-5 py-3 fw-bold shadow-sm btn-view-all">
                        LIHAT SEMUA PRODUK &nbsp; <i class="fas fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ====================================== */
/* PRODUCT CARD STYLES - 3 ITEMS LAYOUT  */
/* ====================================== */

.product-card {
    border-radius: 0;
    transition: all 0.3s ease;
    cursor: pointer;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
}

/* Ukuran lebih besar untuk 3 items layout */
.product-image-wrapper {
    height: 500px; /* Increased height */
    overflow: hidden;
}

.product-image {
    transition: transform 0.5s ease;
}

.product-card:hover .product-image {
    transform: scale(1.1);
}

/* Dark Overlay */
.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);
    transition: background 0.3s ease;
}

.product-card:hover .product-overlay {
    background: linear-gradient(180deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.7) 100%);
}

/* Content Positioning */
.product-content {
    top: 0;
    left: 0;
    z-index: 2;
}

/* Category Badge - Lebih besar */
.badge-category {
    display: inline-block;
    background-color: rgba(255, 255, 255, 0.95);
    color: #333;
    padding: 10px 24px; /* Increased */
    font-size: 11px; /* Increased */
    font-weight: 700;
    letter-spacing: 1.2px;
    border-radius: 0;
}

/* Product Title - Lebih besar */
.product-title {
    font-size: 32px; /* Increased from 28px */
    letter-spacing: 2px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    line-height: 1.3;
    margin: 0 auto;
    max-width: 85%;
}

/* Product View Button - Lebih besar */
.btn-product-view {
    background-color: transparent;
    color: #fff;
    border: 2px solid #fff;
    padding: 14px 40px; /* Increased */
    font-size: 14px; /* Increased */
    font-weight: 700;
    letter-spacing: 1.5px;
    border-radius: 0;
    transition: all 0.3s ease;
    text-transform: uppercase;
    text-decoration: none;
}

.btn-product-view:hover {
    background-color: #fff;
    color: #333;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,255,255,0.3);
}

/* View All Button */
.btn-view-all {
    border-radius: 0;
    font-size: 14px;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    text-decoration: none;
}

.btn-view-all:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}

/* Swiper customization */
* Swiper Container - HIDE OVERFLOW */
.menu-swiper {
    padding: 20px 0 60px; /* Ubah padding kiri/kanan jadi 0 */
    overflow: hidden; /* PENTING: Hide overflow untuk prevent preview */
    margin: 0 auto;
}

/* Swiper Wrapper - Pastikan tidak ada extra space */
.menu-swiper .swiper-wrapper {
    width: 100% !important;
}

/* Swiper Slide - Auto height */
.menu-swiper .swiper-slide {
    height: auto;
    box-sizing: border-box;
}

/* Container adjustment untuk perfect fit */
@media (min-width: 1024px) {
    .menu-swiper {
        /* Maksimalkan width tanpa overflow */
        max-width: 100%;
        padding-left: 0;
        padding-right: 0;
    }
    
    /* Pastikan slide tidak overflow */
    .menu-swiper .swiper-slide {
        width: calc((100% - 60px) / 3) !important; /* 60px = 2 * spaceBetween(30px) */
    }
}

/* Product Card */
.product-card {
    border-radius: 0;
    transition: all 0.3s ease;
    cursor: pointer;
    width: 100% !important;
    box-sizing: border-box;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
}

/* Image Wrapper - Ukuran besar untuk 3 items */
.product-image-wrapper {
    height: 500px;
    overflow: hidden;
    position: relative;
}

.product-image {
    transition: transform 0.5s ease;
}

.product-card:hover .product-image {
    transform: scale(1.1);
}

/* Dark Overlay */
.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.6) 100%);
    transition: background 0.3s ease;
}

.product-card:hover .product-overlay {
    background: linear-gradient(180deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.7) 100%);
}

/* Content Positioning */
.product-content {
    top: 0;
    left: 0;
    z-index: 2;
}

/* Category Badge */
.badge-category {
    display: inline-block;
    background-color: rgba(255, 255, 255, 0.95);
    color: #333;
    padding: 10px 24px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    border-radius: 0;
}

/* Product Title */
.product-title {
    font-size: 32px;
    letter-spacing: 2px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    line-height: 1.3;
    margin: 0 auto;
    max-width: 85%;
}

/* Product View Button */
.btn-product-view {
    background-color: transparent;
    color: #fff;
    border: 2px solid #fff;
    padding: 14px 40px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1.5px;
    border-radius: 0;
    transition: all 0.3s ease;
    text-transform: uppercase;
    text-decoration: none;
}

.btn-product-view:hover {
    background-color: #fff;
    color: #333;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,255,255,0.3);
}

/* View All Button */
.btn-view-all {
    border-radius: 0;
    font-size: 14px;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    text-decoration: none;
}

.btn-view-all:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}

/* Swiper Navigation Buttons */
.menu-swiper .swiper-button-next,
.menu-swiper .swiper-button-prev {
    color: #333;
    background-color: rgba(255, 255, 255, 0.7);
    width: 35px;
    height: 35px;
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    font-size: 16px; 
}

.menu-swiper .swiper-button-next:after,
.menu-swiper .swiper-button-prev:after {
    font-size: 22px;
}

.menu-swiper .swiper-button-next:hover,
.menu-swiper .swiper-button-prev:hover {
    background-color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Swiper Pagination */
.menu-swiper .swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background-color: #333;
    opacity: 0.3;
}

.menu-swiper .swiper-pagination-bullet-active {
    opacity: 1;
    background-color:#EFEFEF;
}

/* Section Spacing */
.my-100 {
    margin-top: 80px;
    margin-bottom: 80px;
}

/* Section Header */
.text-accent {
    color: .menu-swiper .swiper-pagination-bullet-active {
    opacity: 1;
    background-color:#0B6AF2;
}

/* Section Spacing */
.my-100 {
    margin-top: 80px;
    margin-bottom: 80px;
}

/* Section Header */
.text-accent {
    color:#0B6AF2;
    font-size: 14px;
    letter-spacing: 2px;
};
    font-size: 14px;
    letter-spacing: 2px;
}

/* Responsive Adjustments */
@media (max-width: 1200px) {
    .product-image-wrapper {
        height: 450px;
    }
    
    .product-title {
        font-size: 28px;
    }
}

@media (max-width: 768px) {
    .menu-swiper {
        padding: 20px 10px 60px;
    }
    
    .product-image-wrapper {
        height: 380px;
    }
    
    .product-title {
        font-size: 24px;
        max-width: 90%;
    }
    
    .badge-category {
        font-size: 9px;
        padding: 7px 16px;
    }
    
    .btn-product-view {
        padding: 11px 28px;
        font-size: 12px;
    }
    
    .my-100 {
        margin-top: 50px;
        margin-bottom: 50px;
    }
    
    .menu-swiper .swiper-button-next,
    .menu-swiper .swiper-button-prev {
        width: 40px;
        height: 40px;
    }
    
    .menu-swiper .swiper-button-next:after,
    .menu-swiper .swiper-button-prev:after {
        font-size: 18px;
    }
}

@media (max-width: 480px) {
    .product-image-wrapper {
        height: 320px;
    }
    
    .product-title {
        font-size: 20px;
    }
}
</style>

<script>
// ====================================
// SWIPER INITIALIZATION - 3 ITEMS
// ====================================
// ====================================
// SWIPER INITIALIZATION - 3 ITEMS PER GROUP
// ====================================
// ====================================
// SWIPER INITIALIZATION - 3 ITEMS PER GROUP (EXACT FIT)
// ====================================
document.addEventListener('DOMContentLoaded', function() {
    const menuSwiper = new Swiper('.menu-swiper', {
        // Slides per view - 3 items EXACT (tidak ada preview)
        slidesPerView: 1,
        spaceBetween: 30,
        
        // KUNCI UTAMA: slidesPerGroup untuk geser 3 items sekaligus
        slidesPerGroup: 1,
        
        // Responsive breakpoints
        breakpoints: {
            // >= 640px - Mobile landscape
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
                slidesPerGroup: 1
            },
            // >= 768px - Tablet
            768: {
                slidesPerView: 2,
                spaceBetween: 25,
                slidesPerGroup: 2  // Geser 2 items sekaligus di tablet
            },
            // >= 1024px - Desktop: Tampilkan TEPAT 3 items, geser 3 items
            1024: {
                slidesPerView: 3,
                slidesPerGroup: 3,  // Geser 3 items sekaligus di desktop
                spaceBetween: 30,
                // PENTING: Ini memastikan hanya 3 items yang terlihat
                slidesOffsetBefore: 0,
                slidesOffsetAfter: 0,
            }
        },
        
        // Navigation
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        
        // Pagination
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        
        // Loop mode - DINONAKTIFKAN untuk slidesPerGroup bekerja optimal
        loop: false,
        
        // Autoplay (optional) - Disesuaikan dengan slidesPerGroup
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        
        // Speed
        speed: 600,
        
        // Grab cursor
        grabCursor: true,
        
        // Lazy loading
        lazy: {
            loadPrevNext: true,
        },
        
        // Watchoverflow - Hide navigation jika tidak cukup slides
        watchOverflow: true,
    });
});
</script>

    <!-- ------------------------ Keunggulan Produk Section ------------------------ -->
    <section class="my-100 bg-light py-5" id="tentang-kami">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-12 col-lg-7 mb-4 mb-lg-0">
                    <div class="splide splide2">
                        <div class="splide__track">
                            <div class="splide__list">
                                <div class="splide__slide" data-splide-interval="600">
                                    <img src="{{ asset('images/produk/produk1.png') }}"
                                        class="img-fluid rounded-3 shadow" alt="Produk Fiberglass 1" />
                                </div>
                                <div class="splide__slide" data-splide-interval="600">
                                    <img src="{{ asset('images/produk/produk2.png') }}"
                                        class="img-fluid rounded-3 shadow" alt="Produk Fiberglass 2" />
                                </div>
                                <div class="splide__slide" data-splide-interval="600">
                                    <img src="{{ asset('images/produk/produk3.png') }}"
                                        class="img-fluid rounded-3 shadow" alt="Produk Fiberglass 3" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-12 col-lg-5 ps-lg-5 mt-5 mt-lg-0">
                    <p class="mb-2 fw-bold text-primary">KEUNGGULAN KAMI</p>
                    <h2 class="fw-bold mb-4">Solusi Fiberglass Berkualitas untuk Kebutuhan Anda</h2>
                    
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-check fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-semibold mb-1">Material Berkualitas</h5>
                            <p class="text-muted mb-0">Menggunakan bahan fiberglass pilihan dengan kualitas terbaik untuk hasil yang tahan lama dan awet.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-tools fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-semibold mb-1">Solusi Tepat Kebutuhan Anda</h5>
                            <p class="text-muted mb-0">Kami siap mewujudkan ide dan kebutuhan khusus Anda dengan layanan custom fiberglass yang presisi dan berkualitas tinggi.</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="flex-shrink-0 me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-medal fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-semibold mb-1">Bergaransi</h5>
                            <p class="text-muted mb-0">Setiap produk kami berikan garansi untuk memastikan kepuasan pelanggan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- ------------------------ Category Cards Section ------------------------ -->
<section class="py-5 my-5" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <span class="d-inline-block text-primary fw-semibold mb-2" style="font-size: 0.875rem; letter-spacing: 0.5px;">
                KATEGORI PRODUK
            </span>
            <h2 class="fw-bold mb-3" style="font-size: 2rem; color: #1e293b;">
                Produk Fiberglass Berkualitas
            </h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1rem;">
                Berbagai kategori produk fiberglass untuk kebutuhan industri, rumah tangga, dan konstruksi
            </p>
        </div>

        <!-- Category Cards Grid -->
        <div class="row g-4">
            @forelse ($categories as $cat)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="category-card">
                        @php
                            $catImagePath = str_replace('public/', 'storage/', $cat->image);
                            $defaultImage = asset('images/default-product.jpg');
                            $finalCatImage = file_exists(public_path($catImagePath)) ? asset($catImagePath) : $defaultImage;
                        @endphp
                        
                        <!-- Image Container -->
                        <div class="category-image-container">
                            <img src="{{ $finalCatImage }}" 
                                alt="{{ $cat->name }}"
                                class="category-image"
                                onerror="this.onerror=null; this.src='{{ $defaultImage }}'" />
                        </div>

                        <!-- Card Content -->
                        <div class="category-body">
                            <h5 class="category-title">{{ $cat->name }}</h5>
                            
                            <p class="category-description">
                                {{ $cat->description }}
                            </p>

                            <!-- CTA Button -->
                            <a href="{{ route('categories.show', $cat->id) }}" class="category-btn">
                                Lihat Produk
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-box-open mb-3" style="font-size: 3rem; color: #cbd5e1;"></i>
                        <p class="text-muted mb-0">Belum ada kategori produk yang tersedia saat ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
/* Category Card Styles */
.category-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    border-color: #0d6efd;
}

/* Image Container */
.category-image-container {
    height: 200px;
    background-color: #f1f5f9;
    overflow: hidden;
    position: relative;
}

.category-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.category-card:hover .category-image {
    transform: scale(1.05);
}

/* Card Body */
.category-body {
    padding: 1.5rem;
}

.category-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.75rem;
}

.category-description {
    font-size: 0.875rem;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1.25rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8em;
}

/* CTA Button */
.category-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.625rem 1.25rem;
    background-color: #0d6efd;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.category-btn:hover {
    background-color: #0056b3;
    color: white;
    transform: translateX(2px);
}

.category-btn i {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.category-btn:hover i {
    transform: translateX(3px);
}

/* Responsive */
@media (max-width: 768px) {
    .category-image-container {
        height: 180px;
    }
    
    h2 {
        font-size: 1.5rem !important;
    }
}
</style>

    <!-- ------------------------ Keunggulan Material Section ------------------------ -->
<section class="position-relative overflow-hidden py-5 my-5">
    
    <!-- Decorative Elements -->
    <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(13, 110, 253, 0.1) 0%, transparent 70%); border-radius: 50%; z-index: -1;"></div>
    <div class="position-absolute" style="bottom: -80px; left: -80px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(13, 110, 253, 0.08) 0%, transparent 70%); border-radius: 50%; z-index: -1;"></div>

    <div class="container py-5">
        <!-- Header Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">
                    <i class="fas fa-award me-2"></i>MATERIAL UNGGULAN
                </span>
                <h2 class="display-5 fw-bold mb-3" style="line-height: 1.2;">
                    Teknologi <span style="background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Fiberglass</span> Generasi Baru
                </h2>
                <p class="lead text-muted mb-0">Solusi material komposit berkualitas premium untuk kebutuhan industri modern</p>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="position-relative h-100">
                    <div class="card border-0 h-100 shadow-sm" style="transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); background: white;">
                        <!-- Hover Effect Border -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 rounded" style="background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s; z-index: 0;"></div>
                        
                        <div class="card-body p-4 position-relative" style="z-index: 1;">
                            <!-- Icon Container -->
                            <div class="mb-4 position-relative">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-3" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); width: 70px; height: 70px;">
                                    <i class="fas fa-shield-alt" style="font-size: 2rem; color: #0d6efd;"></i>
                                </div>
                                <div class="position-absolute top-0 start-0 rounded-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s;"></div>
                            </div>
                            
                            <h4 class="fw-bold mb-3">Durabilitas Superior</h4>
                            <p class="text-muted mb-4 lh-lg">Ketahanan maksimal terhadap korosi, cuaca ekstrim, dan beban mekanis dengan umur pakai hingga 20+ tahun</p>
                            
                            <!-- Feature List -->
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Anti karat & korosi</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Tahan UV & cuaca</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Minim perawatan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="position-relative h-100">
                    <div class="card border-0 h-100 shadow-sm" style="transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); background: white;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 rounded" style="background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s; z-index: 0;"></div>
                        
                        <div class="card-body p-4 position-relative" style="z-index: 1;">
                            <div class="mb-4 position-relative">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-3" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); width: 70px; height: 70px;">
                                    <i class="fas fa-feather-alt" style="font-size: 2rem; color: #0d6efd;"></i>
                                </div>
                                <div class="position-absolute top-0 start-0 rounded-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s;"></div>
                            </div>
                            
                            <h4 class="fw-bold mb-3">Ringan & Tangguh</h4>
                            <p class="text-muted mb-4 lh-lg">Bobot 70% lebih ringan dari baja dengan kekuatan struktural setara, ideal untuk efisiensi instalasi</p>
                            
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Rasio kekuatan tinggi</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Mudah diangkut</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Hemat biaya instalasi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="position-relative h-100">
                    <div class="card border-0 h-100 shadow-sm" style="transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); background: white;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 rounded" style="background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s; z-index: 0;"></div>
                        
                        <div class="card-body p-4 position-relative" style="z-index: 1;">
                            <div class="mb-4 position-relative">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-3" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); width: 70px; height: 70px;">
                                    <i class="fas fa-palette" style="font-size: 2rem; color: #0d6efd;"></i>
                                </div>
                                <div class="position-absolute top-0 start-0 rounded-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #0d6efd, #0056b3); opacity: 0; transition: opacity 0.4s;"></div>
                            </div>
                            
                            <h4 class="fw-bold mb-3">Kustomisasi Fleksibel</h4>
                            <p class="text-muted mb-4 lh-lg">Desain bebas dengan moldabilitas tinggi, tersedia dalam berbagai warna, tekstur, dan finishing</p>
                            
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Bentuk kompleks</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Pilihan warna unlimited</li>
                                <li><i class="fas fa-check-circle text-primary me-2"></i>Custom finishing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%); overflow: hidden;">
                    <div class="card-body p-4">
                        <div class="row text-center text-white g-4">
                            <div class="col-md-3 col-6">
                                <div class="d-flex flex-column">
                                    <h3 class="fw-bold mb-1 display-6">20+</h3>
                                    <p class="mb-0 small opacity-90">Tahun Ketahanan</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex flex-column">
                                    <h3 class="fw-bold mb-1 display-6">70%</h3>
                                    <p class="mb-0 small opacity-90">Lebih Ringan</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex flex-column">
                                    <h3 class="fw-bold mb-1 display-6">100%</h3>
                                    <p class="mb-0 small opacity-90">Anti Korosi</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex flex-column">
                                    <h3 class="fw-bold mb-1 display-6">∞</h3>
                                    <p class="mb-0 small opacity-90">Desain Custom</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Enhanced Hover Effects */
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(13, 110, 253, 0.15) !important;
}

.card:hover .position-absolute.top-0.start-0 {
    opacity: ;
}

.card:hover .fas {
    color: white !important;
}



.card:hover .fa-check-circle {
    color: white !important;
}

/* Smooth Transitions */
.card, .card * {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Animation for badge */
@keyframes pulse-badge {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 0 0 8px rgba(13, 110, 253, 0);
    }
}

.badge {
    animation: pulse-badge 3s ease-in-out infinite;
}
</style>

   <!-- ------------------------ Layanan Kami Section ------------------------ -->
<section class="my-100 bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-12 col-lg-5 order-2 order-lg-1 pe-lg-5 mt-5 mt-lg-0">
                <p class="mb-2 fw-bold text-primary">LAYANAN KAMI</p>
                <h2 class="fw-bold mb-4">Solusi Fiberglass untuk Berbagai Kebutuhan</h2>
                
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0 me-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-truck fa-lg"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-semibold mb-1">Pengiriman Seluruh Indonesia</h5>
                        <p class="text-muted mb-0">Kami melayani pengiriman produk ke seluruh wilayah Indonesia dengan aman dan terpercaya.</p>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="flex-shrink-0 me-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-cog fa-lg"></i>
                        </div>
                    </div>
                    <div>
                        <h5 class="fw-semibold mb-1">Pemasangan Profesional</h5>
                        <p class="text-muted mb-0">Tim ahli kami siap membantu pemasangan produk di lokasi Anda untuk hasil yang maksimal.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-7 order-1 order-lg-2">
                <div class="position-relative rounded-3 overflow-hidden shadow">
                    <img src="{{ asset('images/layanan.jpg') }}" 
                         class="img-fluid w-100" 
                         alt="Layanan Pengiriman Fiberglass">
                    <div class="position-absolute top-0 end-0 p-3 bg-primary text-white">
                        <i class="fas fa-shipping-fast fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ------------------------ Why Choose Us Section ------------------------ -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3">Keunggulan Kami</span>
            <h2 class="fw-bold mb-3">Mengapa Memilih UD Generasi Fiberglass?</h2>
            <p class="text-muted">Kami berkomitmen memberikan yang terbaik untuk setiap kebutuhan fiberglass Anda</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-medal fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Kualitas Terjamin</h4>
                        <p class="text-muted mb-0">
                            Menggunakan material berkualitas tinggi dan proses produksi yang teliti untuk hasil yang tahan lama dan memuaskan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-tools fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Custom Sesuai Kebutuhan</h4>
                        <p class="text-muted mb-0">
                            Menerima pesanan custom dengan desain sesuai keinginan Anda, didukung oleh tim profesional yang berpengalaman.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-truck fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Layanan Pengiriman</h4>
                        <p class="text-muted mb-0">
                            Melayani pengiriman ke seluruh Indonesia dengan penanganan khusus untuk memastikan produk sampai dengan aman.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-hand-holding-usd fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Harga Kompetitif</h4>
                        <p class="text-muted mb-0">
                            Menawarkan harga yang bersaing dengan kualitas terjamin, memberikan nilai terbaik untuk investasi Anda.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-clock fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Tepat Waktu</h4>
                        <p class="text-muted mb-0">
                            Proses pengerjaan yang efisien dan pengiriman tepat waktu sesuai dengan kesepakatan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-headset fa-2x text-primary"></i>
                        </div>
                        <h4 class="h5 mb-3">Layanan Pelanggan</h4>
                        <p class="text-muted mb-0">
                            Tim customer service yang ramah dan responsif siap membantu Anda kapan saja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- ------------------------ CTA Social Media Section ------------------------ -->
<section class="py-5">
    <div class="container">
        <div class="row g-0 rounded-4 overflow-hidden shadow-lg" style="background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);">
            <div class="col-lg-7 p-5 text-white">
                <span class="badge bg-primary bg-opacity-20 text-uppercase mb-3 fw-semibold letter-spacing-1">Ikuti Kami</span>
                <h2 class="fw-bold mb-4">Dapatkan Update Terbaru Produk Fiberglass</h2>
                <p class="lead mb-4">
                    Ikuti akun media sosial kami untuk melihat koleksi terbaru, tips perawatan, dan penawaran spesial eksklusif untuk para pengikut setia UD Generasi Fiberglass.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="https://www.tiktok.com/@adifiber?_t=ZS-8yg9oof6ro2&_r=1" target="_blank" class="btn btn-primary px-4 py-2 fw-medium d-inline-flex align-items-center">
                        <i class="fab fa-tiktok me-2 fs-5"></i> TikTok
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center p-4" style="background: url('{{ asset('images/social-cta-bg.jpg') }}') no-repeat center center; background-size: cover; position: relative;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-20"></div>
                <div class="position-relative text-center p-4">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-phone-alt text-primary fs-3"></i>
                    </div>
                    <h5 class="text-white fw-bold mb-2">Butuh Bantuan?</h5>
                    <p class="text-white-50 mb-0">Hubungi kami untuk konsultasi produk</p>
                    <a href="https://wa.me/6281370217347" target="_blank" class="btn btn-success mt-3 px-4">
                        <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .letter-spacing-1 {
        letter-spacing: 1px;
    }
    .btn-outline-light:hover {
        color: #2c3e50 !important;
    }
</style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize main splide carousel
            new Splide('.splide', {
                type: 'loop',
                autoplay: true,
                interval: 6000, // 5 seconds between slides
                speed: 1000,    // 1 second transition speed
                pauseOnHover: false,
                pauseOnFocus: false,
                rewind: true,
                gap: '1rem',
                perPage: 1,
                arrows: true,
                pagination: false
            }).mount();

            // Initialize product splide carousel (splide2)
            new Splide('.splide2', {
                type: 'loop',
                autoplay: true,
                interval: 8000,  // 8 seconds between slides
                speed: 1000,     // 1.5 second transition speed
                pauseOnHover: true,
                pauseOnFocus: true,
                rewind: true,
                gap: '1rem',
                perPage: 1,
                arrows: true,
                pagination: true,
                easing: 'ease-in-out' // Smoother transitions
            }).mount();
        });
    </script>
    @endpush
</x-guest-layout>
