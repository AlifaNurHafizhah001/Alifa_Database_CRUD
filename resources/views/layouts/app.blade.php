<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MOSSDOOM'S CRUD</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f3ea;
            font-family: "Poppins", sans-serif;
            color: #3a2d22;
        }

        h2, h3, h4 {
            font-family: "Playfair Display", serif;
            font-weight: 700;
            color: #3a2d22;
        }

        .navbar-custom {
            background: #faf3e5;
            padding: 18px 0;
            border-bottom: 2px solid #eee3d2;
        }

        .btn-dark-elegant {
            background: #2d2d2d;
            color: white;
            border-radius: 30px;
            padding: 8px 20px;
        }

        .card-product {
            border: none;
            border-radius: 25px;
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .card-product:hover {
            transform: translateY(-5px);
        }

        .product-img {
            height: 300px;
            object-fit: contain;
            padding: 25px;
        }

        .price {
            color: #0f7b4b;
            font-weight: 600;
            font-size: 18px;
        }

        .btn-round {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar-custom shadow-sm">
    <div class="container d-flex justify-content-between">
        <h3 class="mb-0">MOSSDOM'S CRUD</h3>
        <a href="{{ route('menus.index') }}" class="btn btn-dark-elegant">Beranda</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
