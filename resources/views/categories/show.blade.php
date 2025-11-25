<x-guest-layout>

    <!-- ------------------------ Show Category Hero Section ------------------------ -->
    <section>
        <div class="container">
            <div class="mt-4 mt-md-0 mb-3 bg-primary text-white rounded-3">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8 p-5 my-auto align-center">
                            <h1 class="display-5 fw-bold">Kategori — {{ $category->name }}</h1>
                            <p class="col-md-10">
                                {{ $category->description }}
                            </p>
                            <button class="btn btn-outline-light text-white px-4 fw-bold" type="button">
                                Lihat semua &nbsp; <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                        <div class="col-md-4 my-auto p-0">
                            <img src="{{ Storage::url($category->image) }}"
                                class="img-fluid img-jumbotron d-none d-md-block" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- ------------------------ Show Category Card Section ------------------------ -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            @foreach ($category->menus as $menu)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="menu-card-pro">
                        <!-- Image Container -->
                        <div class="menu-img-wrapper">
                            <img src="{{ Storage::url($menu->image) }}"
                                class="menu-img"
                                alt="{{ $menu->name }}" />
                            <div class="menu-overlay"></div>
                            
                            <!-- Price Tag -->
                            <div class="price-tag">
                                <span class="price-value">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="menu-content">
                            <h5 class="menu-title">{{ $menu->name }}</h5>
                            
                            <p class="menu-desc">
                                {{ $menu->description }}
                            </p>

                            <!-- View Button -->
                            <a href="{{ route('menus.show', $menu->id) }}" class="menu-link">
                                Lihat Produk
                                <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* Button Style */
.btn-outline-light.text-white {
    border-color: white;
    transition: all 0.3s ease;
}

.btn-outline-light.text-white:hover {
    background-color: #253444;
    border-color: #253444;
    color: white !important;
}

/* Menu Card Professional */
.menu-card-pro {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.menu-card-pro:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    border-color: #3b82f6;
}

/* Image Wrapper */
.menu-img-wrapper {
    position: relative;
    height: 220px;
    background: #f1f5f9;
    overflow: hidden;
}

.menu-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.menu-card-pro:hover .menu-img {
    transform: scale(1.08);
}

.menu-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, transparent 50%, rgba(0, 0, 0, 0.5) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.menu-card-pro:hover .menu-overlay {
    opacity: 1;
}

/* Price Tag */
.price-tag {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: white;
    padding: 8px 14px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 2;
    transition: all 0.3s ease;
}

.menu-card-pro:hover .price-tag {
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

.price-value {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1f2937;
}

/* Content */
.menu-content {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.menu-title {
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

.menu-desc {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

/* Link */
.menu-link {
    display: inline-flex;
    align-items: center;
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.menu-link:hover {
    color: #2563eb;
    gap: 0.5rem;
}

.menu-link i {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.menu-link:hover i {
    transform: translateX(4px);
}

/* Responsive */
@media (max-width: 992px) {
    .menu-img-wrapper {
        height: 200px;
    }
}

@media (max-width: 768px) {
    .menu-img-wrapper {
        height: 180px;
    }
    
    .menu-content {
        padding: 1rem;
    }
    
    .menu-title {
        font-size: 1rem;
    }
    
    .price-value {
        font-size: 0.875rem;
    }
}

@media (max-width: 576px) {
    .menu-card-pro:hover {
        transform: translateY(-3px);
    }
}
</style>

</x-guest-layout>
