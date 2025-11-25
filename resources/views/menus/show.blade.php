<x-guest-layout>
    <!-- Product Detail Section -->
    <section class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('menus.index') }}">Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $menu->name }}</li>
                </ol>
            </nav>

            <div class="row g-5">
                <!-- Product Images -->
                <div class="col-lg-7">
                    <div class="product-gallery">
                        <div class="main-image mb-3">
                            <img src="{{ Storage::url($menu->image) }}" 
                                 alt="{{ $menu->name }}" 
                                 class="img-fluid rounded-3 shadow"
                                 id="mainProductImage">
                        </div>
                        <div class="thumbnail-container d-flex gap-2">
                            <!-- Main image as thumbnail -->
                            <div class="thumbnail-item active" onclick="changeImage('{{ Storage::url($menu->image) }}')">
                                <img src="{{ Storage::url($menu->image) }}" 
                                     alt="{{ $menu->name }}" 
                                     class="img-thumbnail">
                            </div>
                            <!-- Additional thumbnails can be added here -->
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-5">
                    <div class="product-details">
                        <!-- Categories -->
                        @if($menu->categories->count() > 0)
                            <div class="mb-3">
                                @foreach($menu->categories as $category)
                                    <a href="{{ route('categories.show', $category) }}" class="badge bg-primary text-decoration-none me-1">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <h1 class="product-title mb-3">{{ $menu->name }}</h1>
                        
                        <!-- Price and Stock -->
                        <div class="d-flex flex-wrap align-items-center mb-4">
                            <div class="me-4 mb-2">
                                <span class="h3 fw-bold text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="mb-2">
                                @if($menu->stock > 0)
                                    <span class="badge bg-success d-inline-flex align-items-center">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Stok: {{ $menu->stock }} pcs
                                    </span>
                                @else
                                    <span class="badge bg-danger d-inline-flex align-items-center">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Stok Habis
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <h5 class="mb-3">Deskripsi Produk</h5>
                            <p class="text-muted">
                                {{ $menu->description }}
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        @php
                            $message = 'Halo, saya tertarik dengan produk ' . $menu->name . ' (ID: ' . $menu->id . '). Bisa minta info lebih lanjut?';
                            $encodedMessage = rawurlencode($message);
                            $whatsappNumber = '6281370217347';
                            $whatsappUrl = "https://api.whatsapp.com/send?phone={$whatsappNumber}&text={$encodedMessage}";
                        @endphp
                        
                        <div class="d-grid gap-3">
                            <a href="{{ $whatsappUrl }}" 
                               class="btn btn-outline-primary btn-lg py-3 text-decoration-none" 
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="fab fa-whatsapp me-2"></i> Tanya via WhatsApp
                            </a>
                            <small class="text-muted text-center">*Pesan sudah disiapkan, buka WhatsApp untuk melanjutkan</small>
                        </div>
                        
                        <script>
                        // Deteksi perangkat mobile
                        function isMobile() {
                            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                        }
                        
                        // Update link berdasarkan perangkat
                        document.addEventListener('DOMContentLoaded', function() {
                            const waBtn = document.querySelector('a[href*="whatsapp.com"]');
                            if (waBtn && isMobile()) {
                                waBtn.href = waBtn.href.replace('https://api.whatsapp.com', 'whatsapp://');
                            }
                        });
                        </script>

                        <!-- Product Meta -->
                        <div class="product-meta mt-4 pt-3 border-top">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-shield-alt text-muted me-2"></i>
                                <span>Garansi Kualitas Terbaik</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shipping-fast text-muted me-2"></i>
                                <span>Pengiriman ke Seluruh Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-tabs" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" 
                                data-bs-target="#description" type="button" role="tab" aria-controls="description" 
                                aria-selected="true">Deskripsi Lengkap</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="specs-tab" data-bs-toggle="tab" 
                                data-bs-target="#specs" type="button" role="tab" 
                                aria-controls="specs">Spesifikasi</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content p-4 border border-top-0 rounded-bottom" id="productTabsContent">
                        <div class="tab-pane fade show active" id="description" role="tabpanel" 
                             aria-labelledby="description-tab">
                            <h5 class="mb-3">Tentang Produk</h5>
                            <div class="product-description">
                                {{ $menu->description }}
                                <p class="mt-3">
                                    Produk ini dibuat dengan material berkualitas tinggi dan proses produksi yang teliti untuk memastikan kualitas terbaik untuk pelanggan kami.
                                </p>
                            </div>
                        </div>
                         @if(!empty($menu->specifications))
                            <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table">
                                            <tbody>
                                                @php
                                                    $specs = $menu->specifications;
                                                    $half = ceil(count($specs) / 2);
                                                    $firstHalf = array_slice($specs, 0, $half, true);
                                                @endphp
                                                
                                                @foreach($firstHalf as $key => $value)
                                                    <tr>
                                                        <th style="width: 40%;">{{ ucfirst($key) }}</th>
                                                        <td>{{ $value }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table">
                                            <tbody>
                                                @php
                                                    $specs = $menu->specifications;
                                                    $half = ceil(count($specs) / 2);
                                                    $secondHalf = array_slice($specs, $half, null, true);
                                                @endphp
                                                
                                                @foreach($secondHalf as $key => $value)
                                                    <tr>
                                                        <th style="width: 40%;">{{ ucfirst($key) }}</th>
                                                        <td>{{ $value }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                         @endif
                    </div>
                </div>
            </div>

<!-- Related Products -->
<div class="related-products-section py-5">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex align-items-center mb-4">
            <div class="section-line me-3"></div>
            <h4 class="section-heading mb-0">Produk Lainnya</h4>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            @foreach($relatedMenus as $related)
                @if($related->id != $menu->id)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="related-card">
                            <!-- Image Container -->
                            <div class="related-img-container">
                                <img src="{{ Storage::url($related->image) }}" 
                                     class="related-img"
                                     alt="{{ $related->name }}">
                                <div class="related-overlay"></div>
                            </div>

                            <!-- Card Body -->
                            <div class="related-body">
                                <h5 class="related-title">{{ $related->name }}</h5>
                                
                                <div class="related-price">
                                    Rp {{ number_format($related->price, 0, ',', '.') }}
                                </div>

                                <!-- CTA Button -->
                                <a href="{{ route('menus.show', $related) }}" class="related-btn">
                                    <span>Lihat Detail</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Pagination -->
        @if($relatedMenus->hasPages())
            <div class="mt-5">
                <nav aria-label="Related products pagination">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($relatedMenus->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&lsaquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $relatedMenus->previousPageUrl() }}" rel="prev" aria-label="Previous">&lsaquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($relatedMenus->getUrlRange(1, $relatedMenus->lastPage()) as $page => $url)
                            @if ($page == $relatedMenus->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($relatedMenus->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $relatedMenus->nextPageUrl() }}" rel="next" aria-label="Next">&rsaquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&rsaquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>

<style>
/* Related Products Section */
.related-products-section {
    background: #f8f9fa;
    margin-top: 3rem;
}

/* Section Header */
.section-line {
    width: 4px;
    height: 32px;
    background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 2px;
}

.section-heading {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
}

/* Related Card */
.related-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    border-color: #3b82f6;
}

