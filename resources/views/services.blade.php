@extends('template.app')

@section('KONTEN')
<div class="container py-5 d-flex justify-content-center">

    <div class="about-card animate-fade">

        <h2 class="section-title text-center mb-4">
            Layanan <span>Kami</span>
        </h2>

        <div class="row g-4 mt-3">

            <div class="col-md-4 animate-up delay-1">
                <div class="service-box">
                    <h5>Manajemen Data Staff</h5>
                    <p>
                        Mengelola data staff secara terstruktur, rapi, dan mudah diakses.
                    </p>
                </div>
            </div>

            <div class="col-md-4 animate-up delay-2">
                <div class="service-box">
                    <h5>CRUD Database</h5>
                    <p>
                        Mendukung tambah, ubah, hapus, dan lihat data berbasis database.
                    </p>
                </div>
            </div>

            <div class="col-md-4 animate-up delay-3">
                <div class="service-box">
                    <h5>UI Modern & Responsive</h5>
                    <p>
                        Tampilan bersih, modern, dan responsif di semua device.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection