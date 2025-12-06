<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=html_escape($cfg->brand_name ?: 'Matsanuda')?></title>
    
    <link rel="icon" href="<?=base_url('assets/img/favicon.ico')?>"> 
    
    <link rel="stylesheet" href="<?=base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css')?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?=base_url('assets/styleLanding.css')?>">
        

    <style>
        :root {
            --primary: <?=html_escape($cfg->primary_color ?: '#0d6efd')?>;
            --accent:  <?=html_escape($cfg->accent_color  ?: '#6610f2')?>;
            --text: #222; --muted:#6c757d; --bg:#ffffff;
            --gradient: linear-gradient(135deg, var(--primary), var(--accent));
            --shadow-light: 0 4px 15px rgba(0,0,0,.05);
            --shadow-medium: 0 10px 30px rgba(0,0,0,.1);
        }
        
        * { 
            box-sizing:border-box; 
            margin:0; 
            padding:0; 
        }
        
        html { 
            scroll-behavior: smooth; 
        }
        
        body { 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
            color:var(--text); 
            background:var(--bg); 
            line-height:1.7; 
            overflow-x: hidden;
        }
        
        .container { 
            max-width:1200px; 
            margin:0 auto; 
            padding:0 20px; 
        }
        
        /* Header & Navigation */
        header { 
            background:rgba(255,255,255,.95); 
            backdrop-filter:blur(10px); 
            position:fixed; 
            width:100%; 
            top:0; 
            z-index:1000; 
            box-shadow:var(--shadow-light);
            transition: all 0.3s ease;
        }
        
        .nav-container { 
            display:flex; 
            justify-content:space-between; 
            align-items:center; 
            padding:1rem 20px; 
        }
        
        .brand-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .brand-logo {
            height: 35px;
            width: auto;
            transition: transform 0.3s ease;
        }
        
        .brand-logo:hover {
            transform: scale(1.05);
        }
        
        .brand { 
            font-size:1.6rem; 
            font-weight:800; 
            color:var(--primary); 
            letter-spacing: -0.5px;
            transition: color 0.3s ease;
        }
        
        .nav-menu { 
            display:flex; 
            align-items:center;
            gap:2rem; 
        }
        
        .nav-menu a:not(.btn) { 
            color:var(--text); 
            text-decoration:none; 
            font-weight:600; 
            padding:5px 0;
            position:relative;
            transition: all 0.3s ease;
        }
        
        .nav-menu a:not(.btn)::after { 
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -3px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease-out;
        }
        
        .nav-menu a:not(.btn):hover::after {
            width: 100%;
        }
        
        .nav-menu a:not(.btn):hover { 
            color:var(--primary); 
        }
        
        .mobile-menu-icon { 
            display:none; 
            font-size:1.7rem; 
            cursor:pointer;
            color:var(--primary);
            transition: all 0.3s ease;
        }
        
        .mobile-menu-icon:hover {
            transform: scale(1.1);
        }
        
        /* Hero Slider - PERBAIKAN PENTING */
        .hero-slider { 
            height:100vh; 
            position:relative; 
            overflow:hidden; 
            margin-top: 0;
        }
        
        .slide { 
            position:absolute; 
            top:0; 
            left:0; 
            width:100%; 
            height:100%; 
            opacity:0; 
            transition:opacity 1.5s ease-in-out; 
            background-size:cover; 
            background-position:center; 
        }
        
        .slide.active { 
            opacity:1; 
        }
        
        .slide-content { 
            position:absolute; 
            bottom: -15%;
            left: 50%; 
            transform: translate(-50%, -50%);
            color:white; 
            max-width:800px; 
            width: 90%;
            padding: 10px;
            background: rgba(0,0,0,0.3);
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(2px);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.5s ease;
        }
        
        .slide-content h1 { 
            font-size:3.5rem; 
            margin-bottom:1.5rem; 
            line-height: 1.2;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }
        
        .slide-content p { 
            font-size:1.4rem; 
            margin-bottom:2rem;
            line-height: 1.6;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        
        /* Main Content Area - PERBAIKAN PENTING */
        .main-content {
            position: relative;
            z-index: 2;
            background: white;
        }
        
        #features {
            background: radial-gradient(circle at top left,
                     rgba(59,130,246,.06), transparent 55%),
                        #f9fafb;
        }
                
        /* Sections */
        .section { 
            padding:100px 0; 
            opacity: 1;
            transform: translateY(0);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .section-title p {
            font-size: 1.2rem;
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        /* Features Grid */
        .features-grid { 
            display:grid; 
            grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); 
            gap:2rem; 
        }
        
        .feature-card { 
            background:white; 
            padding:2.5rem 2rem; 
            border-radius:15px; 
            box-shadow:var(--shadow-medium); 
            text-align:center; 
            transition:all 0.4s ease; 
            border: 1px solid #f0f0f0;
        }
        
        .feature-card:hover { 
            transform:translateY(-10px); 
            box-shadow:0 20px 40px rgba(0,0,0,.15);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        
        .feature-card h3 {
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        /* Program Unggulan Text + Read More */
        .feature-card p,
        .feature-text {
            color: var(--muted);
            line-height: 1.6;
        }
        
        /* clamp teks biar rapi */
        .program-card .feature-text {
            display: -webkit-box;
            -webkit-line-clamp: 3;          /* jumlah baris awal yang ditampilkan */
            -webkit-box-orient: vertical;
            overflow: hidden;
            position: relative;
            max-height: 4.8em;
            transition: max-height .35s ease;
        }
        
        /* efek gradasi di bawah teks saat masih di-clamp */
        .program-card:not(.expanded) .feature-text::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2.2em;
            background: linear-gradient(to bottom,
                rgba(255,255,255,0),
                rgba(255,255,255,1)
            );
        }
        
        /* saat di-expand hilangkan clamp */
        .program-card.expanded .feature-text {
            -webkit-line-clamp: unset;
            max-height: 1000px; /* cukup besar untuk menampung teks penuh */
        }
        
        .feature-toggle {
            margin-top: 1rem;
            border: none;
            background: transparent;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            font-size: .95rem;
            letter-spacing: .02em;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .2rem 0;
        }
        
        .feature-toggle::after {
            content: "\f107"; /* fa-chevron-down */
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            font-size: .8rem;
            transform: translateY(1px);
            transition: transform .25s ease;
        }
        
        .program-card.expanded .feature-toggle::after {
            transform: rotate(180deg);
        }
        
        /* Sedikit modernisasi card: lebih 'soft' & hover halus */
        .feature-card {
            background: #ffffff;
            padding: 2.4rem 2rem;
            border-radius: 18px;
            box-shadow: var(--shadow-medium);
            text-align: left;
            border: 1px solid rgba(0, 0, 0, .02);
            position: relative;
            overflow: hidden;
        }
        
        /* animasi subtle glow di hover */
        .feature-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left,
                        rgba(255,255,255,.4),
                        transparent 55%);
            opacity: 0;
            pointer-events: none;
            transition: opacity .35s ease;
        }
        
        .feature-card:hover::before {
            opacity: 1;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        }
        
        /* Animasi scroll (reveal) */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        
        /* About Section */
        .about-content { 
            display:grid; 
            grid-template-columns:1fr 1fr; 
            gap:4rem; 
            align-items:center; 
        }
        
        .about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: var(--shadow-medium);
        }
        
        /* Contact & Registration */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: start;
        }
        
        .contact-info {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            padding: 2.5rem;
            border-radius: 15px;
            color: white;
            box-shadow: var(--shadow-medium);
        }
        
        .registration-form {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow-medium);
            border: 1px solid #f0f0f0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }
        
        .btn-primary {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* Card Grid untuk Artikel & Event */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid #f0f0f0;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .card-img {
            height: 200px;
            width: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        
        .card-img.no-image {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .card-img.no-image i {
            font-size: 3rem;
            opacity: 0.7;
        }
        
        .card-content {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .card-content h3 {
            color: var(--primary);
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
            line-height: 1.4;
        }
        
        .card-content p {
            color: var(--text);
            margin-bottom: 1rem;
            flex: 1;
            line-height: 1.6;
        }
        
        .card-content small {
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 4rem 0 2rem;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 2rem;
        }
        
        footer h3 {
            color: white;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        footer p {
            color: #bdc3c7;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        footer a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }
        
        footer a:hover {
            color: var(--primary);
            transform: translateX(5px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #95a5a6;
            font-size: 0.9rem;
        }
        
        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: var(--shadow-medium);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        /* Contact Items */
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }
        
        .contact-item:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        
        .contact-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .contact-icon i {
            color: white;
            font-size: 1.3rem;
        }
        
        .contact-text .label {
            font-size: 0.9rem;
            color: #bdc3c7;
            margin-bottom: 5px;
        }
        
        .contact-text p {
            color: white;
            margin: 0;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        /* Social Links */
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            transform: translateY(-3px) scale(1.1);
            background: white;
            color: var(--primary);
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
            
            .contact-grid {
                gap: 3rem;
            }
            
            .slide-content h1 {
                font-size: 2.8rem;
            }
            
            .slide-content p {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-slider {
                height: 70vh;
            }
            
            .slide-content {
                padding: 20px;
                width: 95%;
            }
            
            .slide-content h1 { 
                font-size: 2.2rem; 
            }
            
            .slide-content p { 
                font-size: 1.1rem; 
            }
            
            .brand { 
                font-size: 1.4rem; 
            }
            
            .brand-logo { 
                height: 30px; 
            }
            
            .nav-menu { 
                display:none; 
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: white;
                box-shadow: 0 10px 20px rgba(0,0,0,.1);
                padding: 0;
                gap: 0;
                max-height: 80vh;
                overflow-y: auto;
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .nav-item {
                border-bottom: 1px solid #f0f0f0;
            }
            
            .nav-item:last-child {
                border-bottom: none;
            }
            
            .nav-menu a:not(.btn) {
                display: block;
                padding: 15px 20px;
                border-bottom: none;
                font-weight: 600;
            }
            
            /* Tree Menu Mobile Styles */
            .nav-item.has-children > a {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding-right: 20px;
            }
            
            .nav-item.has-children > a::after {
                content: "▸";
                font-size: 1.1em;
                transition: transform 0.3s ease;
            }
            
            .nav-item.has-children.open > a::after {
                transform: rotate(90deg);
            }
            
            .nav-item.has-children .submenu {
                position: static;
                width: 100%;
                box-shadow: none;
                background: #f8f9fa;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
                border-radius: 0;
            }
            
            .nav-item.has-children.open .submenu {
                max-height: 300px;
            }
            
            .submenu a {
                padding: 12px 20px 12px 35px;
                border-bottom: 1px solid #e9ecef;
                font-size: 0.95em;
                color: #555;
            }
            
            .submenu a:hover {
                background: #e9ecef;
                padding-left: 40px;
            }
            
            .submenu a:last-child {
                border-bottom: none;
            }
            
            /* Button style in mobile */
            .nav-item .btn-primary {
                margin: 15px 20px;
                text-align: center;
                display: block;
                width: calc(100% - 40px);
            }
            
            .mobile-menu-icon { 
                display:block; 
            }
        }
        
        @media (max-width: 480px) {
            .registration-form {
                padding: 1.5rem;
            }
            
            .form-control {
                padding: 10px 12px;
            }
            
            .btn-primary {
                padding: 12px 20px;
            }
            
            footer {
                padding: 3rem 0 1.5rem;
            }
            
            .slide-content h1 {
                font-size: 1.8rem;
            }
            
            .slide-content p {
                font-size: 1rem;
            }
            
            .feature-card {
                padding: 2rem 1.5rem;
            }
        }
        
         /* Tree Menu Styles - TAMBAHKAN INI */
        .nav-item {
            position: relative;
        }
        
        .nav-item.has-children > a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-right: 15px;
        }
        
        .nav-item.has-children > a::after {
            content: "▾";
            margin-left: 8px;
            transition: transform 0.3s ease;
            font-size: 1.2em;
        }
        
        .nav-item.has-children.open > a::after {
            transform: rotate(180deg);
        }
        
        .submenu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 220px;
            background: white;
            box-shadow: var(--shadow-medium);
            border-radius: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .nav-item.has-children.open .submenu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .submenu a {
            display: block;
            padding: 12px 20px;
            color: var(--text);
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .submenu a:hover {
            background: #f8f9fa;
            color: var(--primary);
            padding-left: 25px;
        }
        
        .submenu a:last-child {
            border-bottom: none;
        }   
    </style>

</head>
<body>
<header>
    <div class="container nav-container">
        <div class="brand-container">
            <img src="<?=base_url('assets/img/logo.png')?>" alt="Logo" class="brand-logo">
            <div class="brand"><?=html_escape($cfg->brand_name)?></div>
        </div>
        
            <nav class="nav-menu" id="navMenu">
                <div class="nav-item">
                    <a href="#home">Home</a>
                </div>
                
                <div class="nav-item has-children">
                    <a href="#profil-madrasah">Profil Madrasah</a>
                    <div class="submenu">
                        <a href="#about">Tentang</a>
                        <a href="#features">Program</a>
                        <a href="#events">Kegiatan</a>
                    </div>
                </div>
                
                <div class="nav-item">
                    <a href="#articles">Artikel</a>
                </div>
                
                <div class="nav-item">
                    <a href="#contact">Kontak</a>
                </div>
                
                <div class="nav-item">
                    <a href="<?=site_url('/login')?>" class="btn btn-primary">Masuk</a>
                </div>
            </nav>
                    
        <div class="mobile-menu-icon" id="mobileMenuIcon">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>

<section class="hero-slider" id="home">
    <?php if(!empty($slider)): ?>
        <?php foreach($slider as $index => $slide): ?>
            <div class="slide <?=$index === 0 ? 'active' : ''?>" 
                 style="background-image:url('<?=base_url($slide->image)?>')">
                <div class="slide-content">
                    <h1><?=html_escape($slide->title)?></h1>
                    <p><?=html_escape($slide->subtitle)?></p>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="slide active" style="background:var(--gradient); display:flex; align-items:center; justify-content:center;">
            <div class="slide-content" style="background:none; text-align:center;">
                <h1><?=html_escape($cfg->hero_title)?></h1>
                <p><?=html_escape($cfg->hero_subtitle)?></p>
                <a href="<?=site_url($cfg->cta_url)?>" class="btn btn-outline"><?=$cfg->cta_text?></a>
            </div>
        </div>
    <?php endif; ?>
</section>

<section id="about" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Tentang Kami</h2>
        </div>
        
        <div class="about-content">
            <div class="about-image">
                <img src="<?=base_url($cfg->hero_bg ?: 'assets/img/about.jpg')?>" alt="About Us" style="width:100%; height:500px; object-fit:cover; border-radius: 10px;">
            </div>
            <div>
                <?php if (!empty($cfg->about_text)): ?>
                    <p style="text-align: justify; line-height: 1.8; margin-bottom: 1.5rem;">
                        <?=nl2br(html_escape($cfg->about_text))?>
                    </p>
                <?php endif; ?>
                
                <?php if (!empty($cfg->vision_text) || !empty($missions)): ?>
                    <h3 style="color: var(--primary); margin: 1.5rem 0 1rem 0; font-size: 1.5rem;">Visi & Misi Kami</h3>
                    
                    <?php if (!empty($cfg->vision_text)): ?>
                        <p style="text-align: justify; line-height: 1.8; margin-bottom: 1rem;">
                            <strong>Visi :</strong> <?=nl2br(html_escape($cfg->vision_text))?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (!empty($missions)): ?>
                        <p style="margin-bottom: 0.5rem;"><strong>Misi :</strong></p>
                        <ul style="text-align: justify; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                            <?php foreach($missions as $mission): ?>
                                <li style="margin-bottom: 0.5rem; line-height: 1.6;">
                                    <?=html_escape($mission->text)?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>



<section id="features" class="section" style="background:#f8f9fa">
    <div class="container">
        <div class="section-title">
            <h2>Program Unggulan</h2>
            <p>Program-program terbaik untuk mendukung pertumbuhan siswa.</p>
        </div>
        <div class="features-grid">
            <?php foreach($features as $feature): ?>
                <div class="feature-card program-card">
                    <div class="feature-icon">
                        <i class="fas <?=$feature->icon?>"></i>
                    </div>
                    <h3><?=html_escape($feature->title)?></h3>
                    
                    <!-- teks program dengan read more -->
                    <p class="feature-text">
                        <?=html_escape($feature->text)?>
                    </p>
        
                    <button type="button" class="feature-toggle">
                        Selengkapnya
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section id="articles" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Artikel Terbaru</h2>
            <p>Berita dan informasi seputar pendidikan dan Madrasah</p>
        </div>
        <div class="card-grid">
            <?php foreach($articles as $article): ?>
                <div class="card">
                    <?php if (!empty($article->image)): ?>
                        <div class="card-img" style="background-image:url('<?=base_url($article->image)?>')"></div>
                    <?php else: ?>
                        <div class="card-img no-image">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-content">
                        <h3><?=html_escape($article->title)?></h3>
                        <p><?=character_limiter(strip_tags($article->content), 120)?></p>
                        <small><i class="fas fa-calendar-alt"></i> <?=date('d M Y', strtotime($article->published_at))?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="events" class="section" style="background:#f8f9fa">
    <div class="container">
        <div class="section-title">
            <h2>KEGIATAN</h2>
            <p>Kegiatan Siswa Siswi Matsanuda</p>
        </div>
        <div class="card-grid">
            <?php foreach($events as $event): ?>
                <div class="card">
                    <div class="card-img" style="background-image:url('<?=base_url($event->image)?>')"></div>
                    <div class="card-content">
                        <h3><?=html_escape($event->title)?></h3>
                        <p><?=html_escape($event->description)?></p>
                        <div style="display:flex; justify-content:space-between; margin-top:1rem; flex-wrap: wrap;">
                            <small><i class="fas fa-calendar"></i> <?=date('d M Y', strtotime($event->event_date))?></small>
                            <small><i class="fas fa-map-marker-alt"></i> <?=html_escape($event->location)?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="contact" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Kontak Kami</h2>
            <p>Hubungi kami sekarang</p>
        </div>
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Informasi Kontak</h3>
                
                <?php if(!empty($cfg->contact_email)): ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <div class="label">Email</div>
                        <p><?=html_escape($cfg->contact_email)?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($cfg->contact_phone)): ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-text">
                        <div class="label">Telepon</div>
                        <a href="wa.me/5285335342919"></a>
                        <p><?=html_escape($cfg->contact_phone)?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($cfg->address)): ?>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <div class="label">Alamat</div>
                        <p><?=html_escape($cfg->address)?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($cfg->contact_map_url)): ?>
                <div style="margin-top: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: white;">Lokasi Kami</h4>
                    <iframe 
                        src="<?=html_escape($cfg->contact_map_url)?>" 
                        width="100%" 
                        height="200" 
                        style="border:0; border-radius: 8px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                <?php endif; ?>
                
                <div class="social-section">
                    <h4>Ikuti Kami</h4>
                    <div class="social-links">
                        <?php if(!empty($social->facebook)): ?>
                            <a href="<?=$social->facebook?>" target="_blank" class="social-link">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($social->instagram)): ?>
                            <a href="<?=$social->instagram?>" target="_blank" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($social->youtube)): ?>
                            <a href="<?=$social->youtube?>" target="_blank" class="social-link">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($social->x)): ?>
                            <a href="<?=$social->x?>" target="_blank" class="social-link">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="registration-form">
                <h3>Hubungi kami Melalui Form di bawah ini </h3>
                <form action="<?=site_url('landing/register')?>" method="post">
                    <div class="form-group">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" class="form-control" placeholder="No. Telepon" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" class="form-control" placeholder="Pesan (opsional)" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Daftar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <h3><?=html_escape($cfg->brand_name)?></h3>
<p style="text-align: justify;"><?=character_limiter(strip_tags($cfg->about_text), 150)?></p>   
                    <div class="social-links">
                    <?php if(!empty($social->facebook)): ?>
                        <a href="<?=$social->facebook?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($social->instagram)): ?>
                        <a href="<?=$social->instagram?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($social->youtube)): ?>
                        <a href="<?=$social->youtube?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="footer-links">
                <h3>Menu Cepat</h3>
                <a href="#home">Beranda</a>
                <a href="#about">Tentang Kami</a>
                <a href="#features">Program</a>
                <a href="#articles">Artikel</a>
            </div>
            
            <div class="footer-links">
                <h3>Informasi</h3>
                <a href="#events">Kegiatan</a>
                <a href="#contact">Kontak</a>
                <a href="<?=site_url('/login')?>">Login</a>
            </div>
            
            <div class="footer-contact">
                <h3>Kontak</h3>
                <?php if(!empty($cfg->contact_email)): ?>
                    <p><i class="fas fa-envelope"></i> <?=html_escape($cfg->contact_email)?></p>
                <?php endif; ?>
                <?php if(!empty($cfg->contact_phone)): ?>
                    <p><i class="fas fa-phone"></i> <?=html_escape($cfg->contact_phone)?></p>
                <?php endif; ?>
                <?php if(!empty($cfg->address)): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?=html_escape($cfg->address)?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?=date('Y')?> <?=html_escape($cfg->brand_name)?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</a>

<script>
    // Mobile Menu Toggle
    const mobileMenuIcon = document.getElementById('mobileMenuIcon');
    const navMenu = document.getElementById('navMenu');
    
    mobileMenuIcon.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        mobileMenuIcon.innerHTML = navMenu.classList.contains('active') 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    });

    // Hero Slider
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    // Auto slide every 5 seconds
    if (slides.length > 1) {
        setInterval(nextSlide, 5000);
    }

    // Scroll Animation
    const sections = document.querySelectorAll('.section');
    
    function checkScroll() {
        sections.forEach(section => {
            const sectionTop = section.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (sectionTop < windowHeight * 0.85) {
                section.classList.add('is-visible');
            }
        });
        
        // Back to top button
        const backToTop = document.getElementById('backToTop');
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }
    
    window.addEventListener('scroll', checkScroll);
    window.addEventListener('load', checkScroll);

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Close mobile menu if open
                navMenu.classList.remove('active');
                mobileMenuIcon.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
    });

    // Form submission feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    });
