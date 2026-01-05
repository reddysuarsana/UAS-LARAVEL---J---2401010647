@extends('template.app')

@section('KONTEN')
<div class="container py-5 d-flex justify-content-center">

    <div class="about-card animate-fade">

        <h2 class="section-title text-center mb-4">
            Hubungi <span>Kami</span>
        </h2>

        <div class="row g-4 mt-3 justify-content-center">

            <div class="col-md-4 animate-up delay-1">
                <div class="contact-box">
                    <h5>Email</h5>
                    <p>staff@app.com</p>
                </div>
            </div>

            <div class="col-md-4 animate-up delay-2">
                <div class="contact-box">
                    <h5>Instagram</h5>
                    <p>@staffapp</p>
                </div>
            </div>

            <div class="col-md-4 animate-up delay-3">
                <div class="contact-box">
                    <h5>Support</h5>
                    <p>Senin – Jumat<br>08.00 – 17.00</p>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection