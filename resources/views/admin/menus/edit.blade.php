@extends('layouts.backend.master')

@section('title', 'Edit Menu — Restawrant')
@section('content')

    @push('create-article-styles')
        <link rel="stylesheet" type="text/css" href="{{ url('cuba/assets/css/vendors/select2.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('cuba/assets/css/vendors/dropzone.css') }}">
    @endpush

    <div>
        <!-- pages title header start-->
        <div class="container-fluid">
            <div class="page-title">
                <div class="card card-absolute mt-5 mt-md-4">
                    <div class="card-header" style="background-color: #0D6DFA;">
                        <h5 class="text-white">Edit Produk </h5>
                    </div>
                    <div class="card-body">
                        <p>
                            Dibawah ini adalah halaman untuk edit produk. <span class="d-none d-md-inline">
                                Produk yang telah kamu edit nantinya muncul di halaman landing page

                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- pages title header end-->
        <!-- main content start-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header" style="background-color: #263646;">
                            <h5 class="text-white">Edit Produk</h5>
                        </div>
                        <div class="card-body add-post">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        <li>
                                            <h4>Ada error nih 😓</h4>
                                        </li>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form class="row" method="POST"
                                action="{{ route('admin.menus.update', $menu->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="col-sm-12">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="name">Nama Produk: <span class="text-danger">*</span></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-notes" width="20"
                                                            height="20" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                                                            <line x1="9" y1="7" x2="15" y2="7"></line>
                                                            <line x1="9" y1="11" x2="15" y2="11"></line>
                                                            <line x1="9" y1="15" x2="13" y2="15"></line>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <input class="form-control" id="name" name="name"
                                                    value="{{ $menu->name }}" type="text" required="">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="name">Harga: <span class="text-danger">*</span></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-tabler icon-tabler-currency-dollar" width="20"
                                                            height="20" viewBox="0 0 24 24" stroke-width="2"
                                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path
                                                                d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2">
                                                            </path>
                                                            <path d="M12 3v3m0 12v3"></path>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <input class="form-control" id="price" name="price"
                                                    value="{{ $menu->price }}" type="number" min="0" required>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group col-md-6">
                                            <label for="stock">Stok: <span class="text-danger">*</span></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                                            class="icon icon-tabler icon-tabler-package" width="20" 
                                                            height="20" viewBox="0 0 24 24" stroke-width="2" 
                                                            stroke="currentColor" fill="none" stroke-linecap="round" 
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"></path>
                                                            <path d="M12 12l8 -4.5"></path>
                                                            <path d="M12 12l0 9"></path>
                                                            <path d="M12 12l-8 -4.5"></path>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <input class="form-control" id="stock" name="stock"
                                                    value="{{ old('stock', $menu->stock) }}" type="number" min="0" required>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="image">Gambar: <span class="text-danger">*</span></label>
                                            {{-- upload foto --}}
                                            <div class="input-group mb-2">
                                                <div class="custom-file">
                                                    <input type="file" name="image" class="custom-file-input" id="image"
                                                        aria-describedby="inputGroupFileAddon01" accept="image/jpeg, image/png, image/jpg, image/gif">
                                                    <label class="custom-file-label" for="inputGroupFile01">
                                                        {{ $menu->image ? basename($menu->image) : 'Pilih file gambar yang akan diupload' }}
                                                    </label>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">
                                                Format file: JPG, JPEG, PNG, GIF (Maks. 2MB)
                                                @if($menu->image)
                                                    <br>Gambar saat ini: <a href="{{ asset('storage/' . $menu->image) }}" target="_blank">{{ basename($menu->image) }}</a>
                                                @endif
                                            </small>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label for="category_id">Kategori: <span class="text-danger">*</span></label>
                                            <div class="mt-1">
                                                <select id="category_id" name="category_id" class="custom-select" required>
                                                    <option value="">Pilih Kategori</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" {{ $menu->categories->contains($category->id) ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="email-wrapper">
                                        <div class="theme-form">
                                            <div class="form-group">
                                                <label>Deskripsi <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="description" id="exampleFormControlTextarea1" maxlength="255" rows="3">
                                                    {{ $menu->description }}
                                                </textarea>
                                            </div>
                                            
                                            <!-- Spesifikasi Produk -->
                                            @include('admin.menus.partials.specifications_form')
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="btn-showcase">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                        <input class="btn btn-light" type="reset" value="Reset">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- main content end-->
    </div>
    <!-- file wrapper for better tabs start-->

    @push('ckeditor-scripts')
        <script src="{{ url('cuba/assets/js/editor/ckeditor/ckeditor.js') }}"></script>
        <script src="{{ url('cuba/assets/js/editor/ckeditor/adapters/jquery.js') }}"></script>
        <script src="{{ url('cuba/assets/js/dropzone/dropzone.js') }}"></script>
        <script src="{{ url('cuba/assets/js/dropzone/dropzone-script.js') }}"></script>
        <script src="{{ url('cuba/assets/js/select2/select2.full.min.js') }}"></script>
        <script src="{{ url('cuba/assets/js/select2/select2-custom.js') }}"></script>
        <script src="{{ url('cuba/assets/js/email-app.js') }}"></script>
        <script src="{{ url('cuba/assets/js/form-validation-custom.js') }}"></script>
        <script src="{{ url('cuba/assets/js/tooltip-init.js') }}"></script>
        <script>
            // Menampilkan nama file yang dipilih
            document.getElementById('image').addEventListener('change', function(e) {
                // Dapatkan nama file
                var fileName = '';
                if (this.files && this.files.length > 1) {
                    fileName = this.files.length + ' file dipilih';
                } else {
                    fileName = this.files[0] ? this.files[0].name : '{{ basename($menu->image) ?? 'Pilih file gambar yang akan diupload' }}';
                }
                
                // Update label
                var label = this.nextElementSibling;
                if (label) {
                    label.textContent = fileName;
                    
                    // Tambahkan class 'selected' untuk styling
                    if (this.files.length > 0) {
                        label.classList.add('selected');
                    } else {
                        label.classList.remove('selected');
                    }
                }
            });
        </script>
        <style>
            /* Style untuk label file yang sudah dipilih */
            .custom-file-label.selected::after {
                content: "✓";
                color: #28a745;
                margin-left: 5px;
            }
        </style>
    @endpush

@endsection
