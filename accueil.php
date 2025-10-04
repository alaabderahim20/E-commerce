<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil Waialys Formation</title>

    <!-- font-awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  
    <link rel="stylesheet" href="css/style1.css">

    <style>
        /* Preloader Styles */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #fff;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        
        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        
        .loader-text {
            font-size: 18px;
            color: #3498db;
            font-weight: 500;
            margin-top: 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--secondary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .back-to-top:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Logo Carousel */
        .logo-carousel {
            background-color:rgb(255, 255, 255);
            padding: 20px 0;
            overflow: hidden;
            position: relative;
            border-bottom: 1px solid #eee;
            margin-top: 50px;
        }
        
        .logo-track {
            display: flex;
            animation: scroll 20s linear infinite;
           
        }
        
        .logo-item {
            width: 200px;
            flex-shrink: 0;
            padding: 0 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-item:hover img {
           
            transform: scale(1.1);
        }
        
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-200px * 5)); }
        }
        
        .logo-carousel:hover .logo-track {
            animation-play-state: paused;
        }
        
        /* Features Section */
        .features-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
        }
        
        .feature-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        /* Contact Section */
        .contact-section {
            padding: 80px 0;
            background-color: #f5f7fa;
        }
        
        .contact-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .contact-info {
            padding: 40px;
            background-color: var(--primary-color);
            color: white;
            height: 100%;
        }
        
        .contact-info h3 {
            margin-bottom: 30px;
            font-weight: 700;
        }
        
        .contact-info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }
        
        .contact-info-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            color: var(--secondary-color);
        }
        
        .contact-form {
            padding: 40px;
        }
        
        .form-control {
            height: 50px;
            margin-bottom: 20px;
            border: 1px solid #eee;
        }
        
        textarea.form-control {
            height: auto;
            resize: none;
        }
        
        .submit-btn {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            background-color: var(--dark-color);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .section-title {
                font-size: 2.8rem;
            }
            
            .logo-item {
                width: 150px;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 2.2rem;
            }
            
            .logo-item {
                width: 120px;
            }
            
            .logo-item img {
                max-height: 40px;
            }
            
            .hero-section {
                text-align: center;
            }
            
            .contact-info {
                padding: 30px 20px;
            }
            
            .contact-form {
                padding: 30px 20px;
            }
            
            .back-to-top {
                width: 40px;
                height: 40px;
                font-size: 16px;
                bottom: 20px;
                right: 20px;
            }
        }

        /* Stats Section */
.stats-section {
    background-color: #f8f9fa;
    padding: 80px 0;
    text-align: center;
}

.stat-item {
    margin-bottom: 30px;
    padding: 20px;
    transition: transform 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 48px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 10px;
    font-family: 'Montserrat', sans-serif;
}

.stat-label {
    font-size: 18px;
    color:rgb(38, 130, 229);
    font-weight: 500;
}

/* Testimonials Section */
.testimonials-section {
    padding: 100px 0;
    background-color:rgb(209, 229, 250);
    color: white;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
    color:rgb(38, 130, 229) ;
}

.section-header h2:after {
    content: '';
    position: absolute;
    width: 50px;
    height: 3px;
    background-color: #3498db;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
}

.section-header p {
    font-style: italic;
    font-size: 20px;
    color:rgb(63, 188, 251);
}

.testimonial-card {
    background-color:#4682B4;
    padding: 30px;
    border-radius: 7px;
    height: 100%;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.testimonial-text {
    font-style: italic;
    margin-bottom: 20px;
    line-height: 1.6;
}

.testimonial-author {
    font-weight: 700;
    color:rgb(4, 61, 99);
}

/* Animation on scroll */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

.animate-on-scroll.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-section {
        padding: 50px 0;
    }
    
    .stat-number {
        font-size: 36px;
    }
    
    .testimonials-section {
        padding: 60px 0;
    }
    
    .testimonial-card {
        margin-bottom: 20px;
    }
}


/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
    padding: 100px 0;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
    
}

.cta-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center;
    background-size: cover;
    opacity: 0.15;
    z-index: 0;
}

.cta-section .container {
    position: relative;
    z-index: 1;
    max-width: 800px;
}

.cta-section h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.cta-section p {
    font-size: 1.25rem;
    margin-bottom: 40px;
    line-height: 1.6;
    opacity: 0.9;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.cta-btn {
    background-color: #fff;
    color: #2c3e50;
    border: none;
    padding: 15px 40px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    position: relative;
    overflow: hidden;
}

.cta-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    color: #3498db;
}

.cta-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, transparent 0%, rgba(255,255,255,0.3) 100%);
    transform: translateX(-100%);
    transition: transform 0.3s ease;
}

