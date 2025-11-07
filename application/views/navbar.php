    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f9;
        }

        /* Navbar Styling */
        nav {
            background-color: #343a40;
            padding: 15px 20px;
        }

        .navbar-brand {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-toggler {
            display: none;
        }

        .navbar-nav {
            list-style: none;
            display: flex;
        }

        .navbar-nav li {
            margin: 0 15px;
        }

        .navbar-nav a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .navbar-nav a:hover {
            background-color: #007bff;
        }

        .navbar-nav .active {
            background-color: #0056b3;
        }

        /* Mobile Navbar */
        @media (max-width: 768px) {
            .navbar-nav {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 10px;
            }

            .navbar-toggler {
                display: block;
                border: none;
                background: none;
                color: white;
                font-size: 18px;
            }

            .navbar-toggler:focus {
                outline: none;
            }

            .navbar-nav.active {
                display: flex;
            }

            .navbar-nav li {
                width: 100%;
                text-align: center;
                margin: 10px 0;
            }
        }

        /* Main content styling */
        .container-fluid {
            margin: 20px;
        }
    </style>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f9;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background-color: #343a40;
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;
            transition: all 0.3s ease;
        }

        .sidebar .brand {
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
            text-decoration: none;
        }

        .sidebar ul {
            list-style: none;
            width: 100%;
            padding: 0;
        }

        .sidebar ul li {
            width: 100%;
        }

        .sidebar ul li a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #007bff;
        }

        /* Content area */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            flex-grow: 1;
            transition: margin-left 0.3s ease;
            width: calc(100% - 250px);
        }

        /* Toggle button for mobile */
        .toggle-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            background-color: #007bff;
            color: white;
            border: none;
            font-size: 20px;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1001;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .toggle-btn {
                display: block;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
    </head>

    <body>

        <!-- Navbar -->
        <nav>
            <div class="navbar">
                <a class="navbar-brand" href="#">Aplikasi Faktur</a>
                <button class="navbar-toggler" onclick="toggleNav()">☰</button>

            </div>
        </nav>


        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        <div class="sidebar" id="sidebar">
            <a href="#" class="brand">Aplikasi Faktur</a>
            <ul>
                <li><a href="<?= base_url() ?>customer" class="nav-link">Customer</a></li>
                <li><a href="<?= base_url() ?>Perusahaan" class="nav-link">Perusahaan</a></li>
                <li><a href="<?= base_url() ?>faktur" class="nav-link">Penjualan</a></li>
            </ul>
        </div>

        <!-- Main content here -->

        <script>
            function toggleNav() {
                const nav = document.getElementById('navbarNav');
                nav.classList.toggle('active');
            }
        </script>