<x-guest-layout>

    <!-- ------------------------ Category Hero Section ------------------------ -->
<section>
    <div class="container">
    <div class="mt-4 mt-md-0 mb-3 bg-primary text-white rounded-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 p-5 my-auto align-center">
                <h1 class="display-5 fw-bold">Kategori Produk Kami</h1>
                <p class="col-md-10">
                    Temukan berbagai kategori produk fiberglass unggulan untuk kebutuhan industri, rumah tangga, hingga proyek konstruksi Anda.
                </p>
                <button class="btn btn-outline-light text-white px-4 fw-bold" type="button">
                    Lihat semua &nbsp; <i class="fas fa-arrow-down"></i>
                </button>
            </div>
            <div class="col-md-4 my-auto p-0">
                <img src="{{ url('images/landing-page/Kategori2.png') }}"
                    class="img-fluid img-jumbotron d-none d-md-block" alt="Kategori Produk" />
            </div>
        </div>
    </div>
</div>
    </div>
</section>

   <!-- ------------------------ Category Card Section ------------------------ -->
<section class="py-5" style="background-color: #fff;">
    <div class="container">
        <div class="row g-4">
            @foreach ($categories as $category)
                <div class="col-md-6 col-lg-3">
                    <div class="category-card-pro">
                        <!-- Image Container -->
                        <div class="category-img-wrapper">
                            <img src="{{ Storage::url($category->image) }}"
                                class="category-img-pro"
                                alt="{{ $category->name }}" />
                            <div class="category-overlay"></div>
                        </div>

                        <!-- Card Body -->
                        <div class="category-content-pro">
                            <h5 class="category-title-pro">{{ $category->name }}</h5>
                            
                            <p class="category-desc-pro">
                                {{ $category->description }}
                            </p>

                            <a href="{{ route('categories.show', $category->id) }}" 
                               class="category-link-pro">
                                Selengkapnya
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
/* Category Card Professional */
.category-card-pro {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    height: 100%;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.category-card-pro:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border-color: #3b82f6;
}

/* Image Wrapper */
.category-img-wrapper {
    position: relative;
    height: 200px;
    background: #f1f5f9;
    overflow: hidden;
}

.category-img-pro {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.category-card-pro:hover .category-img-pro {
    transform: scale(1.08);
}

.category-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, transparent 60%, rgba(0, 0, 0, 0.4) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.category-card-pro:hover .category-overlay {
    opacity: 1;
}

/* Content */
.category-content-pro {
    padding: 1.5rem;
}

.category-title-pro {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.category-desc-pro {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.25rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8em;
}

/* Link Button */
.category-link-pro {
    display: inline-flex;
    align-items: center;
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.category-link-pro:hover {
    color: #2563eb;
    gap: 0.375rem;
}

.category-link-pro i {
    font-size: 0.75rem;
    transition: transform 0.2s ease;
}

.category-link-pro:hover i {
    transform: translateX(3px);
}

/* Responsive */
@media (max-width: 768px) {
    .category-img-wrapper {
        height: 180px;
    }
    
    .category-content-pro {
        padding: 1.25rem;
    }
}
</style>
</x-guest-layout>