.cta-btn:hover::after {
    transform: translateX(100%);
}

/* Animation spécifique pour le CTA */
.cta-section.animate-on-scroll {
    transition: all 0.6s ease;
}

/* Responsive */
@media (max-width: 768px) {
    .cta-section {
        padding: 70px 20px;
    }
    
    .cta-section h2 {
        font-size: 2rem;
    }
    
    .cta-section p {
        font-size: 1rem;
    }
    
    .cta-btn {
        padding: 12px 30px;
        font-size: 1rem;
    }
}

    </style>
</head>
<body>
    
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
        <div class="loader-text">waialys Formation ...</div>
    </div>

  <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <!-- Logo on the left -->
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Waialys Formation Logo" class="navbar-logo">
            </a>

            <!-- Toggler button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Centered navigation links -->

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav" style="font-weight: 550;">
                    <li class="nav-item">
                        <a class="nav-link"  href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Catégorieformations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    
                    </ul> </div>

    
        </div>
    </nav>

<!-- Fin Navbar -->
    <!-- Main Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left: Text and Buttons -->
                <div class="col-lg-6 text-center text-lg-start">
                   
                    <h1 class="section-title">Bienvenue chez Waialys Formation</h1>
                    <p style="font-size: 20px; color:rgb(210, 231, 252); font-weight: bold;  font-family: Arial, sans-serif; margin: 20px 0;">
                        Votre partenaire en formation qui vous accompagne vers l'expertise.
                    </p>
                    <div class="d-flex justify-content-center justify-content-lg-start gap-3 mt-4">
                        <a href="#" class="btn btn-light">S'inscrire</a>
                        <a href="#" class="btn btn-outline-light">Détails</a>
                    </div>
                </div>
                <!-- Right: Image -->
                <div class="col-lg-6 text-center">
    <div class="image-container">
        <img src="images/page_accueil.png" alt="page accueil" class="hero-image" width="800">
    </div>
</div>

            </div>
        </div>
    </section>

   <p style="text-align: center; 
          margin-top: 50px;
          font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
          font-size: 1.2rem;
          color:rgb(43, 48, 57);
          letter-spacing: 0.5px;
          line-height: 1.6;
          font-weight: 800;
          text-shadow: 0 1px 1px rgba(0,0,0,0.05);">
        Join 4,000+ companies already growing
    </p>

    <!-- Carrousel de logos -->
    <div class="logo-carousel">
        <div class="logo-track">
            <!-- 5 logos qui se répètent pour une boucle infinie -->
            <div class="logo-item">
                <img src="images-produits/partner1.png" alt="partner1">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner2.png" alt="partner2">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner3.png" alt="partner3">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner4.png" alt="partner4">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner5.png" alt="partner5">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner6.png" alt="partner6">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner7.jpg" alt="partner7">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner11.png" alt="partner11" style="width: 90px; height: 80px;">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner8.png" alt="partner8" style="width: 90px; height: 80px;">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner9.jpg" alt="partner9" style="width: 90px; height: 80px;">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner10.png" alt="partner10" style="width: 100px; height: 80px;">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner12.png" alt="partner12" style="width: 100px; height: 80px;">
            </div>
            
            <!-- Répétition pour l'effet de boucle -->
            <div class="logo-item">
                <img src="images-produits/partner1.png" alt="partner1">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner2.png" alt="partner2">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner3.png" alt="partner3">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner4.png" alt="partner4">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner5.png" alt="partner5">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner6.png" alt="partner6">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner7.jpg" alt="partner7">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner11.png" alt="partner11" style="width: 90px; height: 80px;">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner8.png" alt="partner8" style="width: 90px; height: 80px;">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner9.jpg" alt="partner9" style="width: 90px; height: 80px;">
            </div>
            <div class="logo-item">
                <img src="images-produits/partner10.png" alt="partner10" style="width: 120px; height: 80px;">
            </div>
             <div class="logo-item">
                <img src="images-produits/partner12.png" alt="partner12" style="width: 120px; height: 100px;">
            </div>
            
        </div>
    </div>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2>Nos Atouts</h2>
                <p class="text-muted">Découvrez pourquoi des centaines de professionnels nous font confiance</p>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3>Formateurs Experts</h3>
                        <p>Nos formateurs sont des professionnels reconnus dans leur domaine avec des années d'expérience pratique.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3>Pédagogie Innovante</h3>
                        <p>Méthodes d'apprentissage modernes et interactives pour une assimilation optimale des connaissances.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3>Certifications Reconnues</h3>
                        <p>Obtenez des certifications valorisantes qui boostent votre CV et votre carrière professionnelle.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <!-- Stats Section -->
    <section class="stats-section">
    <div class="container">
        <div class="row justify-content-center"> <!-- Ajout de justify-content-center -->
            <div class="col-md-3 col-6 stat-item animate-on-scroll">
                <div class="stat-number" data-count="50">0</div>
                <div class="stat-label">Formations</div>
            </div>
            <div class="col-md-3 col-6 stat-item animate-on-scroll">
                <div class="stat-number" data-count="98">0</div>
                <div class="stat-label">% Satisfaction</div>
            </div>
            <div class="col-md-3 col-6 stat-item animate-on-scroll">
                <div class="stat-number" data-count="5">0</div>
                <div class="stat-label">Ans d'expérience</div>
            </div>
        </div>
    </div>
