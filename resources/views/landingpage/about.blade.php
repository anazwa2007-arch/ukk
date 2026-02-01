@extends('landingpage.layouts.main')
@section('container')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="breadcrumb__text">
                        <h2>Tentang Kami</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- About Section Begin -->
    <section class="about spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="about__video set-bg" data-setbg="{{ asset('assets/img/about-video.jpg') }}"
                        class="img-fluid rounded-3">

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="about__text">
                        <div class="section-title">
                            <span>Tentang Tas</span>
                            <h2></h2>
                        </div>
                        <p>Tas ransel multifungsi ini bisa jadi teman setia kamu di berbagai aktivitas.


                        </p>
                        <p>Selain bisa dipakai sebagai ransel, kamu juga bisa mengubahnya menjadi tas selempang atau jinjing
                            dengan menyesuaikan tali. Tas ini juga dilengkapi banyak kantong dan kompartemen untuk menyimpan
                            barang-barang. Tunggu apa lagi? Segera pesan tas ransel multifungsi ini sekarang juga!


                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <img src="{{ asset('assets/img/breakfast.jpg') }}" alt="" class="img-fluid rounded-3">
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->

    <!-- Map Section Begin -->
    @if(isset($setting->map_latitude) && isset($setting->map_longitude))
    <section class="map-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span>Lokasi Kami</span>
                        <h2>Temukan Kami di Peta</h2>
                    </div>
                    @if(isset($setting->map_address))
                        <div class="map-address mb-4">
                            <h5>Alamat Perusahaan:</h5>
                            <p>{{ $setting->map_address }}</p>
                        </div>
                    @endif
                    <div id="about-map" style="height: 400px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Map Section End -->
    @endif

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        @if(isset($setting->map_latitude) && isset($setting->map_longitude))
            var map = L.map('about-map').setView([{{ $setting->map_latitude }}, {{ $setting->map_longitude }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            var marker = L.marker([{{ $setting->map_latitude }}, {{ $setting->map_longitude }}]).addTo(map);
            marker.bindPopup('<b>{{ $setting->map_address ?? 'Lokasi Perusahaan' }}</b>').openPopup();
        @endif
    </script>
@endsection
