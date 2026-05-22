<?php require_once __DIR__ . '/../../../config/app.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sihi | Carnet Médical Numérique</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #006d73;
            --green: #27ae60;
            --orange: #f9a825;
            --gray-light: #f8f9fa;
            --gray-dark: #0d1b2a;
            --text-muted: #6c757d;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            background-color: white;
            color: #333;
        }

        /* === NAVBAR MODERNE === */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.1);
        }

        .navbar-brand strong {
            font-size: 22px;
            font-weight: 800;
            color: var(--blue);
            margin-left: 8px;
        }

        .navbar-nav .nav-link {
            color: #444 !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: var(--orange) !important;
        }

        .btn-register {
            background: var(--orange);
            color: white !important;
            font-weight: 600;
            padding: 10px 25px !important;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #e6951d;
            transform: translateY(-2px);
        }

        /* === HERO SECTION === */
        .hero {
            padding: 160px 0 100px;
            background: linear-gradient(135deg, #0d5c4b 0%, #1e9d6d 100%);
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .hero-image {
            width: 100%;
            max-width: 420px;
            border-radius: 25px;
            transform: perspective(1000px) rotateY(-15deg) rotateX(5deg);
            box-shadow: -20px 20px 50px rgba(0, 0, 0, 0.3);
            transition: 0.5s ease;
            border: 6px solid rgba(255, 255, 255, 0.1);
        }

        .hero-image:hover {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1.05);
        }

        .btn-main {
            background: var(--orange);
            color: white;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-main:hover {
            background: #f57f17;
            transform: translateY(-3px);
            color: white;
        }

        .btn-light-custom {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-light-custom:hover {
            background: white;
            color: var(--blue);
        }

        /* === SECTIONS === */
        .section-padding { padding: 90px 0; }

        .feature-card {
            border-radius: 20px;
            overflow: hidden;
            background: white;
            border: 1px solid #eee;
            transition: 0.4s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .feature-card img { height: 200px; object-fit: cover; }

        footer { background: var(--gray-dark); color: #ccc; padding: 40px 0; }

        @media (max-width: 991px) {
            .hero h1 { font-size: 2.5rem; }
            .hero-image { transform: none; margin-top: 50px; }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="<?= APP_URL ?>/img/logo1.png" alt="Logo">
            <strong>Daftar Sihi</strong>
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Fonctionnalités</a></li>
                <li class="nav-item"><a class="nav-link" href="#how">Comment ça marche</a></li>
                <li class="nav-item ms-lg-3"><a href="<?= APP_URL ?>/login" class="nav-link text-dark">Connexion</a></li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="<?= APP_URL ?>/register" class="btn btn-register">Inscription</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="fw-bold">Le carnet médical <br> <span class="text-warning">numérique</span> pour toute la famille</h1>
                <p class="lead mt-4 mb-5 opacity-90">Daftar Sihi vous permet de gérer facilement les vaccinations, consultations, documents médicaux et le suivi de santé.</p>
                <div class="d-flex gap-3">
                    <a href="<?= APP_URL ?>/login" class="btn btn-main">Commencer gratuitement</a>
                    <a href="#features" class="btn btn-light-custom">Découvrir</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= APP_URL ?>/img/img15.png" alt="Santé" class="hero-image">
            </div>
        </div>
    </div>
</section>

<section id="about" class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <img src="<?= APP_URL ?>/img/img12.jpg" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Pourquoi Daftar Sihi ?</h2>
                <p class="text-muted">Daftar Sihi est une solution moderne qui remplace le carnet de santé papier par une plateforme accessible 24/7.</p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Accès sécurisé partout</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Historique complet</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Rappels automatiques</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="features" class="bg-light section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fonctionnalités clés</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card border-0">
                    <img src="<?= APP_URL ?>/img/img13.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">Suivi vaccinal</h5>
                        <p class="text-muted">Gérez les vaccins et les rappels.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card border-0">
                    <img src="<?= APP_URL ?>/img/imdg33.png" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">Consultations</h5>
                        <p class="text-muted">Gardez trace de chaque visite.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card border-0">
                    <img src="<?= APP_URL ?>/img/img14.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">Croissance</h5>
                        <p class="text-muted">Suivez l'évolution de vos enfants.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="how" class="section-padding">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Comment ça marche ?</h2>
        <div class="row">
            <div class="col-md-4">
                <h1 class="display-3 fw-bold text-info">1</h1>
                <h5>Créer un compte</h5>
            </div>
            <div class="col-md-4">
                <h1 class="display-3 fw-bold text-success">2</h1>
                <h5>Ajouter les profils</h5>
            </div>
            <div class="col-md-4">
                <h1 class="display-3 fw-bold text-warning">3</h1>
                <h5>Suivre la santé</h5>
            </div>
        </div>
    </div>
</section>

<footer class="text-center">
    <div class="container">
        <p>&copy; 2026 Daftar Sihi - Carnet Médical Numérique</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>