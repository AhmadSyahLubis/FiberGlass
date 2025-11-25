<x-guest-layout>
<!-- ------------------------ About Hero Section ------------------------ -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Tentang UD Generasi Fiber Glass</h1>
                <p class="lead mb-4">Menjadi solusi terdepan dalam penyediaan produk fiber glass berkualitas tinggi untuk berbagai kebutuhan konstruksi dan industri.</p>
                <div class="d-flex align-items-center">
                    <div class="me-4">
                        <h3 class="fw-bold mb-0" style="color: #0D6DFA;">10+</h3>
                        <p class="mb-0">Tahun Pengalaman</p>
                    </div>
                    <div class="me-4">
                        <h3 class="fw-bold mb-0" style="color: #0D6DFA;">1000+</h3>
                        <p class="mb-0">Proyek Selesai</p>
                    </div>
                    <div>
                    <h3 class="fw-bold mb-0" style="color: #0D6DFA;">24/7</h3>
                        <p class="mb-0">Layanan Pelanggan</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/banner1.jpg') }}" alt="Tentang Kami" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- ======================== Our Story Section ======================== -->
<section class="py-5 bg-light position-relative overflow-hidden">
  <div class="container py-5">
    <div class="row align-items-center justify-content-between g-5">

      <!-- ===== Gambar (Kiri di Desktop, Atas di Mobile) ===== -->
      <div class="col-lg-6 text-center">
        <div class="image-wrapper position-relative">
          <img src="{{ asset('images/banner2.jpg') }}" 
               alt="Cerita Kami" 
               class="img-fluid rounded-4 shadow-lg w-100 object-fit-cover"
               style="height: 750px; object-position: center 70%;">
          <div class="image-overlay"></div>
        </div>
      </div>

      <!-- ===== Teks Cerita (Kanan di Desktop) ===== -->
      <div class="col-lg-6">
        <h6 class="text-uppercase fw-bold text-primary mb-3" style="letter-spacing: 1px;">Tentang Kami</h6>
        <h2 class="fw-bold mb-4 text-dark">Cerita Kami</h2>
        <p class="text-secondary mb-3 lh-lg">
          UD Generasi Fiber Glass hadir dengan semangat untuk menyediakan produk fiberglass berkualitas tinggi 
          dengan harga kompetitif. Sejak awal berdiri, kami berkomitmen menghadirkan solusi inovatif 
          bagi berbagai kebutuhan konstruksi dan industri di seluruh Indonesia.
        </p>
        <p class="text-secondary lh-lg mb-5">
          Didukung tim berpengalaman dan berdedikasi, kami terus berinovasi untuk menghasilkan produk yang kuat, 
          tahan lama, serta memenuhi kebutuhan pelanggan yang terus berkembang.
        </p>

        <!-- ===== Timeline Section ===== -->
        <div class="journey-timeline">
          <h4 class="fw-bold mb-4 text-dark">Perjalanan Kami</h4>
          <div class="timeline">
            <div class="timeline-item" data-year="2007">
              <div class="timeline-content">
                <h5>Awal Berdiri</h5>
                <p>Dimulai dengan tim kecil, fokus pada kualitas dan kepercayaan pelanggan.</p>
              </div>
            </div>
            <div class="timeline-item" data-year="2014">
              <div class="timeline-content">
                <h5>Ekspansi Pasar</h5>
                <p>Mulai memperluas distribusi dan layanan ke seluruh wilayah Indonesia.</p>
              </div>
            </div>
            <div class="timeline-item" data-year="2020">
              <div class="timeline-content">
                <h5>Inovasi Produk</h5>
                <p>Meluncurkan beragam produk fiberglass dengan desain modern dan fungsional.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <style>
    /* ===== Timeline Styling ===== */
    .journey-timeline {
      position: relative;
      padding-left: 25px;
    }
    .timeline {
      position: relative;
      margin-left: 20px;
    }
    .timeline::before {
      content: '';
      position: absolute;
      left: -15px;
      top: 0;
      bottom: 0;
      width: 3px;
      background: linear-gradient(to bottom, #0D6DFA, #00C851);
      border-radius: 5px;
    }
    .timeline-item {
      position: relative;
      margin-bottom: 35px;
      opacity: 0;
      transform: translateX(-20px);
      transition: all 0.6s ease;
    }
    .timeline-item.visible {
      opacity: 1;
      transform: translateX(0);
    }
    .timeline-item::before {
      content: attr(data-year);
      position: absolute;
      left: -85px;
      top: 0;
      width: 60px;
      text-align: right;
      font-weight: 700;
      color: #0D6DFA;
    }
    .timeline-item::after {
      content: '';
      position: absolute;
      left: -20px;
      top: 8px;
      width: 14px;
      height: 14px;
      background: #0D6DFA;
      border: 3px solid #fff;
      border-radius: 50%;
      box-shadow: 0 0 0 3px rgba(13, 109, 250, 0.2);
    }
    .timeline-content {
      background: #fff;
      border-radius: 12px;
      padding: 18px 22px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }
    .timeline-content:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 16px rgba(13, 109, 250, 0.15);
    }
    .timeline-content h5 {
      color: #0D6DFA;
      font-weight: 600;
      margin-bottom: 6px;
    }
    .timeline-content p {
      margin: 0;
      color: #555;
      font-size: 0.93rem;
      line-height: 1.6;
    }

    /* ===== Image Styling ===== */
    .image-wrapper {
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      max-width: 100%;
      height: 100%;
    }
    .image-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 20px;
      transition: transform 0.6s ease;
    }
    .image-wrapper:hover img {
      transform: scale(1.05);
    }
    .image-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom right, rgba(13,109,250,0.1), rgba(0,200,81,0.1));
      border-radius: 20px;
    }

    /* ===== Responsive Adjustments ===== */
    @media (max-width: 992px) {
      .image-wrapper img {
        height: 400px !important;
      }
      .journey-timeline {
        margin-top: 2rem;
      }
    }
    @media (max-width: 768px) {
      .image-wrapper img {
        height: 300px !important;
      }
      .timeline-item::before {
        left: -60px;
      }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const items = document.querySelectorAll('.timeline-item');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) entry.target.classList.add('visible');
        });
      }, { threshold: 0.2 });
      items.forEach(item => observer.observe(item));
    });
  </script>