/* Image Container */
.related-img-container {
    position: relative;
    height: 200px;
    background: #f1f5f9;
    overflow: hidden;
}

.related-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-card:hover .related-img {
    transform: scale(1.06);
}

.related-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, transparent 60%, rgba(0, 0, 0, 0.3) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.related-card:hover .related-overlay {
    opacity: 1;
}

/* Card Body */
.related-body {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.related-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8em;
}

.related-price {
    font-size: 1.125rem;
    font-weight: 700;
    color: #3b82f6;
    margin-bottom: 1rem;
}

/* Button */
.related-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    background: white;
    color: #3b82f6;
    text-decoration: none;
    border: 1px solid #3b82f6;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
    margin-top: auto;
}

.related-btn:hover {
    background: #3b82f6;
    color: white;
    transform: translateX(2px);
}

.related-btn i {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.related-btn:hover i {
    transform: translateX(3px);
}

/* Responsive */
@media (max-width: 992px) {
    .related-img-container {
        height: 180px;
    }
    
    .section-heading {
        font-size: 1.25rem;
    }
}

@media (max-width: 768px) {
    .related-img-container {
        height: 160px;
    }
    
    .related-body {
        padding: 1rem;
    }
    
    .related-title {
        font-size: 0.938rem;
    }
    
    .related-price {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .related-card:hover {
        transform: translateY(-2px);
    }
    
    .section-line {
        height: 28px;
    }
}
</style>

<style>
.related-products .card {
    transition: all 0.3s ease;
}

.related-products .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
}

.related-products .card:hover img {
    transform: scale(1.05);
}

.related-products .btn-primary {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border: none;
    transition: all 0.3s ease;
}

.related-products .btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateX(2px);
}
</style>
        </div>
    </section>

    <style>
        /* Product Gallery */
        .main-image {
            background-color: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .main-image img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .thumbnail-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .thumbnail-item {
            width: 80px;
            height: 80px;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .thumbnail-item:hover, .thumbnail-item.active {
            border-color: #1E88E5;
        }

        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Details */
        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .product-meta {
            font-size: 0.9rem;
            color: #6c757d;
        }

        /* Tabs */
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 0;
            position: relative;
            margin-bottom: -2px;
        }

        .nav-tabs .nav-link.active {
            color: #1E88E5;
            background-color: transparent;
            border: none;
            border-bottom: 3px solid #1E88E5;
        }

        .nav-tabs .nav-link:hover {
            border: none;
            border-bottom: 3px solid #e9ecef;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .main-image {
                height: 400px;
            }
            
            .product-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 767.98px) {
            .main-image {
                height: 350px;
            }
        }

        @media (max-width: 575.98px) {
            .main-image {
                height: 300px;
            }
            
            .product-title {
                font-size: 1.5rem;
            }
            
            .btn-lg {
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
        }
    </style>

    <script>
        // Function to change main product image when thumbnail is clicked
        function changeImage(src) {
            document.getElementById('mainProductImage').src = src;
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail-item').forEach(item => {
                item.classList.remove('active');
                if (item.querySelector('img').src === src) {
                    item.classList.add('active');
                }
            });
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</x-guest-layout>
