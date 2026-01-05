<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>@yield('TITLE')</title>
    <style>
    :root {
        /* PRIMARY THEME */
        --orange: #ff7a18;
        --orange-light: #ff9f43;

        /* BASE */
        --navy: #20a8bd;
        --navy-soft: #76e4f5;

        /* NEUTRAL */
        --white: #ffffff;
        --gray-bg: #f1f5f9;
        --text-dark: #1f2937;

        /* EFFECT */
        --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #f97316;
        border-color: #f97316;
    }

    .text-orange {
        color: #f97316;
    }

    .btn-orange {
        background-color: #f97316;
        color: white;
    }

    .btn-orange:hover {
        background-color: #ea580c;
    }

    .table-orange {
        background-color: #f97316;
        color: white;
    }

    .btn-primary {
        background-color: #f97316;
        border-color: #f97316;
    }

    .btn-primary:hover {
        background-color: #ea580c;
        border-color: #ea580c;
    }

    .table thead {
        background-color: #f97316;
        color: white;
    }

    .table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .table {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        overflow: hidden;
    }

    .btn-orange {
        background-color: #f97316;
        border-color: #f97316;
        color: #fff;
    }

    .btn-orange:hover {
        background-color: #ea580c;
        border-color: #ea580c;
    }

    .form-control:focus {
        border-color: #f97316;
        box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .25);
    }

    .judul-orange {
        color: #f97316;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .card-orange {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        max-width: 600px;
    }

    .btn-orange {
        background-color: #f97316;
        border-color: #f97316;
        color: #fff;
    }

    .btn-orange:hover {
        background-color: #ea580c;
        border-color: #ea580c;
    }

    .form-control:focus {
        border-color: #f97316;
        box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .25);
    }

    .navbar-orange {
        background-color: #f97316;
    }

    .navbar-orange .nav-link:hover {
        text-decoration: underline;
    }

    body {
        background-color: #f8f9fa;
    }

    .table-orange {
        background-color: #f97316;
    }

    .table th {
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
    }

    .navbar-orange {
        background: linear-gradient(90deg, #f97316, #fb923c);
    }

    .navbar .nav-link.active {
        border-bottom: 2px solid #fff;
    }

    .brand-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        background-color: #fff;
        border-radius: 50%;
        margin-right: 8px;
    }

    /* =========================
   TABLE STYLE
========================= */
    .table {
        border-collapse: separate;
        border-spacing: 0 12px;
    }

    .table tbody tr {
        background: #fff;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
        border-radius: 12px;
        transition: .3s;
    }

    .table tbody tr:hover {
        transform: scale(1.01);
    }

    /* =========================
   TABLE HEADER
========================= */
    .table-head th {
        background: linear-gradient(90deg, #f97316, #fb923c);
        color: white;
        border: none;
    }

    /* =========================
   AKSI BUTTON
========================= */
    .aksi-wrapper {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn-edit {
        background: #facc15;
        border-radius: 8px;
        padding: 6px 14px;
        border: none;
    }

    .btn-detail {
        background: #22d3ee;
        color: white;
        border-radius: 8px;
        padding: 6px 14px;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
        border-radius: 8px;
        padding: 6px 14px;
        border: none;
    }

    .aksi-wrapper .btn:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .custom-navbar {
        background: linear-gradient(90deg, #f97316, #fb923c);
        padding: 14px 0;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .brand {
        color: white;
        font-weight: bold;
        font-size: 20px;
    }

    .nav-menu {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav-menu a {
        color: white;
        text-decoration: none;
        font-weight: 500;
    }

    .nav-menu a.active {
        border-bottom: 2px solid white;
    }

    .btn-add {
        background: white;
        color: #f97316 !important;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: bold;
    }

    .modal-content {
        border-radius: 16px;
    }

    .modal-body p {
        font-size: 15px;
        margin-bottom: 10px;
    }

    <style>

    /* ===== MODAL BASE ===== */
    .modal-content {
        border-radius: 18px;
        border: none;
        box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
        overflow: hidden;
        animation: modalFade .4s ease;
    }

    /* ===== HEADER ===== */
    .modal-header {
        background: linear-gradient(135deg, #ff7a18, #ff9f43);
        color: #fff;
        border-bottom: none;
        padding: 16px 20px;
    }

    .modal-title {
        font-weight: 600;
        font-size: 18px;
    }

    /* tombol close */
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    /* ===== BODY ===== */
    .modal-body {
        padding: 20px;
        background: #fafafa;
    }

    .modal-body p {
        background: #fff;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 12px;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .05);
        display: flex;
        justify-content: space-between;
    }

    .modal-body strong {
        color: #ff7a18;
    }

    /* ===== FOOTER ===== */
    .modal-footer {
        border-top: none;
        padding: 15px 20px;
        background: #fafafa;
    }

    .modal-footer .btn {
        border-radius: 10px;
        padding: 8px 18px;
    }

    /* ===== ANIMATION ===== */
    @keyframes modalFade {
        from {
            transform: translateY(-20px) scale(.95);
            opacity: 0;
        }

        to {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .modal-body p:hover {
        transform: scale(1.02);
        transition: .2s;
    }

    /* ===== FORM LAYOUT ===== */
    .form-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .form-card {
        width: 100%;
        max-width: 520px;
        background: #fff;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
        animation: fadeUp .4s ease;
    }

    /* ===== TITLE ===== */
    .form-title {
        text-align: center;
        font-weight: 600;
        color: #ff7a18;
        margin-bottom: 25px;
    }

    /* ===== INPUT ===== */
    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 14px;
        border: 1px solid #ddd;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #ff7a18;
        box-shadow: 0 0 0 3px rgba(255, 122, 24, .2);
    }

    /* ===== BUTTON ===== */
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-orange {
        background: linear-gradient(135deg, #ff7a18, #ff9f43);
        color: #fff;
        border-radius: 10px;
        padding: 8px 20px;
        border: none;
    }

    .btn-orange:hover {
        opacity: .9;
    }

    /* ===== ANIMATION ===== */
    @keyframes fadeUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: #f4f6f8;
    }

    .navbar {
        background: linear-gradient(90deg, #ff7a00, #ff9a3c);
        padding: 15px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-brand {
        font-size: 22px;
        font-weight: bold;
        color: white;
    }

    .nav-menu {
        list-style: none;
        display: flex;
        gap: 25px;
        margin: 0;
    }

    .nav-menu li a {
        text-decoration: none;
        color: white;
        font-weight: 500;
        transition: 0.3s;
    }

    .nav-menu li a:hover {
        opacity: 0.8;
        border-bottom: 2px solid white;
    }

    .hero {
        height: 80vh;
        background: linear-gradient(120deg, #ff7a00, #ffb347);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
    }

    .hero h1 {
        font-size: 42px;
        margin-bottom: 10px;
    }

    .hero p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .btn-hero {
        background: white;
        color: #ff7a00;
        padding: 12px 30px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
    }

    /* RESET */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    /* NAVBAR */
    .navbar {
        background: linear-gradient(135deg, #ff7a18, #ff9f1c);
        padding: 16px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-left {
        font-size: 22px;
        font-weight: bold;
        color: white;
    }

    .nav-right a {
        margin-left: 25px;
        text-decoration: none;
        color: white;
        font-weight: 500;
        position: relative;
    }

    .nav-right a::after {
        content: '';
        position: absolute;
        width: 0%;
        height: 2px;
        bottom: -5px;
        left: 0;
        background: white;
        transition: 0.3s;
    }

    .nav-right a:hover::after {
        width: 100%;
    }

    /* HERO SECTION */
    .hero {
        min-height: calc(100vh - 70px);
        background: linear-gradient(rgba(255, 122, 24, 0.85),
                rgba(255, 159, 28, 0.85)),
            url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
    }

    .hero-content {
        max-width: 700px;
        animation: fadeUp 1s ease;
    }

    .hero h1 {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .hero p {
        font-size: 18px;
        line-height: 1.6;
        opacity: 0.95;
    }

    /* BUTTON */
    .hero-actions {
        margin-top: 30px;
    }

    .btn-primary {
        background: white;
        color: #ff7a18;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        margin-right: 10px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: #f1f1f1;
    }

    .btn-outline {
        border: 2px solid white;
        color: white;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-outline:hover {
        background: white;
        color: #ff7a18;
    }

    /* ANIMATION */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* HERO BACKGROUND */
    .hero {
        min-height: calc(100vh - 70px);
        background: linear-gradient(rgba(255, 122, 24, 0.85),
                rgba(255, 159, 28, 0.85)),
            url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }

    /* CARD CONTAINER */
    .hero-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 50px 60px;
        max-width: 720px;
        width: 100%;
        text-align: center;
        color: white;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        animation: fadeUp 0.8s ease;
    }

    /* TEXT */
    .hero-card h1 {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .hero-card p {
        font-size: 17px;
        line-height: 1.6;
        opacity: 0.95;
    }

    /* BUTTON */
    .hero-actions {
        margin-top: 30px;
    }

    .btn-primary {
        background: white;
        color: #ff7a18;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        margin-right: 10px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }

    .btn-outline {
        border: 2px solid white;
        color: white;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-outline:hover {
        background: white;
        color: #ff7a18;
    }

    /* ANIMATION */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    body {
        background: var(--gray-bg);
        color: var(--text-dark);
        font-family: 'Segoe UI', sans-serif;
    }

    /* NAVBAR */
    .navbar {
        background: var(--navy);
        padding: 16px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-left {
        color: var(--white);
        font-size: 22px;
        font-weight: bold;
    }

    .nav-right a {
        color: var(--white);
        margin-left: 25px;
        text-decoration: none;
        position: relative;
    }

    .nav-right a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        background: var(--orange);
        bottom: -5px;
        left: 0;
        transition: .3s;
    }

    .nav-right a:hover::after {
        width: 100%;
    }

    .btn-primary {
        background: var(--orange);
        color: white;
        padding: 10px 26px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .btn-primary:hover {
        background: var(--orange-light);
        transform: translateY(-2px);
    }

    .btn-outline {
        border: 2px solid var(--orange);
        color: var(--orange);
        padding: 10px 26px;
        border-radius: 30px;
        text-decoration: none;
        transition: .3s;
    }

    .btn-outline:hover {
        background: var(--orange);
        color: white;
    }

    .hero {
        min-height: calc(100vh - 70px);
        background: linear-gradient(rgba(15, 23, 42, 0.85),
                rgba(15, 23, 42, 0.85)),
            url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d');
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .hero-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 50px;
        max-width: 720px;
        color: white;
        text-align: center;
        box-shadow: var(--shadow);
    }

    .table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .table thead {
        background: var(--navy);
        color: white;
    }

    .table th,
    .table td {
        padding: 14px;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #fff7ed;
    }

    /* Background halaman (dipakai semua page non-home) */
    .page-bg {
        min-height: calc(100vh - 70px);
        background: linear-gradient(135deg,
                #0f4c5c,
                #163f4a);
    }

    /* Card utama */
    .about-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 24px;
        padding: 50px;
        max-width: 900px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    }

    /* Judul */
    .about-title {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #0f4c5c;
    }

    /* Deskripsi */
    .about-desc {
        font-size: 18px;
        color: #444;
        margin-bottom: 40px;
    }

    /* Feature grid */
    .about-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .feature-item {
        background: #f7f9fa;
        border-radius: 18px;
        padding: 25px;
        transition: .3s;
    }

    .feature-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .feature-item h4 {
        color: #1fa6b8;
        margin-bottom: 10px;
    }

    .about-card {
        background: #fff;
        padding: 40px;
        border-radius: 14px;
        border-left: 6px solid #ff7a18;
        /* ORANGE AKSEN */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .about-card h2 {
        font-weight: 700;
        margin-bottom: 15px;
    }

    .about-item {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        height: 100%;
    }

    .about-item h5 {
        font-weight: 600;
        margin-bottom: 8px;
        color: #ff7a18;
    }

    .about-item p {
        color: #555;
        margin: 0;
    }

    /* ===== ANIMATION ===== */
    .animate-fade {
        animation: fadeIn 0.8s ease forwards;
    }

    .animate-up {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUp 0.6s ease forwards;
    }

    .delay-1 {
        animation-delay: 0.2s;
    }

    .delay-2 {
        animation-delay: 0.35s;
    }

    .delay-3 {
        animation-delay: 0.5s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .about-item:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }

    .about-card {
        width: 100%;
        max-width: 1000px;
        /* bikin lebih gede */
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        position: relative;
    }

    /* list / garis orange di kiri */
    .about-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 6px;
        height: 100%;
        background: #ff7a18;
        border-radius: 16px 0 0 16px;
    }

    .about-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        transition: 0.3s;
    }

    .about-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
    }

    .services-card {
        width: 100%;
        max-width: 1000px;
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        position: relative;
    }

    /* garis orange kiri */
    .services-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 6px;
        height: 100%;
        background: #ff7a18;
        border-radius: 16px 0 0 16px;
    }

    .service-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
        transition: 0.3s;
    }

    .service-item h5 {
        margin-bottom: 10px;
    }

    .service-item:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-weight: 700;
    }

    .section-title span {
        color: #ff7a18;
    }

    /* box service */
    .service-box {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 24px;
        height: 100%;
        border-left: 5px solid #ff7a18;
        transition: 0.3s ease;
    }

    .service-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.08);
    }

    .contact-box {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 26px;
        height: 100%;
        border-left: 5px solid #ff7a18;
        transition: 0.3s ease;
        text-align: center;
    }

    .contact-box h5 {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .contact-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.08);
    }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand">StaffApp</div>

        <ul class="nav-menu">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('staff.index') }}">Staff</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="py-4">
        @yield('KONTEN')
    </div>


    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            let form = this.closest('form');

            Swal.fire({
                title: 'Yakin bro?',
                text: 'Data staff akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        })
    });
    document.querySelectorAll('.btn-detail-staff').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('dNama').innerText = this.dataset.nama;
            document.getElementById('dAlamat').innerText = this.dataset.alamat;
            document.getElementById('dKota').innerText = this.dataset.kota;
            document.getElementById('dTelp').innerText = this.dataset.telp;

            let modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();
        });
    });
    </script>

</body>

</html>