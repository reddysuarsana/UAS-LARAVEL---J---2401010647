@extends('template.app')
@section('TITLE','Home')

@section('KONTEN')
<div class="hero">
    <div class="hero-card">
        <h1>Staff Management System</h1>
        <p>
            Kelola data staff dengan mudah, cepat, dan modern<br>
            Menggunakan framework Laravel
        </p>

        <div class="hero-actions">
            <a href="{{ route('staff.index') }}" class="btn-primary">Kelola Staff</a>
            <a href="{{ route('about') }}" class="btn-outline">Tentang Aplikasi</a>
        </div>
    </div>
</div>
@endsection