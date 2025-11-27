<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo get_option('company_website_title');?> | <?php echo get_option('company_website_subtitle');?>.</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Sacramento&display=swap" rel="stylesheet">

    
    <!-- Bootstrap 5.0.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
      <?php wp_head(); ?>
    <style>
        .main-title{
            width: 60%;
            display: block;
            margin: 20px auto
        }
        .about-title-image{
            width: 50%;
            display: block;
            margin: 20px auto
        }
        .podcast-title-image{
             width: 50%;
            display: block;
            margin: 20px auto
        }
        .the-host-title-image{
            width: 60%;
            display: block;
            margin-top: 20px;
        }
      .join-title-image{
         width: 70%;
         display: block;
      }
      .slider-section {
    padding: 60px 0;
    position: relative;
    max-width: 1500px;
    margin: 0 auto;
}
button:hover {
    margin:auto;
    display:block;
    border: 3px solid #FE4EAC;
}

/* Slider base */
.celebrities-slider { position: relative; }

/* Slide wrapper */
.celebrity {
    position: relative;
    padding: 0 20px;
    transition: all 0.3s;
}

.podcast-item:hover {
  background: #f8f9fa;
  transition: 0.2s;
}

.podcast-item img {
  width: 80px;
  height: 80px;
  object-fit: cover;
}


/* Slide image */
.celebrity img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    filter: grayscale(100%);
    transition: 0.4s ease;
}

/* Overlay */
.celebrity:after {
    content: "";
    position: absolute;
    left: 20px;
    right: 20px;
    bottom: 0;
    height: 45%;
    background: linear-gradient(180deg, transparent, rgba(0,0,0,0.85));
    pointer-events: none;
}

/* Title */
.celebrity h3 {
    position: absolute;
    bottom: 120px;
    left: 20px;
    right: 20px;
    text-align: center;
    font-size: 26px;
    font-weight: 600;
    margin: 0;
    opacity: 0.8;
    transition: 0.3s;
}

/* ACTIVE SLIDE EFFECT */
.slick-center  {
    transform: scale(1.12);
    filter: grayscale(0%);
    border: 3px solid #FE4EAC;
}
.slick-active button {
    margin:auto;
    display:block;
}
.slick-active button:hover {
    margin:auto;
    display:block;
    border: 3px solid #FE4EAC;
}

.slick-center:after { opacity: 0; }

/* ===== PODCAST BUTTON ===== */
.listen-btn {
    position: absolute;
    bottom: 65px;
    left: 50%;
    transform: translateX(-50%);
    background: #d9a645;
    padding: 12px 28px;
    font-size: 16px;
    color: #000;
    font-weight: 700;
    border-radius: 30px;
    text-decoration: none;
    opacity: 0;
    transition: 0.35s;
}

/* Show only for center slide */
.slick-center .listen-btn {
    opacity: 1;
    transform: translateX(-50%) translateY(-4px);
}

/* ===== SOCIAL ICONS ===== */
.social-icons {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 18px;
    opacity: 0;
    transition: 0.35s;
}

.social-icons img {
    width: 32px;
    height: 32px;
    filter: brightness(0) invert(1);
    transition: 0.3s;
}

.social-icons img:hover {
    filter: brightness(1) invert(0);
}

/* Show ONLY on active center slide */
.slick-center .social-icons {
    opacity: 1;
    transform: translateX(-50%) translateY(2px);
}

/* ===== ARROWS ===== */
.celebrities-slider .slick-prev,
.celebrities-slider .slick-next {
    position: absolute;
    left: -80px;
    z-index: 20;
    background: none;
    border: none;
    cursor: pointer;
}

.celebrities-slider .slick-prev { top: 45%; }
.celebrities-slider .slick-next { top: 55%; }

.celebrities-slider .slick-prev img,
.celebrities-slider .slick-next img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    border: 2px solid #d9a645;
    padding: 12px;
    transition: 0.3s;
}

.celebrities-slider .slick-prev:hover img,
.celebrities-slider .slick-next:hover img {
    background: #d9a645;
}

.slick-prev:before,
.slick-next:before { display: none; }

/* ============================
   Custom Navbar CSS for markup
   ============================ */

/* Main container / background */
.main-nav {
    background: #fff;
    border-bottom: 1px solid #eee;
    z-index: 999;
}