</section>

<section class="domaines-expertise">
    <div class="container">
        <h2 class="section-title1">Nos Domaines d'Expertise </h2>
        <p class="section-subtitle">Découvrez nos spécialisations pour répondre aux défis industriels actuels</p>
        
        <div class="expertise-grid">
            <!-- Domaine 1 - Production et Maintenance -->
            <div class="expertise-card">
                <div class="expertise-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/3271/3271169.png" alt="Production et Maintenance" loading="lazy">
                </div>
                <h3>PRODUCTION ET MAINTENANCE</h3>
                <p>Formations techniques pour optimiser vos opérations industrielles et vos stratégies de maintenance</p>
            </div>
            
            <!-- Domaine 2 - Management Industriel -->
            <div class="expertise-card">
                <div class="expertise-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/1570/1570887.png" alt="Management Industriel" loading="lazy">
                </div>
                <h3>MANAGEMENT INDUSTRIEL</h3>
                <p>Développez des compétences managériales adaptées aux environnements industriels complexes</p>
            </div>
            
            <!-- Domaine 3 - Industrie 4.0 -->
            <div class="expertise-card">
                <div class="expertise-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/3063/3063188.png" alt="Digitalisation et Industrie 4.0" loading="lazy">
                </div>
                <h3>DIGITALISATION ET INDUSTRIE 4.0</h3>
                <p>Maîtrisez les technologies transformatrices de la quatrième révolution industrielle</p>
            </div>
            
            
            <!-- Domaine 5 - IT Industrie -->
            <div class="expertise-card">
                <div class="expertise-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/1086/1086741.png" alt="IT Spécialisé Industrie 4.0" loading="lazy">
                </div>
                <h3>IT SPÉCIALISÉ INDUSTRIE 4.0</h3>
                <p>Compétences IT ciblées pour l'intégration des systèmes industriels connectés</p>
            </div>
        </div>
    </div>
</section>

