<!DOCTYPE html>
<html lang="en" class="bg-dark text-light">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Doodle+Shadow&display=swap" rel="stylesheet">
    <head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Aplikasi Pesanan Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
         body {
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('assets/gambar3.webp') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
                
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: -1;
        }
        nav a {
            color: #f5f5dc;
            font-weight: bold;
            margin-right: 15px;
            text-decoration: none;
        }
        nav a:hover {
            color: #d2b48c;
        }
        .header-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .container {
            padding: 20px;
        }
        .card {
            background-color: #2c2c2c;
            border: none;
            color: #f5f5dc;
        }
        .btn-primary {
            background-color: #6f4e37;
            border: none;
        }
        .btn-primary:hover {
            background-color: #5a3e2b;
        }
        .btn-danger {
            background-color: #a0522d;
            border: none;
        }
        .btn-danger:hover {
            background-color: #7a3a1a;
        }
        input, select, textarea {
            background-color: #3a3a3a;
            border: 1px solid #6f4e37;
            color: #f5f5dc;
        }
        input::placeholder, textarea::placeholder {
            color: #d2b48c;
        }
        label {
            color: #d2b48c;
        }
         .font-graffiti {
            font-family: 'Rubik Doodle Shadow', cursive;
            font-size: 2.5rem;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="bg-dark text-light">
    <div class="overlay"></div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent p-3 mb-4" style="position: relative; z-index: 1;">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">Ethereal App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/menus') }}">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/orders') }}">Pesanan</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
       <h1 class="mb-4 font-graffiti">Selamat Datang Di Ethereal Espresso</h1>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card bg-secondary text-light">
                    <div class="card-body">
                        <h5 class="card-title">Menu</h5>
                        <p class="card-text">Kelola menu makanan dan minuman yang tersedia.</p>
                        <a href="{{ route('menus.index') }}" class="btn btn-primary">Lihat Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card bg-secondary text-light">
                    <div class="card-body">
                        <h5 class="card-title">Pesanan</h5>
                        <p class="card-text">Lihat dan kelola pesanan yang masuk.</p>
                        <a href="{{ route('orders.index') }}" class="btn btn-primary">Lihat Pesanan</a>
                    </div>
                </div>
            </div>
        </div>
        @yield('container')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
