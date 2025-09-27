<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to BookVerse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bs-primary: #34495e;
            --bs-primary-rgb: 52, 73, 94;
            --bs-secondary: #f0f0f0;
            --bs-light: #e6f2e8; /* Soft green background */
            --bs-dark: #2c3e50;
            --bs-info: #5a7d9b;
            --bs-link-color: #34495e;
        }
        
        /* Custom Button Styles */
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        .btn-primary:hover {
            background-color: #2c3e50;
            border-color: #2c3e50;
        }
        .btn-outline-primary {
            border-color: var(--bs-primary);
            color: var(--bs-primary);
        }
        .btn-outline-primary:hover {
            background-color: var(--bs-primary);
            color: white;
        }

        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bs-light);
        }

        .navbar {
            background-color: #fff !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .hero-section {
            background-image: linear-gradient(rgba(52, 73, 94, 0.8), rgba(52, 73, 94, 0.8)), url('https://source.unsplash.com/1600x900/?books,forest,nature');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 8rem 0;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, #34495e, #5a7d9b);
            opacity: 0.8;
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .feature-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            background-color: white;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
        }

        .icon-box {
            color: #5a7d9b;
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }

        .about-section {
            background-color: #fff;
        }
        
        .cta-section {
            background-color: #5a7d9b;
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="bi bi-book-half me-2 text-primary"></i>BookVerse
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary me-2">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container hero-content">
            <h1 class="display-3 fw-bold">Your Personal Library, Digitized</h1>
            <p class="lead mb-5">
                Effortlessly organize, track, and manage your book collection with BookVerse.
            </p>
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 fw-bold shadow-sm">Get Started Now</a>
        </div>
    </header>

    <section id="features" class="container py-5">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="fw-bold display-5">Why Choose BookVerse?</h2>
                <p class="text-muted lead">Discover a new way to enjoy your books.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100 p-4 text-center">
                    <div class="card-body">
                        <i class="bi bi-journal-plus icon-box"></i>
                        <h5 class="card-title fw-bold text-dark">Easy Management</h5>
                        <p class="card-text text-muted">Add, edit, and categorize your books with a simple, intuitive interface.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100 p-4 text-center">
                    <div class="card-body">
                        <i class="bi bi-search-heart icon-box"></i>
                        <h5 class="card-title fw-bold text-dark">Smart Discovery</h5>
                        <p class="card-text text-muted">Find your favorite books instantly with powerful search and filter options.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100 p-4 text-center">
                    <div class="card-body">
                        <i class="bi bi-graph-up-arrow icon-box"></i>
                        <h5 class="card-title fw-bold text-dark">Reading Insights</h5>
                        <p class="card-text text-muted">Track your reading progress and get insights into your reading habits.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section container-fluid py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="{{asset('assets/images/book.jpeg')}}" class="img-fluid rounded-3 shadow-lg" alt="About BookVerse">
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold display-5 text-dark">Crafted for Book Lovers</h2>
                    <p class="lead text-muted">
                        BookVerse is more than just a tool; it's a companion for your literary journey. We believe that managing your book collection should be as enjoyable as reading.
                    </p>
                    <p class="text-muted">
                        Join a community of readers who are passionate about organization and discovery. With BookVerse, your next great read is always just a click away.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section py-5 text-center">
        <div class="container py-4">
            <h3 class="fw-bold">Ready to Dive In?</h3>
            <p class="lead">Start your free account today and bring your library to life.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-bold mt-3 shadow-sm">Sign Up for Free</a>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} BookVerse. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>