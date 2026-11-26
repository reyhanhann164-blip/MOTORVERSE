
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | MOTORVERSE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #100d19;
            color: #f5f3fa;
        }

        .sidebar {
            width: 255px;
            min-height: 100vh;
            background: #191426;
            position: fixed;
            padding: 28px 18px;
            border-right: 1px solid #302641;
        }

        .brand {
            color: #b58aff;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 38px;
        }

        .menu-title {
            color: #81778f;
            font-size: 11px;
            margin: 22px 12px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #c8c0d5;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #7041b8;
            color: white;
        }

        .main {
            margin-left: 255px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .panel {
            background: #1c1728;
            border: 1px solid #342943;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: linear-gradient(135deg, #33204e, #21172f);
            border: 1px solid #553879;
            border-radius: 15px;
            padding: 22px;
        }

        .stat-card h2 {
            color: #c49bff;
            font-weight: 700;
        }

        .btn-purple {
            background: #8953d6;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 17px;
        }

        .btn-purple:hover {
            background: #a16ce9;
            color: white;
        }

        .table {
            color: #eee8f7;
            vertical-align: middle;
        }

        .table thead th {
            background: #302440;
            color: #d6baff;
            border-color: #453653;
        }

        .table td {
            background: #1c1728;
            border-color: #342943;
        }

        .form-control,
        .form-select {
            background: #120e1c;
            color: white;
            border: 1px solid #49365f;
            padding: 11px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #120e1c;
            color: white;
            border-color: #a16ce9;
            box-shadow: 0 0 0 3px #8953d633;
        }

        .form-select option {
            background: #1c1728;
            color: white;
        }

        label {
            margin-bottom: 8px;
            color: #d9cde9;
        }

        .text-muted {
            color: #a99db9 !important;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">✦ MOTORVERSE</div>

    <div class="menu-title">Menu Utama</div>
    <a href="{{ route('dashboard') }}">⌂ Dashboard</a>

    <div class="menu-title">Manajemen Data</div>
    <a href="{{ route('pelanggan.index') }}">♙ Data Pelanggan</a>
    <a href="{{ route('kendaraan.index') }}">🏍 Data Kendaraan</a>
    <a href="{{ route('daftar-service.index') }}">▣ Daftar Service</a>
    <a href="{{ route('data-service.index') }}">⚙ Data Service</a>
    <a href="{{ route('pembayaran.index') }}">▤ Pembayaran Service</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h4 class="fw-bold">@yield('heading', 'Dashboard')</h4>
            <small class="text-muted">Sistem Manajemen Bengkel MOTORVERSE</small>
        </div>

        <div class="text-end">
            <strong>Administrator</strong>
            <div class="text-muted small">Admin MOTORVERSE</div>
        </div>
    </div>

   
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Data belum valid!</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@yield('content')

</div>

</body>
</html>