/* Brand */
.main-nav .navbar-brand {
    color: #e91e63 !important; /* text-pink */
    font-weight: 700;
    font-size: 1.8rem;
    text-decoration: none;
}

/* Toggler (hamburger) */
.main-nav .navbar-toggler {
    border: none;
    padding: .25rem .5rem;
}

/* Custom hamburger visible on white bg using linear-gradient for 3 bars */
.main-nav .navbar-toggler-icon {
    display: inline-block;
    width: 30px;
    height: 18px;
    background-image:
      linear-gradient(#222 0 0),
      linear-gradient(#222 0 0),
      linear-gradient(#222 0 0);
    background-size: 100% 2px;
    background-repeat: no-repeat;
    background-position: 0 0, 0 50%, 0 100%;
    vertical-align: middle;
}

/* Navbar nav (ul) */
.main-nav .navbar-nav {
    display: flex;
    align-items: center;
    gap: 1.4rem; /* spacing between menu items */
    margin: 0 auto; /* center the menu (desktop) */
    padding-left: 0;
    list-style: none;
}

/* Remove default WP menu li styling and ensure proper block anchors */
.main-nav .navbar-nav li {
    list-style: none;
}

.main-nav .navbar-nav a {
    color: #222;
    font-weight: 600;
    text-decoration: none;
    padding: .25rem .25rem;
    display: inline-block;
    transition: color .15s ease, transform .08s ease;
}

/* Hover and focus */
.main-nav .navbar-nav a:hover,
.main-nav .navbar-nav a:focus {
    color: #e91e63;
    transform: translateY(-1px);
}

/* Active / current item */
.main-nav .current-menu-item > a,
.main-nav .current_page_item > a,
.main-nav .navbar-nav .current-menu-ancestor > a {
    color: #e91e63 !important;
}

/* Listen buttons */
.main-nav .listen-btn {
    border-width: 2px;
    transition: background .15s ease, color .15s ease;
}

/* Hover effect */
.main-nav .listen-btn:hover {
    background: #000;
    color: #fff !important;
    border-color: #000;
}

/* ============================
   Duplicate LISTEN button handling
   - inside-menu: li.menu-button (present in your menu)
   - outside: the separate <a class="listen-btn"> after collapse
   We will: show outside button on large screens, show inside-button on small screens
   ============================ */

/* Default: both visible, then override in media queries below */
.main-nav .navbar-nav li.menu-button {
    display: flex;
    align-items: center;
}

/* Hide list-style bullet if any (defensive) */
.main-nav .navbar-nav li.menu-button .btn {
    white-space: nowrap;
}

/* ============================
   Responsive rules
   ============================ */

/* Desktop / large screens (Bootstrap lg starts at 992px) */
@media (min-width: 992px) {
    /* Center the menu and keep brand left and external LISTEN visible */
    .main-nav .navbar-nav {
        flex-direction: row;
    }

    /* Ensure the external LISTEN button is visible */
    .main-nav > .container > .listen-btn {
        display: inline-block;
    }

    /* Make sure collapse wrapper doesn't take too much width on large screens */
    .main-nav .collapse.navbar-collapse {
        display: flex !important;
        justify-content: center;
    }
}

/* Mobile / small screens */
@media (max-width: 991.98px) {
    /* Stack menu vertically inside collapse */
    .main-nav .navbar-nav {
        flex-direction: column;
        align-items: stretch;
        gap: .6rem;
        width: 100%;
        padding: 0.5rem 0;
    }

    .main-nav .navbar-nav a {
        padding: .65rem 1rem;
        width: 100%;
    }

    /* Show in-menu LISTEN button (mobile) */
    .main-nav .navbar-nav li.menu-button {
        display: flex !important;
        justify-content: center;
        margin-top: .25rem;
    }

    /* Hide the external LISTEN button (we'll use the one inside the menu) */
    .main-nav > .container > .listen-btn {
        display: none !important;
    }

    /* Give brand some breathing room */
    .main-nav .navbar-brand {
        margin-right: 1rem;
    }
}

/* Small visual polish: reduce gap for very narrow screens */
@media (max-width: 480px) {
    .main-nav .navbar-brand { font-size: 1.4rem; }
    .main-nav .navbar-nav { gap: .4rem; }
    .main-nav .navbar-nav a { font-size: .95rem; }
}

/* Utility: if you want to force show only external or only internal LISTEN change these */
/* .main-nav .navbar-nav li.menu-button { display:none !important; }  /* hide in-menu */
/* .main-nav > .container > .listen-btn { display:none !important; }  /* hide external */


    </style>
  
</head>
<body>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
</button>



<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg py-3 main-nav">
    <div class="container d-flex justify-content-between align-items-center">

        <a class="navbar-brand fw-bold fs-3 text-pink" href="<?php echo home_url(); ?>">
            <img src="<?php echo bloginfo('template_url');?>/images/logo.webp" style="width:200px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="menu">
            <?php
                wp_nav_menu([
                    'theme_location'  => 'primary',       // register this in functions.php
                    'container'       => false,
                    'menu_class'      => 'navbar-nav mb-2 mb-lg-0 gap-4 fw-semibold',
                    'fallback_cb'     => '__return_false',
                    'depth'           => 2,
                   // 'walker'          => new WP_Bootstrap_Navwalker(), // optional if using a navwalker
                ]);
            ?>
        </div>


    </div>
</nav>

<style>
    /* Modern Header Styles */
    .modern-header-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 4rem;
        align-items: center;
        min-height: 100vh;
    }
    
    .hero-main {
        padding: 2rem 0;
    }
    
    .hero-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        padding: 0.5rem 1rem;
        margin-bottom: 2rem;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .badge-divider {
        width: 1px;
        height: 12px;
        background: rgba(255, 255, 255, 0.3);
        margin: 0 0.75rem;
    }
    
    .modern-hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .text-accent {
        background: linear-gradient(135deg, #8b5cf6 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .modern-hero-subtitle {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2.5rem;
        max-width: 500px;
    }
    
    .hero-actions {
        display: flex;
        gap: 1rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
        width: 400px;
        margin: auto;
    }
    
    .btn-modern-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: none;
        color: white;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
    }
    
    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(79, 70, 229, 0.4);
    }
    
    .btn-shine {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: 0.5s;
    }
    
    .btn-modern-primary:hover .btn-shine {
        left: 100%;
    }
    
    .btn-modern-secondary {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .btn-modern-secondary:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        border-color: rgba(255, 255, 255, 0.3);
    }
    
    .hero-stats {
        display: flex;
        gap: 2rem;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #ffffff, #e0e7ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stat-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 0.25rem;
    }
    
    /* Feature Cards Grid */
    .feature-cards-grid {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .feature-card-modern {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .feature-card-modern:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.25);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    
    .feature-icon-modern {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.25rem;
        color: white;
    }
    
    .feature-card-modern h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: white;
    }
    
    .feature-card-modern p {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.5;
        margin: 0;
    }
    
    .feature-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, transparent, rgba(79, 70, 229, 0.1), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .feature-card-modern:hover .feature-glow {
        opacity: 1;
    }
    
    /* Scroll Indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        z-index: 2;
    }
    
    .scroll-text {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 0.5rem;
    }
    
    .scroll-arrow {
        animation: bounce 2s infinite;
        color: rgba(255, 255, 255, 0.8);
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
        .modern-header-content {
            grid-template-columns: 1fr;
            gap: 2rem;
            text-align: center;
        }
        
        .modern-hero-title {
            font-size: 2.5rem;
        }
        
        .modern-hero-subtitle {
            margin: 0 auto 2.5rem;
        }
        
        .hero-actions {
            justify-content: center;
        }
        
        .hero-stats {
            justify-content: center;
        }
        
        .feature-cards-grid {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .feature-card-modern {
            flex: 1;
            min-width: 250px;
            max-width: 300px;
        }
    }
    
    @media (max-width: 768px) {
        .modern-header-content {
            padding: 0 1rem;
        }
        
        .modern-hero-title {
            font-size: 2rem;
        }
        
        .modern-hero-subtitle {
            font-size: 1.1rem;
        }
        
        .hero-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-modern-primary,
        .btn-modern-secondary {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }
        
        .hero-stats {
            gap: 1.5rem;
        }
        
        .feature-cards-grid {
            flex-direction: column;
        }
        
        .feature-card-modern {
            max-width: 100%;
        }
    }
</style>