</section>


<!-- ======================== Our Values Section ======================== -->
<section class="py-6 position-relative overflow-hidden">
    <!-- Background Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); z-index: -1;">
        <div class="position-absolute" style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(30, 58, 138, 0.05) 0%, rgba(30, 58, 138, 0) 70%); top: -150px; right: -100px;"></div>
        <div class="position-absolute" style="width: 500px; height: 500px; background: radial-gradient(circle, rgba(30, 64, 175, 0.05) 0%, rgba(30, 64, 175, 0) 70%); bottom: -250px; left: -250px;"></div>
    </div>
    
    <div class="container py-5 position-relative">
        <div class="text-center mb-6">
            <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-3">Nilai Inti</span>
            <h2 class="fw-bold display-5 mb-3">Prinsip Dasar Kami</h2>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Landasan yang membedakan kami dalam menghadirkan solusi fiberglass berkualitas tinggi</p>
        </div>
        
        <div class="row g-4">
            <!-- Value 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 bg-white rounded-4 overflow-hidden shadow-hover position-relative" 
                     style="transition: all 0.4s ease; border: 1px solid rgba(30, 64, 175, 0.1) !important;">
                    <div class="card-body p-5">
                        <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-4 d-inline-flex" 
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-medal fa-2x m-auto"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Kualitas Tanpa Kompromi</h4>
                        <p class="text-muted mb-0">Setiap produk melewati proses kontrol kualitas ketat dengan material pilihan untuk memastikan ketahanan dan keunggulan.</p>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #3b82f6, #1d4ed8);"></div>
                </div>
            </div>
            
            <!-- Value 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 bg-white rounded-4 overflow-hidden shadow-hover position-relative" 
                     style="transition: all 0.4s ease; border: 1px solid rgba(30, 64, 175, 0.1) !important;">
                    <div class="card-body p-5">
                        <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-4 d-inline-flex" 
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-handshake fa-2x m-auto"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Pelayanan Pelanggan Unggul</h4>
                        <p class="text-muted mb-0">Tim profesional kami siap memberikan solusi terbaik dan dukungan penuh untuk memenuhi kebutuhan spesifik Anda.</p>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #3b82f6, #1d4ed8);"></div>
                </div>
            </div>
            
            <!-- Value 3 -->
            <div class="col-lg-4 col-md-6 mx-auto">
                <div class="card h-100 border-0 bg-white rounded-4 overflow-hidden shadow-hover position-relative" 
                     style="transition: all 0.4s ease; border: 1px solid rgba(30, 64, 175, 0.1) !important;">
                    <div class="card-body p-5">
                        <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-4 d-inline-flex" 
                             style="width: 70px; height: 70px;">
                            <i class="fas fa-lightbulb fa-2x m-auto"></i>
                        </div>
                        <h4 class="h5 fw-bold mb-3">Inovasi Berkelanjutan</h4>
                        <p class="text-muted mb-0">Terus mengembangkan teknologi dan desain untuk memberikan solusi fiberglass yang lebih baik dan efisien.</p>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #3b82f6, #1d4ed8);"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Custom Styles for Values Section */
.shadow-hover {
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.shadow-hover:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
}

.icon-wrapper {
    transition: all 0.3s ease;
}


.card:hover .text-primary {
    color: #1d4ed8 !important;
}

.rounded-4 {
    border-radius: 1rem !important;
}
</style>

<!-- ------------------------ CTA Section ------------------------ -->
<section class="py-5 text-white" style="background-color: #253544;">
    <div class="container py-5 text-center">
        <h2 class="fw-bold mb-4">Tertarik Bekerja Sama dengan Kami?</h2>
        <p class="lead mb-5">Kami siap memberikan solusi terbaik untuk kebutuhan fiber glass Anda. Hubungi kami sekarang untuk konsultasi gratis.</p>
        <a href="https://wa.me/6281370217347" class="btn btn-light btn-lg px-5 py-3 fw-bold">
            <i class="fab fa-whatsapp me-2"></i> Hubungi Kami Sekarang
        </a>
    </div>
</section>

</x-guest-layout>
