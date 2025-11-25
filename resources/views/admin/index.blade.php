@extends('layouts.backend.master')

@section('title', 'Admin Dashboard — UD Generasi Fiber Glass')
@section('content')

    @push('datatable-styles')
        <link rel="stylesheet" type="text/css" href="{{ url('cuba/assets/css/vendors/scrollable.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('cuba/assets/css/vendors/datatables.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('cuba/assets/css/vendors/datatable-extension.css') }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.3.1/dist/css/splide.min.css">
    @endpush

    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-xl-12 col-12 mt-4">
                <div class="splide"
                    style="box-shadow:rgba(0, 0, 0, 0.05) 0px 0px 4px 0px, rgba(0, 0, 0, 0.1) 0px 4px 24px 0px; border-radius:8px;">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <img src="{{ url('images/splide/admin/announcement-dashboard-images-2.png') }}"
                                    class="d-block w-100" style="border-radius:8px;">
                            </li>
                            <li class="splide__slide">
                                <img src="{{ url('images/splide/admin/announcement-dashboard-images-3.png') }}"
                                    class="d-block w-100" style="border-radius:8px;">
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="alert text-white" style="background-color: #0C6AF3; border-color: #0A56C6;">
                    <h5 class="text-white">Dashboard Ringkasan</h5>
                    <p class="mb-0">Total Kategori: {{ count($categories) }} | Total Produk: {{ count($products) }}</p>
                </div>
            </div>
        </div>

        {{-- Chart --}}
        @push('datatable-scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        @endpush
        
        <div class="row mb-4">
            <div class="col-md-6 col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Statistik Kategori & Produk</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chart-batang" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Perbandingan Jumlah</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chart-pie" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
       
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Data untuk chart
                const categoriesCount = {{ count($categories) }};
                const productsCount = {{ count($products) }};
                
                // Chart Batang (Bar Chart)
                const ctxBar = document.getElementById('chart-batang');
                if (ctxBar) {
                    new Chart(ctxBar, {
                        type: 'bar',
                        data: {
                            labels: ['Kategori', 'Produk'],
                            datasets: [{
                                label: 'Jumlah',
                                data: [categoriesCount, productsCount],
                                backgroundColor: [
                                    'rgba(13, 110, 253, 0.7)',
                                    'rgba(25, 135, 84, 0.7)'
                                ],
                                borderColor: [
                                    'rgba(13, 110, 253, 1)',
                                    'rgba(25, 135, 84, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return `Jumlah: ${context.raw}`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // Chart Pie
                const ctxPie = document.getElementById('chart-pie');
                if (ctxPie) {
                    new Chart(ctxPie, {
                        type: 'pie',
                        data: {
                            labels: ['Kategori', 'Produk'],
                            datasets: [{
                                data: [categoriesCount, productsCount],
                                backgroundColor: [
                                    'rgba(13, 110, 253, 0.7)',
                                    'rgba(25, 135, 84, 0.7)'
                                ],
                                borderColor: [
                                    'rgba(13, 110, 253, 1)',
                                    'rgba(25, 135, 84, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.raw || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = Math.round((value / total) * 100);
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>

    </div>

    </div>

    @push('datatable-scripts')
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        <!-- DataTables -->
        <script src="{{ url('cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.buttons.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/jszip.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/buttons.colVis.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/pdfmake.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/vfs_fonts.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.autoFill.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.select.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/buttons.html5.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/buttons.print.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.responsive.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/responsive.bootstrap4.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.keyTable.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.colReorder.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.fixedHeader.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.rowReorder.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/dataTables.scroller.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/datatable/datatable-extension/custom.js') }}"></script>
        <script src="{{ url('cuba/assets/js/tooltip-init.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.3.1/dist/js/splide.min.js"></script>
        <script>
            new Splide('.splide', {
                autoplay: 'playing',
                rewind: true,
                arrows: false,
                interval: 2000,
            }).mount();
        </script>
    @endpush

@endsection
