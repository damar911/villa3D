<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Villa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .header{
            background: linear-gradient(135deg, #77c7f5ff, #1bb1d7ff);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
            .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            }
            
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        .logo {
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            letter-spacing: 2px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .nav-menu a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .hero-section {
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            
        }
        .hero-overlay {
        background: rgba(0, 0, 0, 0.4); 
        z-index: 2;
        }

        .carousel-inner img {
        max-height: 400px;
        object-fit: cover;
        }
        .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 0, 0, 0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
        z-index: 1;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }


        .hero-title {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.9;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);

        }

        .cta-button {
            background: white;
            color: #4b9bd4ff;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .package {
            background-color: #f8f9fa; 
            padding: 60px 0;
        }

        .text-primary-cstm {
            color: #4b9bd4ff; 
            font-weight: 600;
            font-size: 1.2rem;
        }

        .primary-color {
            color: #4CAF50; 
        }

        .cstm-font-size {
            font-size: 0.95rem;
        }

        .card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-left: 10px;

        }

        .card-text {
            font-size: 1rem;
            margin-bottom: 10px;
            margin-left: 10px;
        }

        .card .row img {
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.2));
            margin-left:10px;
        }

        .card .row span {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333;
        }

        @media (max-width: 768px) {
            .text-primary-cstm {
                text-align: center;
            }

            .card-title, .card-text {
                text-align: center;
            }

            .card .row {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="index.php" class="logo">VillaQUEE</a>
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="daftar_villa.php">Villa</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="hero-section position-relative">
            <div id="villaCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                <div class="carousel-inner h-100">
                    <div class="carousel-item active h-100">
                        <img src="../24.12.3310_DimasDaluDamara_SI04/images/villa-1.png" class="d-block w-100 h-100 object-fit-cover" alt="Villa 1">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="../24.12.3310_DimasDaluDamara_SI04/images/villa-2.png" class="d-block w-100 h-100 object-fit-cover" alt="Villa 2">
                    </div>
                    <div class="carousel-item h-100">
                        <img src="../24.12.3310_DimasDaluDamara_SI04/images/villa-3.png" class="d-block w-100 h-100 object-fit-cover" alt="Villa 3">
                    </div>
                </div>
            </div>
            
    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center text-white px-3">
        <h1 class="hero-title">VillaQUEE</h1>
        <p class="hero-subtitle">Villa Ternyaman hanya ada di VillaQUEE</p>
        <a href="daftar_villa.php" class="cta-button">Menu</a> 
    </div>
</section>

