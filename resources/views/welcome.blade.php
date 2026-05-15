<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="description" content="James Boogie - Premium Semi Military Streetwear Jacket.">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James Boogie - Premium Semi Military Streetwear</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Orbitron:wght@400;600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        :root {
            --space-dark: #04050d;
            --accent-cyan: #4fc3f7;
            --accent-violet: #7c4dff;
            --accent-pink: #e040fb;
            --text-muted: #8892b0;
            --text-light: #ccd6f6;
        }

        body {
            background: var(--space-dark);
            color: white;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

        #space-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* LOADING */
        .loading {
            position: fixed; inset: 0;
            background: var(--space-dark);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            z-index: 9999;
            transition: opacity 1s, visibility 1s;
            gap: 24px;
        }
        .loading.hidden { opacity: 0; visibility: hidden; }
        .loading-logo {
            font-family: 'Orbitron', monospace;
            font-size: 22px; font-weight: 800;
            letter-spacing: 6px; color: var(--accent-cyan);
            animation: pulseGlow 2s ease-in-out infinite;
        }
        @keyframes pulseGlow {
            0%,100% { opacity: 0.6; }
            50% { opacity: 1; text-shadow: 0 0 30px var(--accent-cyan); }
        }
        .loading-bar-outer {
            width: 200px; height: 2px;
            background: rgba(255,255,255,0.08); border-radius: 2px; overflow: hidden;
        }
        .loading-bar-inner {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-violet), var(--accent-cyan));
            animation: loadProg 1.8s ease-in-out forwards;
        }
        @keyframes loadProg { from { width:0% } to { width:100% } }

        /* NAVBAR */
        nav {
            width: 100%; padding: 18px 8%;
            display: flex; justify-content: space-between; align-items: center;
            position: fixed; top: 0; left: 0; z-index: 1000;
            background: rgba(4,5,13,0.5);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(79,195,247,0.1);
            transition: 0.4s;
        }
        nav.scrolled { background: rgba(4,5,13,0.92); }

        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-icon { width: 50px; height: 50px; flex-shrink: 0; }
        .logo-icon svg { width: 100%; height: 100%; }
        .logo-text { display: flex; flex-direction: column; line-height: 1.15; }
        .logo-text .brand {
            font-family: 'Orbitron', monospace;
            font-size: 17px; font-weight: 900; letter-spacing: 3px; color: white;
        }
        .logo-text .sub {
            font-size: 8.5px; letter-spacing: 3.5px;
            color: var(--accent-cyan); font-weight: 500; text-transform: uppercase;
        }

        nav ul { display: flex; list-style: none; gap: 36px; }
        nav ul li a {
            color: var(--text-muted); text-decoration: none;
            font-size: 12px; font-weight: 500; letter-spacing: 1.5px; text-transform: uppercase;
            transition: 0.3s; position: relative;
        }
        nav ul li a:hover { color: var(--accent-cyan); }
        nav ul li a::after {
            content: ''; position: absolute;
            bottom: -6px; left: 0; width: 0; height: 1px;
            background: var(--accent-cyan);
            transition: 0.3s; box-shadow: 0 0 8px var(--accent-cyan);
        }
        nav ul li a:hover::after { width: 100%; }
        .mobile-menu { display: none; font-size: 22px; cursor: pointer; color: var(--text-muted); }

        /* HERO */
        .hero { min-height: 100vh; position: relative; display: flex; align-items: center; overflow: hidden; }
        .hero-slides { position: absolute; inset: 0; }
        .hero-slide {
            position: absolute; inset: 0;
            background-size: cover; background-position: center top;
            opacity: 0; transition: opacity 1.4s ease;
        }
        .hero-slide.active { opacity: 1; }
        .hero-slide::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(105deg, rgba(4,5,13,0.93) 0%, rgba(4,5,13,0.65) 55%, rgba(4,5,13,0.15) 100%);
        }
        .hero-slide-1 { background-image: url('https://vps.jamesboogie.com/wp-content/uploads/2026/04/desktop1-scaled.jpeg'); }
        .hero-slide-2 { background-image: url('https://vps.jamesboogie.com/wp-content/uploads/2026/04/desktop2-scaled.jpeg'); }

        .hero-content {
            position: relative; z-index: 2;
            padding: 160px 8% 80px; max-width: 720px;
            animation: fadeUp 1.2s ease-out;
        }
        @keyframes fadeUp { from { opacity:0; transform:translateY(60px); } to { opacity:1; transform:translateY(0); } }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 7px 18px; border: 1px solid rgba(79,195,247,0.3);
            border-radius: 50px; background: rgba(79,195,247,0.06);
            font-size: 10px; letter-spacing: 4px; color: var(--accent-cyan);
            font-weight: 600; text-transform: uppercase; margin-bottom: 26px;
        }

        .hero h1 {
            font-family: 'Orbitron', monospace;
            font-size: 76px; line-height: 0.95; font-weight: 900;
            text-transform: uppercase; letter-spacing: 2px; margin-bottom: 26px;
        }
        .hero h1 .l1 { display: block; color: white; }
        .hero h1 .l2 {
            display: block;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-violet));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        .hero p {
            color: var(--text-muted); line-height: 1.9;
            max-width: 540px; margin-bottom: 42px; font-size: 15px;
        }

        .hero-actions { display: flex; gap: 14px; align-items: center; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 15px 32px;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-violet));
            color: white; border-radius: 14px; text-decoration: none;
            font-weight: 700; font-size: 14px; letter-spacing: 0.5px;
            transition: 0.4s; position: relative; overflow: hidden;
        }
        .btn-primary::before {
            content: ''; position: absolute; top:0; left:-100%; width:100%; height:100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: 0.5s;
        }
        .btn-primary:hover::before { left: 100%; }
        .btn-primary:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(79,195,247,0.3); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 15px 26px; background: transparent;
            color: var(--text-light); border: 1px solid rgba(255,255,255,0.14);
            border-radius: 14px; text-decoration: none;
            font-weight: 500; font-size: 14px; transition: 0.3s;
        }
        .btn-ghost:hover { border-color: var(--accent-cyan); color: var(--accent-cyan); background: rgba(79,195,247,0.05); }

        .hero-dots { position: absolute; bottom: 36px; left: 8%; z-index: 3; display: flex; gap: 10px; }
        .hero-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.22); cursor: pointer; transition: 0.3s; }
        .hero-dot.active { background: var(--accent-cyan); width: 26px; border-radius: 4px; box-shadow: 0 0 12px var(--accent-cyan); }

        /* SECTIONS */
        section { padding: 110px 8%; position: relative; z-index: 1; }
        .section-label {
            font-size: 10px; letter-spacing: 5px; color: var(--accent-cyan);
            text-transform: uppercase; font-weight: 600; text-align: center; margin-bottom: 12px;
        }
        .title {
            font-family: 'Orbitron', monospace;
            font-size: 42px; font-weight: 800; margin-bottom: 64px;
            text-align: center; text-transform: uppercase; letter-spacing: 2px;
        }
        .title span {
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-violet));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        /* PRODUCTS */
        .products { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }

        .product-card {
            background: rgba(8,13,26,0.72); border-radius: 22px; overflow: hidden;
            border: 1px solid rgba(79,195,247,0.1); transition: 0.4s;
            backdrop-filter: blur(10px); opacity: 0; transform: translateY(50px);
        }
        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5), 0 0 50px rgba(79,195,247,0.07);
            border-color: rgba(79,195,247,0.25);
        }
        .product-card .img-wrapper { width: 100%; height: 350px; overflow: hidden; position: relative; }
        .product-card .img-wrapper::after {
            content: ''; position: absolute; bottom:0; left:0; width:100%; height:35%;
            background: linear-gradient(to top, rgba(8,13,26,0.9), transparent);
        }
        .product-card img { width:100%; height:100%; object-fit:cover; object-position:top; transition:0.5s; }
        .product-card:hover img { transform: scale(1.06); }

        .product-content { padding: 26px 28px 30px; }
        .product-sku { font-size: 9px; letter-spacing: 3px; color: var(--accent-cyan); font-weight: 600; text-transform: uppercase; margin-bottom: 7px; }
        .product-content h3 { font-size: 20px; font-weight: 700; margin-bottom: 9px; color: white; }
        .product-content p { color: var(--text-muted); line-height: 1.7; margin-bottom: 20px; font-size: 13px; }
        .product-footer { display: flex; align-items: center; justify-content: space-between; }
        .price { font-family: 'Orbitron', monospace; font-size: 20px; font-weight: 700; color: white; }
        .add-to-cart {
            padding: 9px 20px; background: transparent; color: var(--accent-cyan);
            border: 1px solid rgba(79,195,247,0.3); border-radius: 10px;
            cursor: pointer; font-weight: 600; font-size: 12px; font-family: 'Poppins', sans-serif;
            transition: 0.3s; letter-spacing: 0.5px;
        }
        .add-to-cart:hover { background: var(--accent-cyan); color: var(--space-dark); box-shadow: 0 0 22px rgba(79,195,247,0.4); }

        /* FEATURES */
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 22px; }
        .feature-box {
            background: rgba(8,13,26,0.62); padding: 42px 32px; border-radius: 20px; text-align: center;
            transition: 0.4s; border: 1px solid rgba(124,77,255,0.1); backdrop-filter: blur(10px);
            opacity: 0; transform: translateY(50px); position: relative; overflow: hidden;
        }
        .feature-box::before {
            content: ''; position: absolute; top:-50%; left:-50%; width:200%; height:200%;
            background: radial-gradient(circle at center, rgba(124,77,255,0.08), transparent 60%);
            opacity: 0; transition: 0.4s;
        }
        .feature-box:hover::before { opacity: 1; }
        .feature-box:hover { transform: translateY(-10px); border-color: rgba(124,77,255,0.28); }
        .feature-icon {
            width: 64px; height: 64px; border-radius: 18px; margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(124,77,255,0.18), rgba(79,195,247,0.08));
            border: 1px solid rgba(124,77,255,0.22);
            display: flex; align-items: center; justify-content: center; font-size: 26px;
            position: relative; z-index: 1;
        }
        .feature-box h3 { font-size: 19px; margin-bottom: 12px; font-weight: 700; color: white; position: relative; z-index: 1; }
        .feature-box p { color: var(--text-muted); line-height: 1.8; font-size: 13px; position: relative; z-index: 1; }

        /* ABOUT */
        .about-wrap {
            max-width: 800px; margin: 0 auto;
            background: rgba(8,13,26,0.65); border: 1px solid rgba(79,195,247,0.12);
            border-radius: 26px; padding: 60px 68px; text-align: center;
            backdrop-filter: blur(14px); position: relative; overflow: hidden;
            opacity: 0; transform: translateY(40px); transition: 0.8s;
        }
        .about-wrap::before {
            content: ''; position: absolute; top:-80px; left:50%; transform:translateX(-50%);
            width:380px; height:380px;
            background: radial-gradient(circle, rgba(124,77,255,0.07), transparent 70%);
            pointer-events: none;
        }
        .about-wrap h3 { font-family: 'Orbitron', monospace; font-size: 24px; margin-bottom: 20px; color: white; }
        .about-wrap p { color: var(--text-muted); line-height: 2; font-size: 14px; }

        /* BANNER */
        .banner { padding: 120px 8%; text-align: center; position: relative; overflow: hidden; margin: 40px 0; border-radius: 32px; }
        .banner-bg {
            position: absolute; inset: 0;
            background-image: url('https://vps.jamesboogie.com/wp-content/uploads/2026/04/h4-scaled.jpeg');
            background-size: cover; background-position: center top;
        }
        .banner::before { content: ''; position: absolute; inset: 0; background: rgba(4,5,13,0.8); z-index: 1; }
        .banner-content { position: relative; z-index: 2; }
        .banner h1 { font-family: 'Orbitron', monospace; font-size: 54px; text-transform: uppercase; margin-bottom: 20px; letter-spacing: 3px; line-height: 1.1; }
        .banner h1 span {
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-violet), var(--accent-pink));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .banner p { color: var(--text-muted); max-width: 600px; margin: 0 auto 40px; line-height: 2; font-size: 16px; }

        /* CONTACT */
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; max-width: 760px; margin: 0 auto; }
        .contact-card {
            background: rgba(8,13,26,0.62); border: 1px solid rgba(79,195,247,0.1);
            border-radius: 18px; padding: 32px 20px; text-align: center;
            transition: 0.3s; backdrop-filter: blur(10px); opacity: 0; transform: translateY(30px);
        }
        .contact-card:hover { border-color: rgba(79,195,247,0.3); transform: translateY(-6px); }
        .contact-card i { font-size: 28px; color: var(--accent-cyan); margin-bottom: 14px; display: block; }
        .contact-card .label { font-size: 9px; letter-spacing: 3px; color: var(--accent-violet); text-transform: uppercase; font-weight: 600; margin-bottom: 7px; }
        .contact-card .value { color: var(--text-light); font-size: 13px; }

        /* FOOTER */
        footer {
            padding: 44px 8% 32px; text-align: center; color: var(--text-muted);
            border-top: 1px solid rgba(79,195,247,0.07); font-size: 11px; letter-spacing: 2px;
            text-transform: uppercase; position: relative; z-index: 1;
        }

        /* FADE IN */
        .fade-in { opacity: 0; transform: translateY(50px); transition: 0.8s cubic-bezier(0.16,1,0.3,1); }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* RESPONSIVE */
        @media(max-width:900px) {
            nav ul {
                position: fixed; top:80px; right:-100%; width:72%;
                height:calc(100vh - 80px); background:rgba(4,5,13,0.97); backdrop-filter:blur(20px);
                flex-direction:column; justify-content:flex-start; align-items:center;
                padding:48px 0; transition:0.4s right; border-left:1px solid rgba(79,195,247,0.1);
            }
            nav ul.active { right: 0; }
            nav ul li { margin: 18px 0; }
            .mobile-menu { display: block; }
            .hero h1 { font-size: 50px; }
            .title { font-size: 30px; }
            .banner h1 { font-size: 36px; }
            section { padding: 80px 5%; }
            .about-wrap { padding: 42px 26px; }
            .hero-content { padding: 130px 5% 60px; }
            .hero-slide-1 { background-image: url('https://vps.jamesboogie.com/wp-content/uploads/2026/04/h1-scaled.jpeg'); }
            .hero-slide-2 { background-image: url('https://vps.jamesboogie.com/wp-content/uploads/2026/04/h3-scaled.jpeg'); }
        }
        @media(max-width:600px) {
            .hero h1 { font-size: 36px; }
            .title { font-size: 24px; }
            .hero-actions { flex-direction: column; align-items: flex-start; }
            .banner h1 { font-size: 28px; }
        }
    </style>
