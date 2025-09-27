<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | BookVerse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f0f2f5;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .hero-banner {
            background-color: #34495e;
            color: white;
            padding: 4rem 0;
            border-radius: 0.75rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-book-half me-2 text-primary"></i>BookVerse
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ url('/dashboard') }}">
                            <i class="bi bi-house me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create">
                            <i class="bi bi-plus-circle me-1"></i> New Book
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="books">
                            <i class="bi bi-book-half me-1"></i> Show Books
                        </a>
                    </li>
                 
                </ul>
                <div class="d-flex align-items-center">
                    <span class="me-3 d-none d-lg-inline text-muted">Hello, {{ $user->name }}</span>
                    <a class="btn btn-outline-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="hero-banner text-center">
            <h1 class="display-5 fw-bold mb-3">Welcome to your Dashboard, {{ $user->name }}!</h1>
            <p class="lead">
                This is your personal space to manage your book collection.
            </p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card p-4 h-100">
                    <h5 class="card-title fw-bold">Your Details</h5>
                    <p class="card-text">
                        **Name:** {{ $user->name }}<br>
                        **Email:** {{ $user->email }}<br>
                        **Member Since:** {{ $user->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card p-4 h-100">
                    <h5 class="card-title fw-bold">Quick Actions</h5>
                    <p class="card-text">
                        Use the buttons below to quickly manage your library.
                    </p>
                    <div class="d-grid gap-2 mt-3">
                        <a href="create" class="btn btn-primary btn-lg"><i class="bi bi-plus-circle me-2"></i> Add a New Book</a>
                        <a href="books" class="btn btn-outline-primary btn-lg"><i class="bi bi-book-half me-2"></i> View Your Books</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>