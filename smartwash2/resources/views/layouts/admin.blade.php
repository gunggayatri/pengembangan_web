<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - SmartWash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .sidebar a {
            padding: 10px 14px;
            display: block;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar bg-dark text-white d-flex flex-column"
         style="width:260px; min-height:100vh; padding:20px;">

        <!-- JUDUL -->
        <h4 class="mb-4">SmartWash</h4>

        <!-- MENU -->
        <div class="d-flex flex-column gap-2">
            <a href="/admin/dashboard" class="nav-link text-white text-decoration-none">
                Dashboard
            </a>
            <a href="/admin/orders" class="nav-link text-white text-decoration-none">
                Pencatatan Pesanan
            </a>
            <a href="/admin/categories" class="nav-link text-white text-decoration-none">
                Data Kategori
            </a>
            <a href="/admin/profile" class="nav-link text-white text-decoration-none">
                Profile Website
            </a>
        </div>

        <!-- LOGOUT DI BAWAH -->
        <form method="POST" action="/logout" class="mt-auto pt-4">
            @csrf
            <button class="btn btn-danger w-100">
                Logout
            </button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="p-4 w-100">
        @yield('content')
    </div>
</div>
<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