</head>
<body>

    <canvas id="space-canvas"></canvas>

    <div class="loading" id="loading">
        <div class="loading-logo">JAMES BOOGIE</div>
        <div class="loading-bar-outer"><div class="loading-bar-inner"></div></div>
    </div>

    <nav id="navbar">
        <a href="#home" class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="g1" x1="0" y1="0" x2="52" y2="52" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#4fc3f7"/>
                            <stop offset="100%" stop-color="#7c4dff"/>
                        </linearGradient>
                        <linearGradient id="g2" x1="52" y1="0" x2="0" y2="52" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#7c4dff" stop-opacity="0.35"/>
                            <stop offset="100%" stop-color="#4fc3f7" stop-opacity="0.08"/>
                        </linearGradient>
                    </defs>
                    <polygon points="26,3 47,14.5 47,37.5 26,49 5,37.5 5,14.5" fill="url(#g2)" stroke="url(#g1)" stroke-width="1.2"/>
                    <circle cx="26" cy="26" r="14" fill="none" stroke="url(#g1)" stroke-width="0.7" stroke-dasharray="3 2"/>
                    <path d="M26 12 L28.2 23.2 L39 26 L28.2 28.8 L26 40 L23.8 28.8 L13 26 L23.8 23.2 Z" fill="url(#g1)" opacity="0.92"/>
                    <circle cx="26" cy="26" r="3.2" fill="#4fc3f7"/>
                    <circle cx="26" cy="5" r="1.4" fill="#7c4dff" opacity="0.75"/>
                    <circle cx="26" cy="47" r="1.4" fill="#7c4dff" opacity="0.75"/>
                    <circle cx="7" cy="15.5" r="1.4" fill="#4fc3f7" opacity="0.7"/>
                    <circle cx="45" cy="36.5" r="1.4" fill="#4fc3f7" opacity="0.7"/>
                    <circle cx="45" cy="15.5" r="1" fill="#e040fb" opacity="0.6"/>
                    <circle cx="7" cy="36.5" r="1" fill="#e040fb" opacity="0.6"/>
                </svg>
            </div>
            <div class="logo-text">
                <span class="brand">JAMES BOOGIE</span>
                <span class="sub">Pop Military Streetwear</span>
            </div>
        </a>

        <ul id="nav-menu">
            <li><a href="#home">Home</a></li>
            <li><a href="#product">Product</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="fas fa-bars mobile-menu" onclick="toggleMenu()"></i>
    </nav>

    <section class="hero" id="home">
        <div class="hero-slides">
            <div class="hero-slide hero-slide-1 active"></div>
            <div class="hero-slide hero-slide-2"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-star"></i> Semi Military Streetwear</div>
            <h1>
                <span class="l1">JAMES</span>
                <span class="l2">BOOGIE</span>
            </h1>
            <p>Premium semi military jacket dengan desain modern, dark aesthetic, dan detail streetwear eksklusif. Dibuat untuk tampil bold, elegant, dan berbeda.</p>
            <div class="hero-actions">
                <a href="#product" class="btn-primary"><i class="fas fa-rocket"></i> Shop Now</a>
                <a href="#about" class="btn-ghost">Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="hero-dots">
            <div class="hero-dot active" onclick="goToSlide(0)"></div>
            <div class="hero-dot" onclick="goToSlide(1)"></div>
        </div>
    </section>

    <section id="product">
        <p class="section-label">— Collection —</p>
        <h1 class="title">Our <span>Collection</span></h1>
        <div class="products">
            <div class="product-card fade-in">
                <div class="img-wrapper">
                    <img src="https://vps.jamesboogie.com/wp-content/uploads/2026/04/h2-scaled.jpeg" alt="PT026 Nylon Light Grey" loading="lazy">
                </div>
                <div class="product-content">
                    <div class="product-sku">PT'026 — HD053</div>
                    <h3>Nylon Light Grey</h3>
                    <p>Jaket semi military dengan detail tactical modern dan material nylon premium anti air.</p>
                    <div class="product-footer">
                        <div class="price">Rp 950K</div>
                        <button class="add-to-cart">Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="product-card fade-in">
                <div class="img-wrapper">
                    <img src="https://vps.jamesboogie.com/wp-content/uploads/2026/04/h5-scaled.jpeg" alt="PT026 Nylon Royal Azzure" loading="lazy">
                </div>
                <div class="product-content">
                    <div class="product-sku">PT'026 — HD062</div>
                    <h3>Nylon Royal Azzure</h3>
                    <p>Desain dark streetwear dengan nuansa elegant tactical dan multiple pockets premium.</p>
                    <div class="product-footer">
                        <div class="price">Rp 900K</div>
                        <button class="add-to-cart">Add to Cart</button>
                    </div>
                </div>
            </div>
            <div class="product-card fade-in">
                <div class="img-wrapper">
                    <img src="https://vps.jamesboogie.com/wp-content/uploads/2026/04/h6-scaled.jpeg" alt="LF026 Cowax Darkmoss Green" loading="lazy">
                </div>
                <div class="product-content">
                    <div class="product-sku">LF'026 — MT034</div>
                    <h3>Cowax Darkmoss Green</h3>
                    <p>Jaket premium untuk gaya urban dan futuristic dengan material Cowax eksklusif.</p>
                    <div class="product-footer">
                        <div class="price">Rp 1.45Jt</div>
                        <button class="add-to-cart">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <p class="section-label">— Keunggulan —</p>
        <h1 class="title">Why <span>Choose Us</span></h1>
        <div class="features">
            <div class="feature-box fade-in">
                <div class="feature-icon">🛡️</div>
                <h3>Premium Quality</h3>
                <p>Material premium anti air dan nyaman digunakan sehari-hari dengan jahitan double stitch berkualitas tinggi.</p>
            </div>
            <div class="feature-box fade-in">
                <div class="feature-icon">⚡</div>
                <h3>Modern Style</h3>
                <p>Desain modern semi military dengan nuansa streetwear yang timeless, versatile, dan selalu relevan.</p>
            </div>
            <div class="feature-box fade-in">
                <div class="feature-icon">🔥</div>
                <h3>Exclusive Design</h3>
                <p>Tampilan eksklusif limited edition untuk gaya yang lebih berkarakter, standout, dan tak tertandingi.</p>
            </div>
        </div>
    </section>

    <section id="about">
        <p class="section-label">— Brand Story —</p>
        <h1 class="title">About <span>Brand</span></h1>
        <div class="about-wrap fade-in">
            <h3>James Boogie</h3>
            <p>James Boogie adalah brand fashion Indonesia dengan konsep semi military dan dark streetwear aesthetic. Kami menghadirkan jacket dengan desain modern, detail elegan, dan kualitas premium. Terinspirasi dari fashion militer, seni, musik, dan budaya urban kontemporer untuk menciptakan karakter yang bold dan berbeda.</p>
        </div>
    </section>

    <section class="banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <h1>Built For <span>Modern Warrior</span></h1>
            <p>Style bukan hanya tentang pakaian. Ini tentang identitas, karakter, dan cara tampil berbeda di tengah keramaian.</p>
            <a href="#product" class="btn-primary"><i class="fas fa-satellite"></i> Explore Collection</a>
        </div>
    </section>

    <section id="contact">
        <p class="section-label">— Get In Touch —</p>
        <h1 class="title">Contact <span>Us</span></h1>
        <div class="contact-grid">
            <div class="contact-card fade-in">
                <i class="fas fa-envelope"></i>
                <div class="label">Email</div>
                <div class="value">jamesboogie@email.com</div>
            </div>
            <div class="contact-card fade-in">
                <i class="fab fa-instagram"></i>
                <div class="label">Instagram</div>
                <div class="value">@jamesboogie</div>
            </div>
            <div class="contact-card fade-in">
                <i class="fas fa-map-marker-alt"></i>
                <div class="label">Location</div>
                <div class="value">Bandung, Indonesia</div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 James Boogie &nbsp;•&nbsp; All Rights Reserved</p>
    </footer>

    <script>
    // SPACE CANVAS
    (function(){
        const cv = document.getElementById('space-canvas');
        const cx = cv.getContext('2d');

        function resize(){
            cv.width = window.innerWidth || document.documentElement.clientWidth || 800;
            cv.height = window.innerHeight || document.documentElement.clientHeight || 600;
        }
        resize();

        // Stars
        const stars = Array.from({length:300}, () => ({
            x: Math.random(), y: Math.random(),
            r: Math.random()*1.6+0.2,
            a: Math.random()*0.7+0.2,
            ts: Math.random()*0.018+0.004,
            to: Math.random()*Math.PI*2
        }));

        // Shooting stars
        const shoots = [];
        function addShoot(){
            if(shoots.length<3 && Math.random()<0.012){
                shoots.push({ x:Math.random()*cv.width, y:Math.random()*cv.height*0.5,
                    vx:(Math.random()*4+3)*(Math.random()<0.5?1:-1),
                    vy:Math.random()*2+1, len:Math.random()*90+40, life:1 });
            }
        }

        // Nebula (pre-rendered offscreen)
        const nv = document.createElement('canvas');
        function buildNeb(){
            const w = cv.width || window.innerWidth || 800;
            const h = cv.height || window.innerHeight || 600;
            nv.width = w; nv.height = h;
            const nc = nv.getContext('2d');
            nc.clearRect(0,0,w,h);
            [
                {x:0.15,y:0.22,r:0.38,c:'rgba(124,77,255,0.065)'},
                {x:0.78,y:0.58,r:0.42,c:'rgba(79,195,247,0.055)'},
                {x:0.5,y:0.88,r:0.32,c:'rgba(224,64,251,0.04)'},
                {x:0.88,y:0.12,r:0.28,c:'rgba(79,195,247,0.045)'},
                {x:0.3,y:0.65,r:0.25,c:'rgba(124,77,255,0.04)'},
            ].forEach(n=>{
                const g=nc.createRadialGradient(n.x*w,n.y*h,0,n.x*w,n.y*h,n.r*Math.max(w,h));
                g.addColorStop(0,n.c); g.addColorStop(1,'transparent');
                nc.fillStyle=g; nc.fillRect(0,0,w,h);
            });
        }
        buildNeb();
        window.addEventListener('resize',()=>{ resize(); buildNeb(); });

        let t=0;
        function draw(){
            t++;
            cx.fillStyle='#04050d';
            cx.fillRect(0,0,cv.width,cv.height);
            if(nv.width>0 && nv.height>0) cx.drawImage(nv,0,0);

            // Stars
            stars.forEach(s=>{
                const tw=Math.sin(t*s.ts+s.to)*0.28+0.72;
                cx.save();
                cx.globalAlpha=s.a*tw;
                cx.fillStyle=s.r>1.2?'#b0c8ff':'#ffffff';
                cx.beginPath();
                cx.arc(s.x*cv.width,s.y*cv.height,s.r,0,Math.PI*2);
                cx.fill();
                if(s.r>1.1){
                    const g=cx.createRadialGradient(s.x*cv.width,s.y*cv.height,0,s.x*cv.width,s.y*cv.height,s.r*5);
                    g.addColorStop(0,`rgba(176,200,255,${0.1*tw})`);
                    g.addColorStop(1,'transparent');
                    cx.fillStyle=g;
                    cx.beginPath(); cx.arc(s.x*cv.width,s.y*cv.height,s.r*5,0,Math.PI*2); cx.fill();
                }
                cx.restore();
            });

            // Shooting stars
            addShoot();
            for(let i=shoots.length-1;i>=0;i--){
                const s=shoots[i];
                s.x+=s.vx; s.y+=s.vy; s.life-=0.016;
                if(s.life<=0||s.x<0||s.x>cv.width||s.y>cv.height){ shoots.splice(i,1); continue; }
                const ang=Math.atan2(s.vy,s.vx);
                const tx=s.x-Math.cos(ang)*s.len, ty=s.y-Math.sin(ang)*s.len;
                const g=cx.createLinearGradient(tx,ty,s.x,s.y);
                g.addColorStop(0,'transparent');
                g.addColorStop(1,`rgba(200,230,255,${s.life})`);
                cx.save(); cx.globalAlpha=s.life;
                cx.strokeStyle=g; cx.lineWidth=1.5;
                cx.beginPath(); cx.moveTo(tx,ty); cx.lineTo(s.x,s.y); cx.stroke();
                cx.restore();
            }
            requestAnimationFrame(draw);
        }
        draw();
    })();

    // LOADING
    window.addEventListener('load', ()=>{ setTimeout(()=>{ document.getElementById('loading').classList.add('hidden'); }, 2000); });

    // NAVBAR
    function toggleMenu(){ document.getElementById('nav-menu').classList.toggle('active'); }
    window.addEventListener('scroll', ()=>{
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY>80);
    });

    // SMOOTH SCROLL
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
        a.addEventListener('click', e=>{
            e.preventDefault();
            const t=document.querySelector(a.getAttribute('href'));
            if(t) t.scrollIntoView({behavior:'smooth',block:'start'});
            document.getElementById('nav-menu').classList.remove('active');
        });
    });

    // HERO SLIDER
    let cur=0;
    const slides=document.querySelectorAll('.hero-slide');
    const dots=document.querySelectorAll('.hero-dot');
    function goToSlide(i){ slides[cur].classList.remove('active'); dots[cur].classList.remove('active'); cur=i; slides[cur].classList.add('active'); dots[cur].classList.add('active'); }
    setInterval(()=>goToSlide((cur+1)%slides.length), 6000);

    // FADE IN
    const obs=new IntersectionObserver(entries=>{
        entries.forEach((e,idx)=>{ if(e.isIntersecting) setTimeout(()=>e.target.classList.add('visible'), idx*90); });
    },{threshold:0.1, rootMargin:'0px 0px -40px 0px'});
    document.querySelectorAll('.fade-in').forEach(el=>obs.observe(el));

    // ADD TO CART
    document.querySelectorAll('.add-to-cart').forEach(btn=>{
        btn.addEventListener('click',function(){
            const name=this.closest('.product-content').querySelector('h3').textContent;
            const n=document.createElement('div');
            n.style.cssText='position:fixed;top:24px;right:24px;background:linear-gradient(135deg,#4fc3f7,#7c4dff);color:white;padding:13px 20px;border-radius:13px;z-index:10000;font-weight:600;font-size:13px;font-family:Poppins,sans-serif;box-shadow:0 12px 40px rgba(79,195,247,0.35);transform:translateX(120%);transition:0.4s;display:flex;align-items:center;gap:9px;';
            n.innerHTML='<i class="fas fa-check-circle"></i> '+name+' ditambahkan!';
            document.body.appendChild(n);
            requestAnimationFrame(()=>{ n.style.transform='translateX(0)'; });
            setTimeout(()=>{ n.style.transform='translateX(120%)'; setTimeout(()=>n.remove(),400); }, 2800);
        });
    });
    </script>
</body>
</html>