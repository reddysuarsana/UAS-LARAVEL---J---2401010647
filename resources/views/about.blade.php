@extends('template.app')

@section('KONTEN')
<div class="container py-5 d-flex justify-content-center">

    <div class="about-card animate-fade">

        <h2 class="text-center mb-3">Tentang Website</h2>

        <p class="text-center text-muted fs-5 mb-4">
            Website ini dibuat untuk mengelola data staff secara efisien
            menggunakan framework Laravel dan database MySQL.
        </p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="about-item animate-up delay-1">
                    <h5>Efisien</h5>
                    <p>Pengelolaan data staff lebih cepat dan rapi.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-item animate-up delay-2">
                    <h5>Laravel</h5>
                    <p>Dibangun dengan konsep MVC modern.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-item animate-up delay-3">
                    <h5>Database</h5>
                    <p>Data tersimpan aman di MySQL.</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection