<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forkaqy | Premium Leather Care & Footwear</title>
    <meta name="description"
        content="Discover Forkaqy's premium leather care products and handmade footwear. Expert craftsmanship for your finest leather goods.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <style>
        :root {
            --primary-color: #B31A1A;
            --secondary-color: #1A1A1A;
            --accent-color: #D4AF37;
            --text-light: #FFFFFF;
            --text-dark: #333333;
            --text-gray: #777777;
            --bg-light: #F9F9F9;
            --transition-speed: 0.4s;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* Navigation */
        .navbar {
            background-color: #FFFFFF !important;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            transition: all var(--transition-speed) ease;
        }

        .navbar.scrolled {
            background-color: rgba(255, 255, 255, 0.98) !important;
        }

        .navbar-brand img {
            height: 50px;
            transition: all var(--transition-speed) ease;
        }

        .nav-link {
            color: var(--secondary-color) !important;
            font-weight: 500;
            margin: 0 0.75rem;
            position: relative;
            transition: all var(--transition-speed) ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-color);
            transition: width var(--transition-speed) ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .navbar-toggler {
            border-color: var(--secondary-color) !important;
        }

        .navbar-toggler-icon {
            filter: brightness(0);
        }

        /* Hero Carousel */
        .hero-carousel {
            height: 100vh;
            min-height: 700px;
        }

        .carousel-item {
            height: 100%;
        }

        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }

        .carousel-caption {
            position: absolute;
            top: 30%;
            left: 15%;
            bottom: 25%;
            padding: 2rem 2.5rem;
            max-width: 500px;
            color: #222;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(8px);
            border-left: 5px solid #fff4e7;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            text-align: left;
        }

        .carousel-caption h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            color: var(--primary-color);
        }

        .carousel-caption p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .carousel-caption .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            background-color: #B31A1A;
            color: #fff;
            border: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .carousel-caption .btn:hover {
            background-color: darken(var(--accent-color), 10%);
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem 2rem;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all var(--transition-speed) ease;
        }

        .btn-primary:hover {
            background-color: transparent;
            border-color: var(--text-light);
            transform: translateY(-3px);
        }

        /* Sections */
        .section {
            padding: 6rem 0;
            position: relative;
        }

        .section-title {
            position: relative;
            margin-bottom: 4rem;
            text-align: center;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background: var(--primary-color);
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* About Section */
        .about-section {
            background-color: white;
        }

        /* Products Section */
        .product-card {
            border: none;
            border-radius: 0;
            overflow: hidden;
            margin-bottom: 2rem;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            height: 300px;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-body {
            padding: 1.5rem;
            background: white;
        }

        .product-title {
            font-size: 1rem;
            margin-bottom: 0.75rem;
            color: var(--secondary-color);
        }

        .product-price {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .btn-outline {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            transition: all var(--transition-speed) ease;
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Must Have Item Section */
        .product-card {
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-img-wrapper {
            height: 200px;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 245, 245, 0.05);
        }

        .product-img {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        .product-title {
            font-weight: 700;
            color: #b30000;
        }

        .product-price {
            color: #d00000;
        }

        .owl-nav-custom {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .owl-prev-custom,
        .owl-next-custom {
            background-color: #b30000;
            color: #fff;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease;
        }

        .owl-prev-custom:hover,
        .owl-next-custom:hover {
            background-color: #900000;
        }

        .musthave-carousel .item:nth-child(1) .product-card {
            background-color: #CAF3E5;
        }

        .musthave-carousel .item:nth-child(2) .product-card {
            background-color: #E0EFF6;
        }

        .musthave-carousel .item:nth-child(3) .product-card {
            background-color: #f4ebff;
        }

        .musthave-carousel .item:nth-child(4) .product-card {
            background-color: #fff4e7;
        }

        /* FAQ Section - Enhanced Styling */
        .faq-section {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        .faq-accordion .accordion-item {
            margin-bottom: 15px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid rgba(179, 26, 26, 0.1);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .faq-accordion .accordion-button {
            background-color: white;
            color: var(--secondary-color);
            font-weight: 600;
            padding: 18px 25px;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
        }

        .faq-accordion .accordion-button:not(.collapsed) {
            background-color: var(--primary-color);
            color: white;
            box-shadow: none;
        }

        .faq-accordion .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23B31A1A'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        .faq-accordion .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        .faq-accordion .accordion-body {
            padding: 20px 25px;
            background-color: white;
            border-radius: 0 0 8px 8px;
        }

        /* FAQ Form Styling */
        .faq-form-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            border: none;
            margin-top: 40px;
        }

        .faq-form-card .card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 25px;
            border-bottom: none;
        }

        .faq-form-card .card-body {
            padding: 30px;
        }

        .faq-form-card .form-label {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .faq-form-card .form-control {
            border-radius: 6px;
            padding: 12px 15px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .faq-form-card .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(179, 26, 26, 0.25);
        }

        .btn-forkaqy {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-forkaqy:hover {
            background-color: #8a1414;
            color: white;
            transform: translateY(-2px);
        }

        /* Contact Section */
        .icon-wrapper {
            border-radius: 16px;
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px auto;
        }

        .icon-email {
            background-color: #EEEBFF;
        }

        .icon-phone {
            background-color: #FFFACD;
        }

        .icon-shop {
            background-color: #E0F7FA;
        }

        .contact-icon {
            font-size: 28px;
            color: #BD1D2D;
        }

        .btn-outline-light {
            border: 1px solid white;
            color: white;
            background-color: transparent;
            transition: all 0.3s ease;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 14px;
        }

        .btn-outline-light:hover {
            background-color: white;
            color: #BD1D2D;
            text-decoration: none;
        }

        #contact .container {
            text-align: center;
        }

        #contact .section-title {
            color: white;
            display: inline-block;
            margin-bottom: 1.5rem;
            position: relative;
        }

        #contact .section-title::after {
            content: "";
            display: block;
            width: 60px;
            height: 3px;
            background-color: white;
            margin: 8px auto 0;
            border-radius: 2px;
        }

        /* Footer */
        .footer {
            background-color: white;
            color: var(--secondary-color);
            box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.05);
            padding: 4rem 0 2rem;
        }

        .footer-logo {
            height: 60px;
            margin-bottom: 1.5rem;
        }

        .footer-links h5 {
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .footer-links h5::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: var(--accent-color);
            bottom: 0;
            left: 0;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--secondary-color);
            text-decoration: none;
            transition: all var(--transition-speed) ease;
        }

        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            border-radius: 50%;
            margin-right: 0.75rem;
            transition: all var(--transition-speed) ease;
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }

        .copyright {
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            padding-top: 1.5rem;
            margin-top: 2rem;
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
            transition: all var(--transition-speed) ease;
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        /* Benefit Section */
        .icon-wrapper {
            border-radius: 16px;
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px auto;
        }

        .icon-payment {
            background-color: #EEEBFF;
        }

        .icon-return {
            background-color: #FEEBCB;
        }

        .icon-support {
            background-color: #C3F4F8;
        }

        .benefit-icon {
            font-size: 28px;
            color: #BD1D2D;
        }

        #benefit .container {
            text-align: center;
        }

        #benefit .section-title {
            color: white;
            text-align: center;
            position: relative;
        }

        #benefit .section-title::after {
            content: "";
            display: block;
            width: 60px;
            height: 3px;
            background-color: white;
            margin: 8px auto 0;
            border-radius: 2px;
        }

        /* Category Section */
        .category-section {
            padding-top: 2rem;
            padding-bottom: 1rem;
            background-color: white;
            margin-bottom: 0.5rem;
        }

        .category-section h3 {
            margin-bottom: 1rem !important;
        }

        /* Product Image */
        .product-img {
            height: 250px;
            object-fit: cover;
        }

        /* Product Card */
        .product-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
        }

        .product-item {
            margin-bottom: 1rem !important;
        }

        /* Optional: Hover effect */
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .carousel-caption {
                top: 50%;
                left: 50%;
                bottom: auto;
                transform: translate(-50%, -50%);
                text-align: center;
                padding: 1.5rem;
                max-width: 90%;
            }

            .carousel-caption h3 {
                font-size: 1.6rem;
            }

            .carousel-caption p {
                font-size: 1rem;
            }

            .carousel-caption .btn {
                font-size: 0.95rem;
                padding: 0.6rem 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .carousel-caption {
                padding: 1rem;
            }

            .carousel-caption h3 {
                font-size: 1.4rem;
            }

            .carousel-caption p {
                font-size: 0.95rem;
            }

            .carousel-caption .btn {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.75rem 1rem;
            }

            .hero-carousel {
                height: 80vh;
                min-height: 500px;
            }

            .section {
                padding: 4rem 0;
            }
        }

        @media (max-width: 576px) {
            .hero-carousel {
                height: 70vh;
                min-height: 400px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                @if ($setting && $setting->logo_path)
                    <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Forkaqy Logo">
                @else
                    <img src="{{ asset('images/default-logo.png') }}" alt="Default Logo">
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home" data-analytics="navbar" data-analytics-id="home"
                            onclick="return trackNavbarClick(this, 'home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about" data-analytics="navbar" data-analytics-id="about"
                            onclick="return trackNavbarClick(this, 'about')">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#explore-products" data-analytics="navbar"
                            data-analytics-id="products"
                            onclick="return trackNavbarClick(this, 'products')">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq" data-analytics="navbar" data-analytics-id="faq"
                            onclick="return trackNavbarClick(this, 'faq')">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact" data-analytics="navbar" data-analytics-id="contact"
                            onclick="return trackNavbarClick(this, 'contact')">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel -->
    <section id="home">
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($carousels as $index => $carousel)
                    <div class="carousel-item @if ($index == 0) active @endif">
                        <img src="{{ asset('storage/' . $carousel->image) }}" class="d-block w-100"
                            alt="{{ $carousel->title }}">
                        <div class="carousel-caption">
                            <h3 data-aos="fade-right" data-aos-delay="100">{{ $carousel->title }}</h3>
                            <p data-aos="fade-right" data-aos-delay="200">{{ $carousel->description }}</p>
                            <a href="{{ $carousel->button_link }}" class="btn btn-primary" data-aos="fade-right"
                                data-aos-delay="300" data-analytics="cta"
                                data-analytics-id="hero-cta-{{ $index }}" data-link-type="carousel"
                                onclick="return trackCtaClick(this)">
                                {{ $carousel->button_text }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <!-- About Section -->
    @php
        $about = \App\Models\About::first();
    @endphp

    <section id="about" class="section about-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">About</h2>
            <div class="row align-items-start">
                <!-- Text Section -->
                <div class="col-lg-6 order-lg-1 order-2">
                    <h3 class="mb-4">{{ $about->title ?? '' }}</h3>
                    <p class="text-muted fs-6">
                        {{ $about->lead_paragraph ?? '' }}
                    </p>
                    <p class="text-muted fs-6">{{ $about->paragraph_2 ?? '' }}</p>
                    <p class="text-muted fs-6">{{ $about->paragraph_3 ?? '' }}</p>
                </div>

                <!-- Image Section -->
                <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0 text-center">
                    @if ($about && $about->logo)
                        <img src="{{ asset('storage/' . $about->logo) }}" alt="About Forkaqy"
                            class="img-fluid rounded" style="max-width: 450px; width: 100%;">
                    @else
                        <img src="{{ asset('images/logo.png') }}" alt="About Forkaqy" class="img-fluid rounded"
                            style="max-width: 450px; width: 100%;">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="explore-products" class="py-5">
        <div class="container">
            <h2 class="section-title mb-5 text-center" data-aos="fade-up">Explore by Category</h2>
            <div class="row">
                <!-- Sidebar: Category + Search -->
                <div class="col-md-3">
                    <div class="sticky-top" style="top: 20px;">
                        <!-- Category Filter -->
                        <div class="card mb-4 shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0">
                                <h2 class="mb-0 fw-bold fs-4">Category</h2>
                            </div>
                            <div class="card-body pt-2">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <a href="#"
                                            class="category-filter text-dark text-decoration-none d-block py-1 px-2 rounded bg-light"
                                            data-category="all">
                                            All Categories
                                        </a>
                                    </li>
                                    @foreach ($categories as $category)
                                        <li class="mb-2">
                                            <a href="#"
                                                class="category-filter text-dark text-decoration-none d-block py-1 px-2 rounded"
                                                data-category="{{ $category->id }}">
                                                {{ $category->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Search -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0">
                                <h2 class="mb-0 fw-bold fs-4">Search</h2>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control rounded-start"
                                            placeholder="Search products..." id="productSearch">
                                        <button class="btn btn-outline-secondary rounded-end" type="button">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="col-md-9">
                    <div class="d-flex justify-content-end mb-3">
                        <select id="sortPrice" class="form-select w-auto shadow-sm border-0">
                            <option value="default">Sort by Price</option>
                            <option value="asc">Lowest Price</option>
                            <option value="desc">Highest Price</option>
                        </select>
                    </div>
                    <!-- All Products -->
                    <div class="all-products">
                        <div class="row">
                            @foreach ($categories as $category)
                                @foreach ($category->products as $product)
                                    <div class="col-md-4 mb-4 product-item-all" data-category="{{ $category->id }}"
                                        data-price="{{ $product->price }}">
                                        <div class="product-card h-60 shadow-sm border-0 rounded-3">
                                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.jpg') }}"
                                                class="card-img-top product-img rounded-top"
                                                alt="{{ $product->name }}" data-bs-toggle="modal"
                                                data-bs-target="#productModal-{{ $product->id }}">
                                            <div class="p-3 text-center">
                                                <h5 class="product-title mb-1">{{ $product->name }}</h5>
                                                <p class="product-price text-dark">RP
                                                    {{ number_format($product->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal fade" id="productModal-{{ $product->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div
                                            class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                            <div class="modal-content border-0 rounded-4 shadow-lg">
                                                <div class="modal-header bg-white border-0 px-4 pt-4">
                                                    <h5 class="modal-title fw-semibold text-dark">{{ $product->name }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body px-4 pb-4 pt-0">
                                                    <div class="row g-4 align-items-start">
                                                        <div class="col-md-6">
                                                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.jpg') }}"
                                                                class="img-fluid rounded" alt="{{ $product->name }}">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                                                            <span
                                                                class="badge bg-light text-muted mb-2">{{ $product->category->name }}</span>
                                                            <h4 class="fw-bold text-primary my-3">IDR
                                                                {{ number_format($product->price, 0, ',', '.') }}</h4>
                                                            <p class="text-secondary small">
                                                                {{ $product->description }}</p>
                                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                                @if ($product->shopee_link)
                                                                    <a href="{{ $product->shopee_link }}"
                                                                        target="_blank"
                                                                        class="btn btn-outline-primary rounded-pill px-3"
                                                                        data-analytics="ecommerce"
                                                                        data-analytics-id="shopee-{{ $product->id }}"
                                                                        data-link-type="shopee"
                                                                        onclick="return trackLinkClick(this)">
                                                                        Shopee
                                                                    </a>
                                                                @endif
                                                                @if ($product->tokopedia_link)
                                                                    <a href="{{ $product->tokopedia_link }}"
                                                                        target="_blank"
                                                                        class="btn btn-outline-success rounded-pill px-3"
                                                                        data-analytics="ecommerce"
                                                                        data-analytics-id="tokopedia-{{ $product->id }}"
                                                                        data-link-type="tokopedia"
                                                                        onclick="return trackLinkClick(this)">
                                                                        Tokopedia
                                                                    </a>
                                                                @endif
                                                                @if ($product->tiktok_link)
                                                                    <a href="{{ $product->tiktok_link }}"
                                                                        target="_blank"
                                                                        class="btn btn-outline-dark rounded-pill px-3"
                                                                        data-analytics="ecommerce"
                                                                        data-analytics-id="tiktok-{{ $product->id }}"
                                                                        data-link-type="tiktok"
                                                                        onclick="return trackLinkClick(this)">
                                                                        TikTok
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>

                    <!-- Show More Button -->
                    <div class="text-center mt-4">
                        <button id="showMoreBtn" class="btn btn-outline-dark px-4 py-2 rounded-pill">
                            SHOW MORE <span id="productCount">(0 / 0)</span>
                        </button>
                    </div>

                    <!-- Category View -->
                    @foreach ($categories as $category)
                        @if ($category->products->count() > 0)
                            <div class="category-section" data-category="{{ $category->id }}">
                                <h3 class="fw-bold fs-4">{{ $category->name }}</h3>
                                <div class="row">
                                    @foreach ($category->products as $product)
                                        <div class="col-md-4 mb-4 product-item" data-category="{{ $category->id }}"
                                            data-price="{{ $product->price }}">
                                            <div class="product-card h-60 shadow-sm border-0 rounded-3">
                                                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.jpg') }}"
                                                    class="card-img-top product-img rounded-top"
                                                    alt="{{ $product->name }}" data-bs-toggle="modal"
                                                    data-bs-target="#productModal-{{ $product->id }}">
                                                <div class="p-3 text-center">
                                                    <h5 class="product-title mb-1">{{ $product->name }}</h5>
                                                    <p class="product-price text-dark">RP
                                                        {{ number_format($product->price, 0, ',', '.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Must Have Items Section -->
    <section id="must-have-items" class="section bg-white py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5" style="color:rgb(0, 0, 0);" data-aos="fade-up">Must Have Item
            </h2>
            <div class="position-relative">
                <div class="musthave-carousel owl-carousel owl-theme">
                    @php
                        $bgClasses = ['bg-success-subtle', 'bg-info-subtle', 'bg-primary-subtle', 'bg-warning-subtle'];
                    @endphp
                    @foreach ($featuredProducts as $product)
                        @php
                            $bgClass = $bgClasses[$loop->index % count($bgClasses)];
                        @endphp
                        <div class="item" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                            <!-- Card as modal trigger -->
                            <div class="card product-card border-0 shadow-sm h-100 {{ $bgClass }}"
                                role="button" data-bs-toggle="modal"
                                data-bs-target="#productModal-{{ $product->id }}">
                                <div class="product-img-wrapper">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                            class="card-img-top product-img" alt="{{ $product->name }}">
                                    @else
                                        <img src="{{ asset('images/default-product.jpg') }}"
                                            class="card-img-top product-img" alt="{{ $product->name }}">
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="product-title mb-2 fw-bold fs-6">{{ $product->name }}</h5>
                                        <p class="text-muted small mb-1">
                                            {{ $product->description ?? 'Description not available' }}</p>
                                        <p class="product-price mb-2 text-dark fs-6">IDR
                                            {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Custom Nav Buttons -->
                <div class="owl-nav-custom mt-3">
                    <button class="owl-prev-custom"><i class="fas fa-chevron-left"></i></button>
                    <button class="owl-next-custom"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefit Section -->
    <section id="benefit" class="benefit-section" style="background-color: #BD1D2D; padding: 60px 20px;">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">Benefit for your expediency</h2>
            <div class="row justify-content-center">

                <!-- Payment Method -->
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="benefit-card"
                        style="color: white; text-align: center; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-payment">
                            <i class="fas fa-credit-card benefit-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Payment Method</h3>
                        <p style="font-size: 14px;">We offer flexible payment options, to make easier.</p>
                    </div>
                </div>

                <!-- Return Policy -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="benefit-card"
                        style="color: white; text-align: center; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-return">
                            <i class="fas fa-undo-alt benefit-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Return policy</h3>
                        <p style="font-size: 14px;">You can return a product within 30 days.</p>
                    </div>
                </div>

                <!-- Customer Support -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="benefit-card"
                        style="color: white; text-align: center; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-support">
                            <i class="fas fa-headset benefit-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Customer Support</h3>
                        <p style="font-size: 14px;">Our customer support is 24/7.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="section faq-section">
        <div class="container">
            <h2 class="section-title text-center" data-aos="fade-up">Frequently Asked Questions</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion faq-accordion" id="faqAccordion">
                        @foreach ($faqs as $index => $faq)
                            <div class="accordion-item" data-aos="fade-up"
                                data-aos-delay="{{ ($index + 1) * 100 }}">
                                <h3 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                                        aria-expanded="false" aria-controls="collapse{{ $index }}">
                                        {{ $faq->question }}
                                    </button>
                                </h3>
                                <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading{{ $index }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>{!! nl2br(e($faq->answer)) !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Form for guests to ask questions -->
                    <div class="card faq-form-card mt-5" data-aos="fade-up">
                        <div class="card-header">
                            <h5 class="mb-0">Ask a Question</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('faq.guest-question') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="question" class="form-label">Your Question</label>
                                    <textarea class="form-control" id="question" name="question" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Your Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        required>
                                    <small class="text-muted">We'll notify you when your question is answered</small>
                                </div>
                                <button type="submit" class="btn btn-forkaqy">Submit Question</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section" style="background-color: #BD1D2D; padding: 60px 20px;">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">Contact Us</h2>
            <div class="row justify-content-center">

                <!-- Email -->
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="contact-card text-center" style="color: white; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-email">
                            <i class="fas fa-envelope contact-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Email</h3>
                        <p style="font-size: 14px;">
                            <a href="mailto:{{ $contact->contact_email ?? 'contact@forkaqy.com' }}"
                                style="color: white;">
                                {{ $contact->contact_email ?? 'contact@forkaqy.com' }}
                            </a>
                            <a href="mailto:{{ $contact->contact_email ?? 'contact@forkaqy.com' }}"
                                style="color: white;" data-analytics="email" data-analytics-id="contact-email"
                                data-link-type="email" onclick="return trackLinkClick(this)">
                                {{ $contact->contact_email ?? 'contact@forkaqy.com' }}
                            </a>
                        </p>
                        <p style="font-size: 14px;">
                            <a href="mailto:{{ $contact->order_email ?? 'orders@forkaqy.com' }}"
                                style="color: white;">
                                {{ $contact->order_email ?? 'orders@forkaqy.com' }}
                            </a>
                            <a href="mailto:{{ $contact->order_email ?? 'orders@forkaqy.com' }}"
                                style="color: white;" data-analytics="email" data-analytics-id="order-email"
                                data-link-type="email" onclick="return trackLinkClick(this)">
                                {{ $contact->order_email ?? 'orders@forkaqy.com' }}
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card text-center" style="color: white; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-phone">
                            <i class="fas fa-phone-alt contact-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Phone</h3>
                        <p style="font-size: 14px;">{{ $contact->phone ?? '+62 21 1234 5678' }}</p>
                        <p style="font-size: 14px;">Customer Service:
                            {{ $contact->customer_service_hours ?? '9AM–5PM WIB' }}</p>
                        @if ($contact->whatsapp_group_url ?? false)
                            <div class="mt-3">
                                <a href="{{ $contact->whatsapp_group_url }}" class="btn btn-success" target="_blank"
                                    id="whatsapp-button" data-analytics="social" data-analytics-id="whatsapp-group"
                                    data-link-type="whatsapp" onclick="return trackLinkClick(this)">
                                    <i class="fab fa-whatsapp me-2"></i> Join WhatsApp Group
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- Shop Online -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card text-center" style="color: white; background: none; box-shadow: none;">
                        <div class="icon-wrapper icon-shop">
                            <i class="fas fa-shopping-cart contact-icon"></i>
                        </div>
                        <h3 class="mb-2 fw-bold fs-4">Shop Online</h3>
                        <div class="mt-3">
                            @if ($contact->shopee_url)
                                <a href="{{ $contact->shopee_url }}" class="btn btn-outline-light btn-sm me-2"
                                    data-analytics="ecommerce" data-analytics-id="footer-shopee"
                                    data-link-type="shopee" onclick="return trackLinkClick(this)">
                                    Shopee
                                </a>
                            @endif
                            @if ($contact->tokopedia_url)
                                <a href="{{ $contact->tokopedia_url }}" class="btn btn-outline-light btn-sm me-2"
                                    data-analytics="ecommerce" data-analytics-id="footer-tokopedia"
                                    data-link-type="tokopedia" onclick="return trackLinkClick(this)">
                                    Tokopedia
                                </a>
                            @endif
                            @if ($contact->tiktok_url)
                                <a href="{{ $contact->tiktok_url }}" class="btn btn-outline-light btn-sm"
                                    data-analytics="ecommerce" data-analytics-id="footer-tiktok"
                                    data-link-type="tiktok" onclick="return trackLinkClick(this)">
                                    TikTok Shop
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Forkaqy Logo" class="footer-logo">
                    <p>Preserving the art of fine leather craftsmanship through premium care products and exceptional
                        footwear.</p>
                    <!-- Social Media Links -->
                    <div class="social-links mt-4">
                        <a href="#" data-analytics="social" data-analytics-id="instagram"
                            data-link-type="instagram" onclick="return trackLinkClick(this)">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" data-analytics="social" data-analytics-id="tiktok"
                            data-link-type="tiktok-social" onclick="return trackLinkClick(this)">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="#" data-analytics="social" data-analytics-id="facebook"
                            data-link-type="facebook" onclick="return trackLinkClick(this)">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" data-analytics="social" data-analytics-id="youtube"
                            data-link-type="youtube" onclick="return trackLinkClick(this)">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                        <ul>
                            <li><a href="#home" data-analytics="navigation" data-analytics-id="nav-home"
                                    data-link-type="internal" onclick="return trackLinkClick(this)">
                                    Home
                                </a></li>
                            <li><a href="#about" data-analytics="navigation" data-analytics-id="nav-about"
                                    data-link-type="internal" onclick="return trackLinkClick(this)">
                                    About
                                </a></li>
                            <li><a href="#explore-products" data-analytics="navigation" data-analytics-id="nav-explore-products"
                                    data-link-type="internal" onclick="return trackLinkClick(this)">
                                    Products
                                </a></li>
                            <li><a href="#faq" data-analytics="navigation" data-analytics-id="nav-faq"
                                    data-link-type="internal" onclick="return trackLinkClick(this)">
                                    FAQ
                                </a></li>
                            <li><a href="#contact" data-analytics="navigation" data-analytics-id="nav-contact"
                                    data-link-type="internal" onclick="return trackLinkClick(this)">
                                    Contact
                                </a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="footer-links">
                        <h5>Products</h5>
                        <ul>
                            <li><a href="#">Leather Care Kits</a></li>
                            <li><a href="#">Cleaning Products</a></li>
                            <li><a href="#">Conditioners</a></li>
                            <li><a href="#">Protectants</a></li>
                            <li><a href="#">Accessories</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-links">
                        <h5>Support</h5>
                        <ul>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Shipping Policy</a></li>
                            <li><a href="#">Returns & Warranty</a></li>
                            <li><a href="#">Product Guides</a></li>
                            <li><a href="#">Wholesale Inquiries</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="copyright text-center">
                <p class="mb-0">&copy; 2025 Forkaqy. All rights reserved. | Designed with <i
                        class="fas fa-heart text-danger"></i> by Forkaqy Team</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- Main JavaScript -->
    <script>
        // =============================================
        // INITIALIZATION AND ANIMATIONS
        // =============================================

        // Initialize AOS animation library
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Initialize Owl Carousel
        $(document).ready(function() {
            $('.musthave-carousel').owlCarousel({
                loop: true,
                margin: 16,
                nav: false,
                dots: false,
                responsive: {
                    0: {
                        items: 1.2
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    992: {
                        items: 4
                    }
                }
            });

            $('.owl-prev-custom').click(function() {
                $('.musthave-carousel').trigger('prev.owl.carousel');
            });

            $('.owl-next-custom').click(function() {
                $('.musthave-carousel').trigger('next.owl.carousel');
            });
        });

        // =============================================
        // NAVIGATION AND SCROLL BEHAVIORS
        // =============================================

        // Navbar scroll effect - adds 'scrolled' class when scrolling
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    window.scrollTo({
                        top: targetElement.offsetTop - 70,
                        behavior: 'smooth'
                    });

                    // Close mobile menu if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse.classList.contains('show')) {
                        new bootstrap.Collapse(navbarCollapse).hide();
                    }
                }
            });
        });

        // Back to top button visibility
        const backToTopButton = document.querySelector('.back-to-top');
        window.addEventListener('scroll', function() {
            backToTopButton.classList.toggle('active', window.scrollY > 300);
        });

        // Set active nav link based on scroll position
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', function() {
            let currentSection = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;

                if (window.pageYOffset >= sectionTop - 100) {
                    currentSection = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === `#${currentSection}`);
            });
        });

        // =============================================
        // PRODUCT INTERACTIONS
        // =============================================

        // Product filter and sort functionality
        document.addEventListener('DOMContentLoaded', function() {
            const categoryLinks = document.querySelectorAll('.category-filter');
            const categorySections = document.querySelectorAll('.category-section');
            const allProducts = document.querySelector('.all-products');
            const sortDropdown = document.getElementById('sortPrice');
            const showMoreBtn = document.getElementById('showMoreBtn');
            const productCountText = document.getElementById('productCount');
            const allProductItems = allProducts.querySelectorAll('.product-item-all');

            let visibleCount = 18;
            let totalCount = allProductItems.length;

            function showInitialProducts() {
                allProductItems.forEach((item, index) => {
                    item.style.display = index < visibleCount ? 'block' : 'none';
                });
                updateProductCounter();
                showMoreBtn.style.display = visibleCount < totalCount ? 'inline-block' : 'none';
            }

            function updateProductCounter() {
                const visibleItems = Array.from(allProductItems).filter(item => item.style.display !== 'none')
                    .length;
                productCountText.textContent = `(${visibleItems} / ${totalCount})`;
            }

            showMoreBtn.addEventListener('click', function() {
                visibleCount = totalCount;
                allProductItems.forEach(item => item.style.display = 'block');
                updateProductCounter();
                showMoreBtn.style.display = 'none';
            });

            categoryLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const selectedCategory = this.getAttribute('data-category');

                    categoryLinks.forEach(l => l.classList.remove('bg-light'));
                    this.classList.add('bg-light');

                    if (selectedCategory === 'all') {
                        allProducts.style.display = 'block';
                        categorySections.forEach(section => section.style.display = 'none');
                        showInitialProducts();
                    } else {
                        allProducts.style.display = 'none';
                        categorySections.forEach(section => {
                            section.style.display = section.getAttribute(
                                'data-category') === selectedCategory ? 'block' : 'none';
                        });
                        showMoreBtn.style.display = 'none';
                    }
                });
            });

            sortDropdown.addEventListener('change', function() {
                const order = this.value;
                if (order !== 'asc' && order !== 'desc') return;

                if (allProducts.style.display !== 'none') {
                    sortProducts(allProducts.querySelector('.row'), '.product-item-all', order);
                    showInitialProducts();
                } else {
                    categorySections.forEach(section => {
                        if (section.style.display !== 'none') {
                            sortProducts(section.querySelector('.row'), '.product-item', order);
                        }
                    });
                }
            });

            function sortProducts(container, itemSelector, order) {
                const items = Array.from(container.querySelectorAll(itemSelector));

                items.sort((a, b) => {
                    const priceA = parseInt(a.getAttribute('data-price'));
                    const priceB = parseInt(b.getAttribute('data-price'));
                    return order === 'asc' ? priceA - priceB : priceB - priceA;
                });

                items.forEach(item => container.appendChild(item));
            }

            allProducts.style.display = 'block';
            categorySections.forEach(section => section.style.display = 'none');
            showInitialProducts();
        });

        // =============================================
        // ANALYTICS TRACKING
        // =============================================

        // Unified tracking function
        async function trackEvent(endpoint, data = {}) {
            try {
                const response = await fetch(`/track/${endpoint}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                return await response.json();
            } catch (error) {
                console.error('Tracking error:', error);
                return null;
            }
        }

        // Track initial page view
        document.addEventListener('DOMContentLoaded', function() {
            // Skip if bot/crawler
            if (/bot|crawl|spider|facebookexternalhit|googlebot/i.test(navigator.userAgent)) return;

            trackEvent('page-view', {
                page_url: window.location.pathname,
                referrer: document.referrer
            });
        });

        // Track all analytics-enabled clicks
        document.addEventListener('click', function(e) {
            const clickedElement = e.target.closest('[data-analytics]');
            if (!clickedElement) return;

            const isExternalLink = clickedElement.target === '_blank' ||
                (clickedElement.href.startsWith('http') &&
                    !clickedElement.href.includes(window.location.host));

            const trackingData = {
                element_type: clickedElement.dataset.analytics,
                element_id: clickedElement.dataset.analyticsId || null,
                product_id: clickedElement.dataset.productId || null,
                url: clickedElement.href
            };

            // Special handling for WhatsApp
            if (trackingData.element_type === 'whatsapp') {
                e.preventDefault();
                trackEvent('whatsapp-click', trackingData).then(() => {
                    window.open(clickedElement.href, '_blank');
                });
                return;
            }

            // Handle other external links
            if (isExternalLink) {
                e.preventDefault();
                trackEvent('link-click', trackingData).then(() => {
                    window.open(clickedElement.href, '_blank');
                });
                return;
            }

            // Internal links
            trackEvent('link-click', trackingData);
        });

        // Track product modal views
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(element => {
            element.addEventListener('click', function() {
                const productId = this.getAttribute('data-bs-target').replace('#productModal-', '');
                trackEvent('product-view', {
                    product_id: productId
                });
            });
        });

        // WhatsApp click tracking
        function trackWhatsAppClick(event) {
            event.preventDefault();
            const waLink = event.currentTarget.href;

            fetch('/admin/track/whatsapp-click', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        url: waLink,
                        element_id: 'whatsapp-group'
                    })
                })
                .then(response => {
                    if (response.ok) {
                        window.open(waLink, '_blank');
                    }
                })
                .catch(error => {
                    console.error('Tracking error:', error);
                    window.open(waLink, '_blank');
                });
        }

        // // Attach event listener to all WhatsApp links (option mau di button apa disini, idupin salah satu)
        // document.querySelectorAll('[data-analytics="whatsapp"]').forEach(link => {
        //     link.addEventListener('click', trackWhatsAppClick);
        // });

        function trackWhatsAppClick(element) {
            // Cegah multiple execution
            if (element.dataset.tracked === 'true') return true;
            element.dataset.tracked = 'true';

            // Kirim data tracking via AJAX
            fetch('/track/whatsapp-click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    url: element.href,
                    element_id: element.dataset.analyticsId
                })
            }).catch(error => console.error('Tracking error:', error));

            // Buka link WhatsApp
            window.open(element.href, '_blank');

            // Return false untuk mencegah default behavior
            return false;
        }

        // Hapus form tracking yang tidak perlu dari HTML
        document.querySelector('form#whatsapp-track-form')?.remove();


        // Fungsi tracking navbar click
        function trackNavbarClick(element, menuItem) {
            // Kirim data tracking
            fetch('/track/navbar-click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    menu_item: menuItem
                })
            }).catch(error => console.error('Tracking error:', error));

            // Biarkan navigasi berjalan normal
            return true;
        }

        // Fungsi tracking khusus untuk CTA
        function trackCtaClick(element) {
            // Kirim data tracking
            fetch('/track/link-click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    url: element.href,
                    element_id: element.dataset.analyticsId,
                    link_type: 'carousel-cta',
                    cta_position: element.dataset.analyticsId.split('-').pop() // ambil index carousel
                })
            }).catch(error => console.error('CTA Tracking error:', error));

            // Biarkan link terbuka seperti biasa
            return true;
        }

        // Fungsi universal untuk tracking semua jenis link
        function trackLinkClick(element) {
            const linkData = {
                url: element.href,
                element_id: element.dataset.analyticsId,
                link_type: element.dataset.linkType,
                link_text: element.innerText.trim(),
                product_id: element.dataset.productId || null
            };

            // Kirim data tracking
            fetch('/track/link-click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(linkData)
            }).catch(error => console.error('Link Tracking error:', error));

            // Untuk link eksternal, buka di tab baru
            if (element.target === '_blank' ||
                (element.href.startsWith('http') && !element.href.includes(window.location.host))) {
                window.open(element.href, '_blank');
                return false;
            }

            return true;
        }
    </script>
    <!-- Tambahkan ini sebelum </body> -->
    <form id="whatsapp-track-form" method="POST" action="/track/whatsapp-click" style="display:none;">
        @csrf
        <input type="hidden" name="ip" id="track-wa-url">
        <input type="hidden" name="element_id" id="track-wa-element-id">
    </form>
</body>

</html>
