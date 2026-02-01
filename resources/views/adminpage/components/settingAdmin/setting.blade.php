{{-- @dd($produks) --}}
@extends('adminpage.layouts.main')
@section('container')
    @if (session('success'))
        <div class="alert alert-success mb-3 col-lg-12 text-center" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Setting Carousel</h6>
        </div>
        <div class="card-body">
            <div class="input-group mt-3">
                <form action="/setting" method="post" enctype="multipart/form-data" class="col-md-12">
                    @csrf
                    <div class="mb-3">
                        @if (!isset($setting->gambar_1))
                            <img class="mt-5 mb-3 imgPreview" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_1) }}">
                        @endif
                        <img class="imgPreview img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_1" class="form-control" id="imageFile" onchange="tampilImage()">
                    </div>

                    <div class="mb-3">
                        @if (!isset($setting->gambar_2))
                            <img class="mt-5 mb-3 imgPreview1" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview1" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_2) }}">
                        @endif
                        <img class="imgPreview1 img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_2" class="form-control" id="imageFile1"
                            onchange="tampilImage1()">
                    </div>

                    <div class="mb-3">
                        @if (!isset($setting->gambar_3))
                            <img class="mt-5 mb-3 imgPreview2" width="250px"
                                src="{{ asset('assets/img/hero/hero-1.jpg') }}">
                        @else
                            <img class="mt-5 mb-3 imgPreview2" width="250px"
                                src="{{ asset('storage/' . $setting->gambar_3) }}">
                        @endif
                        <img class="imgPreview2 img-fluid col-sm-5 d-block mb-3" width="250">
                        <input type="file" name="gambar_3" class="form-control" id="imageFile2"
                            onchange="tampilImage2()">
                    </div>
                    <div class="">
                        <button type="submit" class="btn btn-success mt-5">Ubah</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Map Settings Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Setting Lokasi Peta</h6>
        </div>
        <div class="card-body">
            <div class="input-group mt-3">
                <form action="/setting" method="post" enctype="multipart/form-data" class="col-md-12">
                    @csrf
                    <div class="mb-3">
                        <label for="map_address" class="form-label">Alamat Perusahaan</label>
                        <textarea class="form-control" id="map_address" name="map_address" rows="3"
                            placeholder="Masukkan alamat lengkap perusahaan...">{{ $setting->map_address ?? '' }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="map_latitude" class="form-label">Latitude</label>
                            <input type="text" class="form-control" id="map_latitude" name="map_latitude"
                                placeholder="Contoh: -6.2088" value="{{ $setting->map_latitude ?? '' }}">
                            <small class="form-text text-muted">Gunakan Google Maps untuk mendapatkan koordinat</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="map_longitude" class="form-label">Longitude</label>
                            <input type="text" class="form-control" id="map_longitude" name="map_longitude"
                                placeholder="Contoh: 106.8456" value="{{ $setting->map_longitude ?? '' }}">
                            <small class="form-text text-muted">Gunakan Google Maps untuk mendapatkan koordinat</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preview Peta</label>
                        <div id="map-preview" style="height: 300px; width: 100%;"></div>
                    </div>

                    <div class="">
                        <button type="submit" class="btn btn-success mt-3">Simpan Lokasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        function tampilImage() {
            const image = document.querySelector('#imageFile');
            const imgPreview = document.querySelector('.imgPreview');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        function tampilImage1() {
            const image = document.querySelector('#imageFile1');
            const imgPreview = document.querySelector('.imgPreview1');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        function tampilImage2() {
            const image = document.querySelector('#imageFile2');
            const imgPreview = document.querySelector('.imgPreview2');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }

        // Initialize Leaflet Map
        var map = L.map('map-preview').setView([-6.2088, 106.8456], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var marker = L.marker([-6.2088, 106.8456]).addTo(map);

        // Update map when coordinates change
        function updateMap() {
            var lat = document.getElementById('map_latitude').value;
            var lng = document.getElementById('map_longitude').value;

            if (lat && lng) {
                var newLatLng = new L.LatLng(lat, lng);
                map.setView(newLatLng, 13);
                marker.setLatLng(newLatLng);
            }
        }

        document.getElementById('map_latitude').addEventListener('input', updateMap);
        document.getElementById('map_longitude').addEventListener('input', updateMap);

        // Set initial map position if coordinates exist
        @if(isset($setting->map_latitude) && isset($setting->map_longitude))
            var initialLat = {{ $setting->map_latitude }};
            var initialLng = {{ $setting->map_longitude }};
            if (initialLat && initialLng) {
                var initialLatLng = new L.LatLng(initialLat, initialLng);
                map.setView(initialLatLng, 13);
                marker.setLatLng(initialLatLng);
            }
        @endif
    </script>
@endsection
