<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookLibrary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Fond global */
        body {
            background: url('/assets/img/hero1-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: white;
        }

        /* Overlay global pour lisibilité */
        .overlay-global {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: -1;
        }

        /* Navbar */
        .navbar-custom {
            background-color: rgba(0,0,0,0.85);
        }
        .navbar-custom .nav-link {
            color: #f8f9fa;
            font-weight: 500;
            margin-right: 15px;
        }
        .navbar-custom .nav-link:hover {
            color: #0d6efd;
        }
        .navbar-brand {
            color: #0d6efd !important;
            font-weight: bold;
        }

        /* Contenu principal */
        .content-box {
            background: rgba(0,0,0,0.7);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.6);
        }

        /* Footer */
        footer {
            background: rgba(0,0,0,0.85);
        }
    </style>
</head>
<body>
    <!-- Overlay global -->
    <div class="overlay-global"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="/">📚 BookLibrary</a>
            <div class="d-flex">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/books">Books</a>
                <a class="nav-link" href="/manage">Manage Books</a> <!-- 👈 lien ajouté -->

                @auth
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                    <form method="POST" action="/logout" class="d-inline">@csrf
                        <button class="btn btn-link nav-link">Logout</button>
                    </form>
                @else
                    <a class="nav-link" href="/login">Login</a>
                    <a class="nav-link" href="/register">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container mt-5">
        <div class="content-box">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center py-3 mt-5">
        <p>&copy; {{ date('Y') }} BookVault. All rights reserved.</p>
    </footer>
</body>
</html>