<style>
    .domaines-expertise {
        padding: 80px 0;
        background-color: #f9fafb;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .section-title1 {
        text-align: center;
        font-size: 2.3rem;
        color: #1a365d;
        margin-bottom: 15px;
        font-weight: 700;
        background: linear-gradient(90deg, #2b6cb0, #3182ce);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .section-subtitle {
        text-align: center;
        color: #4a5568;
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto 50px;
        line-height: 1.6;
    }
    
    .expertise-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }
    
    .expertise-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-align: center;
        border: 1px solid #e2e8f0;
    }
    
    .expertise-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.12);
        border-color: #bee3f8;
    }
    
    .expertise-image {
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
        background-color: #ebf8ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }
    
    .expertise-image img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }
    
    .expertise-card h3 {
        color: #2d3748;
        font-size: 1.2rem;
        margin: 15px 0;
        font-weight: 600;
        min-height: 3.2em;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .expertise-card p {
        color: #4a5568;
        line-height: 1.6;
        font-size: 0.95rem;
    }
</style>
    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header animate-on-scroll">
                <h2>Témoignages</h2>
                <p>Ce que nos étudiants disent de nous</p>
            </div>
            
            <div class="row">
                <div class="col-md-4 animate-on-scroll">
                    <div class="testimonial-card">
                        <p class="testimonial-text">La formation était exceptionnelle. Les formateurs sont très compétents et la pédagogie adaptée à nos besoins. Je recommande vivement !</p>
                        <div class="testimonial-author">- Sarah K.</div>
                    </div>
                </div>
                
                <div class="col-md-4 animate-on-scroll">
                    <div class="testimonial-card">
                        <p class="testimonial-text">J'ai pu obtenir une certification reconnue qui m'a permis de décrocher un meilleur poste. Merci Waialys Formation !</p>
                        <div class="testimonial-author">- Mehdi T.</div>
                    </div>
                </div>
                
                <div class="col-md-4 animate-on-scroll">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Des supports de cours clairs et des exercices pratiques qui m'ont permis de monter rapidement en compétences.</p>
                        <div class="testimonial-author">- Amira B.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header">
                <h2>Contactez-nous</h2>
                <p class="text-muted">Nous sommes à votre écoute pour répondre à toutes vos questions</p>
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-container">
                        <div class="row">
                            <!-- Contact Information -->
                            <div class="col-lg-5">
                                <div class="contact-info">
                                    <h3>Informations de contact</h3>
                                    
                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <h4>Adresse</h4>
                                            <p>2éme étage, Imm Planet FOOD, Avenue YasserArafat Sahloul, Sousse, Tunisia, 4050</p>
                                        </div>
                                    </div>
                                    
                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                        <div>
                                            <h4>Téléphone</h4>
                                            <p>+216 22 044 645</p>
                                        </div>
                                    </div>
                                    
                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div>
                                            <h4>Email</h4>
                                            <p>contact@waialys-formation.com</p>
                                        </div>
                                    </div>
                                    
                                    <div class="contact-info-item">
                                        <div class="contact-info-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <h4>Heures d'ouverture</h4>
                                            <p>Lundi - Vendredi: 9h00 - 18h00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact Form -->
                            <div class="col-lg-7">
                                <div class="contact-form">
                                    <form id="contactForm" method="post" action="send_email.php">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="name" name="name" placeholder="Votre nom" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Votre email" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="subject" name="subject" placeholder="Sujet" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <textarea class="form-control" id="message" name="message" rows="5" placeholder="Votre message" required></textarea>
                                        </div>
                                        
                                        <div class="text-end">
                                            <button type="submit" class="btn submit-btn">Envoyer le message</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container animate-on-scroll">
            <h2>Prêt à booster votre carrière ?</h2>
            <p>Rejoignez nos formations et accédez à un monde d'opportunités professionnelles</p>
            <button class="cta-btn">Contactez-nous</button>
        </div>
    </section>


    <!-- Footer -->
      <footer class="footer-section">
        <div class="container">
            <!-- Top Row: Logo, Navigation Links -->
            <div class="row align-items-center">
                <!-- Logo on the left -->
                <div class="col-md-3 text-center text-md-start">
                    <a href="#">
                        <img src="images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                    </a>
                </div>
                <!-- Navigation Links (Centered) -->
                <div class="col-md-6">
                    <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Catégorieformations.php">Formations</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Produits</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                </div>
              
            </div>

            <!-- Slogan (Centered) -->
            
                <div>
                    <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
                </div>
          

            <!-- Bottom Row: Copyright and Legal Links/Social Icons -->
            <div class="row align-items-center footer-bottom">
                <!-- Copyright on the left -->
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
                </div>
                <!-- Legal Links and Social Icons on the right -->
                <div class="col-md-6 text-center text-md-end">
                  <a href="#" class="legal-link">Mentions Légales</a>
                  <a href="#" class="legal-link">CGV</a>
                  <div class="social-icons d-inline-block ms-2 text-md-end">
                      <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                      <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                      <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                      <a href="https://api.whatsapp.com/send?phone=%2B21622044645&context=ARDsaaIARDfoSFM698KJwQRYT9Qh2IVu-DKqgZsZ-CMkGMHpCCxmXtY0BkwJ0Ck2znWZiAAlDOxGH8-CkgKajlhyel8ZULSVGeU_BIaxEut7t8Ou5A0fupS9kEjOFUyslv8p9zssV5AE-CLpU0UBird1mg&source=FB_Page&app=facebook&entry_point=page_cta&fbclid=IwY2xjawJMa-xleHRuA2FlbQIxMAABHaqviOMUAO4iBTqJgsA524vLLAoRXUYWvz6WwgB1s9DBKwUYV-988KoCzw_aem_JLiltRK5a-QOGBGwgPqWrQ" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                  </div>
              </div>
            </div>
        </div>
    </footer>

    <!-- Back to top button -->
    <a href="#" class="back-to-top" title="Retour en haut">
        <i class="fas fa-arrow-up"></i>
    </a>

    <script>
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                var preloader = document.getElementById('preloader');
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
                
                // Remove preloader 
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 1000);
            }, 1000); // Adjust time as needed (1000ms = 1s)
        });

        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });
        
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animation 
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if(count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Animation au scroll
        function handleScrollAnimations() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            const windowHeight = window.innerHeight;
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementPosition < windowHeight - elementVisible) {
                    element.classList.add('visible');
                    
                    // Si c'est un élément de statistique, animer le compteur
                    if (element.classList.contains('stat-item')) {
                        animateCounters();
                    }
                }
            });
        }

        // Écouteur d'événement
        window.addEventListener('scroll', handleScrollAnimations);

        // Déclencher au chargement pour les éléments déjà visibles
        document.addEventListener('DOMContentLoaded', () => {
            handleScrollAnimations();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>