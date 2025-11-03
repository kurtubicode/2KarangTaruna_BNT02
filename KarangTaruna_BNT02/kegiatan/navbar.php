
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: linear-gradient(90deg, #000, #dc3545);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 700;
            text-transform: uppercase;
            color: #fff !important;
        }

        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            width: 230px;
            height: calc(100vh - 56px);
            background: #121212;
            padding-top: 20px;
        }

        .sidebar a {
            color: #bbb;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 15px;
            transition: 0.3s;
        }

        .sidebar a i {
            width: 25px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #dc3545;
            color: #fff;
        }

        .content {
            margin-left: 230px;
            padding: 30px;
            margin-top: 70px;
        }

        .card {
            border: none;
            border-radius: 16px;
            padding: 25px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .card i {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .badge-pending {
            background: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="../dashboard_admin.php">Admin BNT02</a>
            <div class="d-flex align-items-center">
                <a href="../logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau logout?')">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="../dashboard_admin.php" ><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="../kepengurusan/kepengurusan_index.php"><i class="fa-solid fa-users"></i> Kepengurusan</a>
        <a href="../prestasi/prestasi_index.php"><i class="fa-solid fa-trophy"></i> Prestasi</a>
        <a href="../kreativitas/kreativitas_index.php"><i class="fa-solid fa-lightbulb"></i> Kreativitas</a>
        <a href="../kegiatan/kegiatan_index.php" class="active"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
        <a href="../aspirasi/aspirasi_index.php"><i class="fa-solid fa-comments"></i> Aspirasi</a>
    </div>