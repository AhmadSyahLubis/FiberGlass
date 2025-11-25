<x-guest-layout>

    <!-- ------------------------ Menu Hero Section ------------------------ -->
    <section>
    <div class="container">
        <div class="mt-4 mt-md-0 mb-3 bg-primary text-white rounded-3">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 p-5 my-auto align-center">
                        <h1 class="display-5 fw-bold">Katalog Produk</h1>
                        <p class="col-md-10">
                            Temukan berbagai produk fiberglass berkualitas untuk kebutuhan rumah, kantor, dan proyek Anda. 
                            Tersedia berbagai pilihan dengan kualitas terbaik dan harga kompetitif.
                        </p>
                        <button class="btn btn-outline-light text-white px-4 fw-bold" type="button">
                            Lihat Semua Produk &nbsp; <i class="fas fa-arrow-down"></i>
                        </button>
                    </div>
                    <div class="col-md-4 my-auto p-0">
                        <img src="{{ url('images/landing-page/Menu.png') }}"
                            class="img-fluid img-jumbotron d-none d-md-block" alt="Produk Fiberglass" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- ------------------------ Menu Main Content [Filter & Menu Card] Section ------------------------ -->
    <section>
        <div class="container" style="margin-bottom: 100px">
            <div class="row g-3">
            <div class="col-md-4 mb-3 d-none d-md-block">
    <form id="filterForm" method="GET" action="{{ route('menus.index') }}" class="filter-form">
        @if(request('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
        @endif
        <div class="flex-shrink-0 p-3 bg-primary rounded-3 sticky-top menu-filter">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <span class="fs-5 fw-semibold text-white">Filter</span>
                <a href="{{ route('menus.index') }}" class="btn btn-sm btn-outline-light">
                    Reset
                </a>
            </div>
            <ul class="list-unstyled ps-0">
                <!-- Kategori Section -->
                <li class="mb-1">
                    <button type="button" class="btn btn-toggle align-items-center text-white rounded collapsed" 
                            data-bs-toggle="collapse" data-bs-target="#category-collapse" aria-expanded="true">
                        <i class="fas fa-tags me-2"></i> Kategori
                    </button>
                    <div class="collapse show" id="category-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                            @forelse($categories as $category)
                            <li class="my-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="categories[]" 
                                           value="{{ $category->id }}"
                                           id="category-{{ $category->id }}"
                                           {{ in_array($category->id, (array)request('categories', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label text-white" for="category-{{ $category->id }}">
                                        {{ $category->name }}
                                    </label>
                                </div>
                            </li>
                            @empty
                            <li class="text-white-50">Tidak ada kategori tersedia</li>
                            @endforelse
                        </ul>
                    </div>
                </li>

                <li class="border-top my-3"></li>

                <!-- Harga Section -->
                <li class="mb-1">
                    <button type="button" class="btn btn-toggle align-items-center text-white rounded collapsed" 
                            data-bs-toggle="collapse" data-bs-target="#price-collapse" aria-expanded="true">
                        <i class="fas fa-sort-amount-down me-2"></i> Urutan Harga
                    </button>
                    <div class="collapse show" id="price-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                            <li class="my-2">
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input" type="radio" 
                                           name="sort_price" 
                                           value="asc" 
                                           id="price-low-high"
                                           {{ request('sort_price') == 'asc' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="price-low-high">
                                        <i class="fas fa-sort-amount-down-alt me-1"></i> Harga Terendah
                                    </label>
                                </div>
                            </li>
                            <li class="my-2">
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input" type="radio" 
                                           name="sort_price" 
                                           value="desc" 
                                           id="price-high-low"
                                           {{ request('sort_price') == 'desc' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="price-high-low">
                                        <i class="fas fa-sort-amount-up me-1"></i> Harga Tertinggi
                                    </label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <!-- Submit Button -->
            <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-light w-100">
                                <i class="fas fa-check me-2"></i> Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
                <div class="col-md-8">
                    @if($menus->count() > 0)
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <div>
                            Menampilkan <strong>{{ $menus->count() }}</strong> dari total <strong>{{ $totalMenus }}</strong> produk fiberglass
                        </div>
                    </div>
                    @else
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            Tidak ada produk yang ditemukan dengan filter yang dipilih
                        </div>
                    </div>
                    @endif
                    
                    @if($menus->count() > 0)
                    <div class="row g-4">
                        @foreach ($menus as $menu)
                            <div class="col-md-4">
                                <div class="product-card-pro">
                                    <!-- Image Container -->
                                    <div class="product-img-container">
                                        <img src="{{ Storage::url($menu->image) }}"
                                            class="product-img"
                                            alt="{{ $menu->name }}" />
                                        <div class="product-img-overlay"></div>
                                        
                                        <!-- Price Badge -->
                                        <div class="price-badge">
                                            <span class="price-amount">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="product-body">
                                        <!-- Categories -->
                                        @if($menu->categories->count() > 0)
                                            <div class="product-categories">
                                                @foreach($menu->categories as $category)
                                                    <span class="category-tag">{{ $category->name }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- Title -->
                                        <h5 class="product-title">{{ $menu->name }}</h5>
                                        
                                        <!-- Description -->
                                        <p class="product-description">
                                            {{ $menu->description }}
                                        </p>

                                        <!-- Action Button -->
                                        <a href="{{ route('menus.show', $menu) }}" class="product-btn text-decoration-none">
                                            Lihat Detail
                                            <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Produk tidak ditemukan</h4>
                            <p class="text-muted">Maaf, tidak ada produk yang sesuai dengan pencarian atau filter yang Anda pilih.</p>
                        </div>
                        <a href="{{ route('menus.index') }}" class="btn btn-primary">
                            <i class="fas fa-undo me-2"></i> Reset Filter
                        </a>
                    </div>
                    @endif
                    @if($menus->hasPages())
                        <div class="mt-4">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if ($menus->onFirstPage())
                                        <li class="page-item disabled" aria-disabled="true">
                                            <span class="page-link">&laquo;</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $menus->previousPageUrl() }}" rel="prev">&laquo;</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                                        @if ($page == $menus->currentPage())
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
                                    @if ($menus->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $menus->nextPageUrl() }}" rel="next">&raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled" aria-disabled="true">
                                            <span class="page-link">&raquo;</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Styling untuk radio button yang lebih menonjol */
        .form-check {
            margin-bottom: 8px;
        }
        .form-check-input[type="radio"] {
            width: 20px;
            height: 20px;
            margin-top: 0;
            margin-right: 10px;
            border: 2px solid #6c757d;
            cursor: pointer;
            position: relative;
        }
        .form-check-input[type="radio"]:checked {
            background-color: #1E88E5;
            border-color: #1E88E5;
            box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.3);
        }
        .form-check-input[type="radio"]:focus {
            box-shadow: 0 0 0 0.25rem rgba(30, 136, 229, 0.5);
        }
        .form-check-label {
            padding-left: 5px;
            cursor: pointer;
            position: relative;
            top: -1px;
        }
        .form-check-input[type="radio"]:checked + .form-check-label {
            color: #fff;
            font-weight: 600;
            background-color: #1E88E5;
            padding: 4px 12px;
            border-radius: 15px;
            margin-left: -5px;
            transition: all 0.2s ease;
        }
        .form-check-input[type="radio"]:not(:checked) + .form-check-label {
            color: #dee2e6;
            padding: 4px 12px;
            border-radius: 15px;
            transition: all 0.2s ease;
        }
        .form-check-input[type="radio"]:hover + .form-check-label {
            background-color: rgba(30, 136, 229, 0.2);
        }
        
        /* Style untuk tombol kategori */
        .btn-toggle {
            width: 100%;
            text-align: left;
            padding: 8px 12px;
            transition: all 0.2s ease;
        }
        .btn-toggle:hover {
            background-color: #253444;
            color: white !important;
        }
        .btn-toggle:focus {
            box-shadow: none;
        }
        
        /* Style untuk tombol reset */
        .btn-outline-light {
            color: #f8f9fa;
            border-color: #f8f9fa;
            transition: all 0.2s ease;
        }
        .btn-outline-light:hover {
            background-color: #253444;
            border-color: #253444;
            color: white !important;
        }
        .btn-outline-light:focus {
            box-shadow: none;
            background-color: transparent;
            color: #f8f9fa;
        }

        .pagination {
            margin: 20px 0;
        }
        .page-link {
            color: #1E88E5;
            border: 1px solid #dee2e6;
            margin: 0 2px;
            border-radius: 4px !important;
        }
        .page-item.active .page-link {
            background-color: #1E88E5;
            border-color: #1E88E5;
        }
        .page-link:hover {
            color: #0d6efd;
            background-color: #e9ecef;
        }
        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        /* Product Card Professional */
.product-card-pro {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.product-card-pro:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    border-color: #3b82f6;
}

/* Image Container */
.product-img-container {
    position: relative;
    height: 220px;
    background: #f1f5f9;
    overflow: hidden;
}

.product-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card-pro:hover .product-img {
    transform: scale(1.08);
}

.product-img-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, transparent 50%, rgba(0, 0, 0, 0.5) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card-pro:hover .product-img-overlay {
    opacity: 1;
}

/* Price Badge */
.price-badge {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: white;
    padding: 8px 16px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 2;
    transition: all 0.3s ease;
}

.product-card-pro:hover .price-badge {
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

.price-amount {
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
}

/* Card Body */
.product-body {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* Categories */
.product-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}

.category-tag {
    display: inline-block;
    padding: 4px 12px;
    background: #eff6ff;
    color: #3b82f6;
    font-size: 0.75rem;
    font-weight: 500;
    border-radius: 4px;
    border: 1px solid #bfdbfe;
}

/* Title */
.product-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Description */
.product-description {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.25rem;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

/* Button */
.product-btn {
    width: 100%;
    padding: 0.75rem 1.25rem;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-btn:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.product-btn i {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.product-btn:hover i {
    transform: translateX(4px);
}

/* Responsive */
@media (max-width: 768px) {
    .product-img-container {
        height: 200px;
    }
    
    .product-body {
        padding: 1rem;
    }
    
    .product-title {
        font-size: 1rem;
    }
    
    .price-amount {
        font-size: 0.875rem;
    }
}

@media (max-width: 576px) {
    .product-card-pro:hover {
        transform: translateY(-3px);
    }
}
    </style>

    @push('scripts')
    <script>
        // Script untuk memperbaiki fungsi reset button
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('filterForm');
    const resetButton = form.querySelector('button[type="reset"]');
    
    // Handle reset button click
    resetButton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Uncheck all checkboxes
        form.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });
        
        // Uncheck all radio buttons
        form.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.checked = false;
        });
        
        // Redirect ke URL tanpa parameter (reset semua filter)
        window.location.href = form.action;
    });
    
    // Handle form submission to maintain scroll position
    form.addEventListener('submit', function(e) {
        // Store scroll position
        sessionStorage.setItem('filterScrollPosition', window.pageYOffset);
    });
    
    // Restore scroll position after page load (if exists)
    const savedScrollPosition = sessionStorage.getItem('filterScrollPosition');
    if (savedScrollPosition) {
        window.scrollTo({
            top: parseInt(savedScrollPosition),
            behavior: 'smooth'
        });
        sessionStorage.removeItem('filterScrollPosition');
    }
});
    </script>
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filterForm');
            
            // Handle form submission
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get all form data
                const formData = new FormData(filterForm);
                const params = new URLSearchParams();
                
                // Add categories to URL parameters
                const categories = [];
                document.querySelectorAll('input[name="categories[]"]:checked').forEach(checkbox => {
                    categories.push(checkbox.value);
                });
                
                if (categories.length > 0) {
                    categories.forEach(category => {
                        params.append('categories[]', category);
                    });
                }
                
                // Add sort price if selected
                const sortPrice = document.querySelector('input[name="sort_price"]:checked');
                if (sortPrice) {
                    params.append('sort_price', sortPrice.value);
                }
                
                // Add search parameter if exists (from q parameter)
                const search = new URLSearchParams(window.location.search).get('q');
                if (search) {
                    params.append('q', search);
                }
                
                // Build the new URL
                const baseUrl = filterForm.getAttribute('action');
                const queryString = params.toString();
                const newUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;
                
                // Navigate to the new URL
                window.location.href = newUrl;
            });
            
            // Auto-submit when changing sort price on mobile
            document.querySelectorAll('input[name="sort_price"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (window.innerWidth < 768) { // Only on mobile
                        filterForm.dispatchEvent(new Event('submit'));
                    }
                });
            });
        });
    </script>
</x-guest-layout>
