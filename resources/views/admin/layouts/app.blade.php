<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @include('admin.includes.head')


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;       /* Sidebar stays fixed */
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;         /* Full viewport height */
            background: #1f2937;
            color: #fff;
            padding: 20px;
            overflow-y: auto;      /* Add scroll if content is long */
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

       .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: #fff;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;   /* Leave space for sidebar */
            padding: 25px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        /* Optional: make content scrollable if needed */
        .content {
            min-height: 100vh;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="d-flex">
        <img src="{{asset('assets/img/Vortex_Digital_Logo.png') }}" alt="Logo" style="height:30px; width:30px; margin-right:5px">
        <h3>Admin Panel</h3>
      </div>

    <a href="{{ route('user.home') }}" class="menu" data-page="home">Home</a>
    <a href="{{ route('admin.services.index') }}" class="menu" data-page="services">Services</a>
    <a href="{{ route('admin.portfolio-categories.index') }}" class="menu" data-page="categories">Portfolio Categories</a>
    <a href="{{ route('admin.portfolio.index') }}" class="menu" data-page="portfolio">Portfolios</a>
     <a href="{{ route('admin.events.index') }}" class="menu" data-page="events">Deals</a>
    <a href="{{ route('logout') }}">Logout</a>
</div>


<!-- CONTENT -->
<div class="content">
    <div class="card">
            @yield('content')



    @include('admin.includes.scripts')

    </div>
</div>

</body>
</html>
