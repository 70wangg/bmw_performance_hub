<?php
$base_url = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMW Performance Hub | Admin</title>
    <link rel="shortcut icon" href="<?= $base_url ?>/views/base/admin/assets/images/bmw-seeklogo.png" type="image/x-icon">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.perfect-scrollbar/1.5.5/css/perfect-scrollbar.css">
    
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">

    <style>
        :root { --bmw-blue: #1c69d4; --bmw-dark: #111111; }
        body { font-family: 'Nunito', sans-serif; background-color: #f4f7fa; padding-top: 80px; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar-bmw { background-color: var(--bmw-dark); border-bottom: 3px solid var(--bmw-blue); box-shadow: 0 4px 15px rgba(0,0,0,0.3); padding: 0.8rem 0; }
        .nav-link { color: #e0e0e0 !important; font-weight: 600; transition: 0.3s; }
        .nav-link:hover { color: #fff !important; background: rgba(255,255,255,0.1); }
        .content-wrapper { flex: 1 0 auto; }
    </style>
    <script>const BASE_URL = '<?= $base_url ?>';</script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-bmw fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= $base_url ?>/admin">
            <img src="<?= $base_url ?>/views/base/admin/assets/images/bmw-seeklogo.png" alt="Logo" style="max-height: 42px;">
            <span class="ms-2 fw-bold text-white fs-4">BMW<span style="color: var(--bmw-blue);">HUB</span></span>
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/admin">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/admin/cars">Garage</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/admin/parts">Parts</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/admin/orders">Orders</a></li>
            </ul>
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=1c69d4&color=fff" class="rounded-circle" style="width: 32px;">
                    <span class="ms-2 small">Bimmer Admin</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                    <li><a class="dropdown-item" href="<?= $base_url ?>/logout">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="content-wrapper">
    <div class="container mt-4">
        </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.perfect-scrollbar/1.5.5/perfect-scrollbar.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>

<script>
    // Xử lý lỗi file main.js bị thiếu bằng cách viết trực tiếp hoặc để trống ở đây
    console.log("Admin Dashboard Loaded - CDN Resources Active");
</script>

</body>
</html>