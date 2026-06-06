<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SEIPIA SARL</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#f1f5f9;
        }

        .wrapper{
            display:flex;
        }

        /* SIDEBAR */
        .sidebar{
            width:280px;
            height:100vh;
            position:fixed;
            background:linear-gradient(180deg,#111827,#1f2937);
            padding:30px 20px;
        }

        .logo{
            text-align:center;
            margin-bottom:40px;
        }

        .logo h2{
            color:white;
            font-weight:700;
        }

        .sidebar ul{
            list-style:none;
        }

        .sidebar ul li{
            margin-bottom:10px;
        }

        .sidebar ul li a{
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px;
            border-radius:10px;
            color:#cbd5e1;
            text-decoration:none;
            transition:0.3s;
        }

        .sidebar ul li a:hover{
            background:#2563eb;
            color:white;
        }

        /* MAIN */
        .main{
            margin-left:280px;
            width:100%;
        }

        /* TOPBAR */
        .topbar{
            background:white;
            padding:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        .search-box{
            background:#f1f5f9;
            border:none;
            padding:10px 15px;
            border-radius:10px;
            width:300px;
            outline:none;
        }

        .profile-box{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .profile-box img{
            width:40px;
            height:40px;
            border-radius:50%;
        }

        /* CONTENT */
        .content{
            padding:30px;
        }

    </style>

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <h2>SEIPIA</h2>
        </div>

        <ul>

            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-chart-line"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.products.index') }}">
                    <i class="fa fa-box"></i> Products
                </a>
            </li>

            <li>
                <a href="{{ route('admin.categories.index') }}">
                    <i class="fa fa-layer-group"></i> Categories
                </a>
            </li>

            <li>
                <a href="{{ route('admin.suppliers.index') }}">
                    <i class="fa fa-truck"></i> Suppliers
                </a>
            </li>

            <li>
                <a href="{{ route('admin.stock-entries.index') }}">
                    <i class="fa fa-arrow-down"></i> Stock Entries
                </a>
            </li>

            <li>
                <a href="{{ route('admin.stock-exits.index') }}">
                    <i class="fa fa-arrow-up"></i> Stock Exits
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">

            <input type="text" class="search-box" placeholder="Search...">

            <div class="profile-box">

                <span>{{ Auth::user()->name ?? 'Admin' }}</span>

                <img src="https://i.pravatar.cc/100" alt="profile">

            </div>

        </div>

        <!-- CONTENT -->
        <div class="content">

            @yield('content')

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>