</script>

<script>
    // Tree Menu Functionality - TAMBAHKAN INI
const menuItems = document.querySelectorAll('.nav-item.has-children > a');

menuItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        
        const parent = this.parentElement;
        const isOpen = parent.classList.contains('open');
        
        // Tutup semua menu yang terbuka
        document.querySelectorAll('.nav-item.has-children').forEach(el => {
            el.classList.remove('open');
        });
        
        // Buka menu yang diklik jika sebelumnya tertutup
        if (!isOpen) {
            parent.classList.add('open');
        }
    });
});

// Tutup menu jika mengklik di luar
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-item.has-children')) {
        document.querySelectorAll('.nav-item.has-children').forEach(el => {
            el.classList.remove('open');
        });
    }
});

// Tutup menu saat scroll
window.addEventListener('scroll', function() {
    document.querySelectorAll('.nav-item.has-children').forEach(el => {
        el.classList.remove('open');
    });
});
</script>

<script>
    // === Scroll reveal animation ===
const revealElements = document.querySelectorAll(
    '.feature-card, .card, .event-item, .about-content, .contact-grid'
);

if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('reveal', 'visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15
    });

    revealElements.forEach(el => {
        el.classList.add('reveal');
        revealObserver.observe(el);
    });
} else {
    // fallback kalau browser lama
    revealElements.forEach(el => el.classList.add('visible'));
}

</script>

<script>
    // === Read More Program Unggulan ===
const programCards = document.querySelectorAll('.program-card');

programCards.forEach(card => {
    const textEl = card.querySelector('.feature-text');
    const toggleBtn = card.querySelector('.feature-toggle');

    if (!textEl || !toggleBtn) return;

    const fullText = textEl.innerText.trim();

    // Kalau teks pendek, hide tombol
    if (fullText.length < 140) {
        toggleBtn.style.display = 'none';
        return;
    }

    toggleBtn.addEventListener('click', () => {
        const isExpanded = card.classList.toggle('expanded');
        toggleBtn.textContent = isExpanded ? 'Tutup' : 'Selengkapnya';
    });
});

</script>
</body>
</html>