<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeanLab Coffe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }

        .navbar {
            background-color: #3e2723 !important;
        }
        .navbar-brand, .nav-link {
            color: #f5f5f5 !important;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }

        .hero {
            position: relative;
            background: url('{{ asset('images/bakcroundUtama.jpeg') }}') center/cover no-repeat;
            height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.2rem;
        }

        .menu-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        footer {
            background-color: #3e2723;
            color: white;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 8h13v9a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8z"></path>
                    <path d="M16 8h1a4 4 0 0 1 0 8h-1"></path>
                    <line x1="6" y1="1" x2="6" y2="4"></line>
                    <line x1="10" y1="1" x2="10" y2="4"></line>
                    <line x1="14" y1="1" x2="14" y2="4"></line>
                </svg>BeanLab Coffe</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>

                    <li class="nav-item ms-3">
                        <a class="btn btn-warning btn-sm px-3 fw-semibold" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-light btn-sm px-3 fw-semibold" href="{{ route('register') }}">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di Management BeanLab Coffe</h1>
            <p>Pusat pengelolaan menu, stok, dan operasional </p>
            <a href="#menu" class="btn btn-warning btn-lg mt-3 px-4">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" style="margin-top:-4px; margin-right:6px;">
                <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
                <path d="M2 8h16v6a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8Z"></path>
                <line x1="6" y1="1" x2="6" y2="4"></line>
                <line x1="10" y1="1" x2="10" y2="4"></line>
                <line x1="14" y1="1" x2="14" y2="4"></line>
            </svg>
            Lihat Menu
            </a>
        </div>
    </section>

    <!-- Menu -->
    <section id="menu" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Menu Kopi Favorit</h2>
            <div class="row g-4">
                <!-- Espresso -->
                <div class="col-md-4">
                    <div class="card menu-card">
                        <img src="{{ asset('images/expresso.jpg') }}" alt="Expresso">
                        <div class="card-body">
                            <h5 class="card-title">Espresso</h5>
                            <p class="card-text">Kopi hitam pekat dengan rasa kuat, cocok untuk pecinta kopi sejati.</p>
                        </div>
                    </div>
                </div>

                <!-- Latte -->
                <div class="col-md-4">
                    <div class="card menu-card">
                        <img src="{{ asset('images/Coffe Latte.jpg') }}" alt="Latte">
                        <div class="card-body">
                            <h5 class="card-title">Latte</h5>
                            <p class="card-text">Kombinasi espresso dan susu yang lembut dengan foam di atasnya.</p>
                        </div>
                    </div>
                </div>

                <!-- Cappuccino -->
                <div class="col-md-4">
                    <div class="card menu-card">
                        <img src="{{ asset('images/cappucino.jpg') }}" alt="Cappucino">
                        <div class="card-body">
                            <h5 class="card-title">Cappuccino</h5>
                            <p class="card-text">Espresso, susu, dan foam dengan taburan cokelat bubuk yang nikmat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold">BlandLab Coffee</h2>
            <p class="mt-3">
                BlandLab Coffee hadir untuk menghubungkan aroma kopi dengan inovasi digital.
                Kami menyediakan sistem manajemen kedai kopi yang praktis, modern, dan siap membantu
                Anda mengembangkan bisnis dengan lebih terukur dan profesional.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">© {{ date('Y') }}  BeanLab Coffe | Kelompok 7</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>