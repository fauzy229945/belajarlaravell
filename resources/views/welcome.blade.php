<!DOCTYPE html>
<html lang="id">
<head>
    <!-- SEO Meta Tags -->
    <meta name="description" content="James Boogie - Premium Semi Military Streetwear Jacket. Desain modern, dark aesthetic, dan kualitas premium untuk tampil bold dan berbeda.">
    <meta name="keywords" content="james boogie, semi military jacket, streetwear, tactical jacket, indonesia fashion, dark aesthetic">
    <meta name="author" content="James Boogie">
    
    <!-- Open Graph untuk Social Media -->
    <meta property="og:title" content="James Boogie - Premium Semi Military Streetwear">
    <meta property="og:description" content="Jacket semi military dengan desain modern, dark aesthetic, dan detail streetwear eksklusif. Shop now!">
    <meta property="og:image" content="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?q=80&w=1200&auto=format&fit=crop">
    <meta property="og:url" content="https://jamesboogie.com">
    <meta property="og:type" content="website">
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James Boogie - Premium Semi Military Streetwear</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚔️</text></svg>">
    
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
            scroll-behavior:smooth;
        }

        body{
            background:#0d1117;
            color:white;
            overflow-x:hidden;
        }

        /* LOADING SCREEN */
        .loading{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:#0d1117;
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:9999;
            transition:1s opacity;
        }

        .loading.hidden{
            opacity:0;
            visibility:hidden;
        }

        .spinner{
            width:60px;
            height:60px;
            border:4px solid rgba(255,255,255,0.1);
            border-top:4px solid white;
            border-radius:50%;
            animation:spin 1s linear infinite;
        }

        @keyframes spin{
            0%{transform:rotate(0deg);}
            100%{transform:rotate(360deg);}
        }

        /* NAVBAR */
        nav{
            width:100%;
            padding:22px 10%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:fixed;
            top:0;
            left:0;
            z-index:1000;
            background:rgba(13,17,23,0.7);
            backdrop-filter:blur(10px);
            border-bottom:1px solid rgba(255,255,255,0.08);
            transition:0.3s;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .logo-mask{
            width:55px;
            height:55px;
            border-radius:16px;
            background:linear-gradient(135deg,#374151,#111827);
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:28px;
            box-shadow:0 0 25px rgba(255,255,255,0.08);
            transition:0.3s;
        }

        .logo-mask:hover{
            transform:scale(1.05);
            box-shadow:0 0 35px rgba(255,255,255,0.15);
        }

        .logo h1{
            font-size:26px;
            font-weight:800;
            letter-spacing:2px;
        }

        .logo span{
            color:#9ca3af;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:35px;
        }

        nav ul li a{
            color:white;
            text-decoration:none;
            font-weight:500;
            transition:0.3s;
            position:relative;
        }

        nav ul li a:hover{
            color:#9ca3af;
        }

        nav ul li a::after{
            content:'';
            position:absolute;
            width:0;
            height:2px;
            bottom:-5px;
            left:0;
            background:linear-gradient(90deg,#9ca3af,transparent);
            transition:0.3s;
        }

        nav ul li a:hover::after{
            width:100%;
        }

        .mobile-menu{
            display:none;
            font-size:28px;
            cursor:pointer;
            color:white;
            padding:5px;
        }

        /* HERO */
        .hero{
            min-height:100vh;
            padding:140px 10% 80px;
            display:flex;
            align-items:center;
            background:
            linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.8)),
            url('https://images.unsplash.com/photo-1523398002811-999ca8dec234?q=80&w=1600&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            position:relative;
        }

        .hero::before{
            content:'';
            position:absolute;
            inset:0;
            background:radial-gradient(circle at center,
            rgba(255,255,255,0.05),
            transparent 70%);
        }

        .hero-content{
            position:relative;
            z-index:2;
            max-width:700px;
            animation:fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp{
            from{
                opacity:0;
                transform:translateY(50px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .hero small{
            letter-spacing:4px;
            color:#9ca3af;
            font-size:14px;
            font-weight:500;
        }

        .hero h1{
            font-size:85px;
            line-height:1;
            margin:25px 0;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:2px;
        }

        .hero h1 span{
            color:#9ca3af;
            font-weight:700;
        }

        .hero p{
            color:#d1d5db;
            line-height:2;
            max-width:600px;
            margin-bottom:40px;
            font-size:18px;
        }

        .btn{
            display:inline-block;
            padding:18px 36px;
            background:linear-gradient(135deg, #ffffff, #f3f4f6);
            color:black;
            border-radius:16px;
            text-decoration:none;
            font-weight:600;
            font-size:16px;
            letter-spacing:1px;
            transition:0.4s;
            position:relative;
            overflow:hidden;
        }

        .btn::before{
            content:'';
            position:absolute;
            top:0;
            left:-100%;
            width:100%;
            height:100%;
            background:linear-gradient(90deg,transparent, rgba(255,255,255,0.3), transparent);
            transition:0.5s;
        }

        .btn:hover::before{
            left:100%;
        }

        .btn:hover{
            transform:translateY(-5px);
            box-shadow:0 20px 40px rgba(255,255,255,0.25);
        }

        /* SECTIONS */
        section{
            padding:120px 10%;
        }

        .title{
            font-size:50px;
            margin-bottom:80px;
            text-align:center;
            text-transform:uppercase;
            letter-spacing:2px;
            font-weight:800;
        }

        .title span{
            color:#9ca3af;
            font-weight:700;
        }

        /* PRODUCTS */
        .products{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:40px;
        }

        .product-card{
            background:#111827;
            border-radius:30px;
            overflow:hidden;
            border:1px solid rgba(255,255,255,0.06);
            transition:0.4s;
            opacity:0;
            transform:translateY(50px);
        }

        .product-card:hover{
            transform:translateY(-15px);
            box-shadow:0 30px 60px rgba(0,0,0,0.6);
        }

        .product-card img{
            width:100%;
            height:380px;
            object-fit:cover;
            transition:0.4s;
        }

        .product-card:hover img{
            transform:scale(1.05);
        }

        .product-content{
            padding:35px;
        }

        .product-content h3{
            font-size:26px;
            margin-bottom:12px;
            font-weight:700;
        }

        .product-content p{
            color:#9ca3af;
            line-height:1.8;
            margin-bottom:25px;
            font-size:16px;
        }

        .price{
            font-size:28px;
            font-weight:800;
            color:white;
        }

        .add-to-cart{
            margin-top:20px;
            padding:12px 24px;
            background:transparent;
            color:#9ca3af;
            border:2px solid rgba(255,255,255,0.1);
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
            transition:0.3s;
        }

        .add-to-cart:hover{
            background:#9ca3af;
            color:black;
            transform:translateY(-2px);
        }

        /* FEATURES */
        .features{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:40px;
        }

        .feature-box{
            background:#111827;
            padding:50px 40px;
            border-radius:28px;
            text-align:center;
            transition:0.4s;
            border:1px solid rgba(255,255,255,0.06);
            opacity:0;
            transform:translateY(50px);
        }

        .feature-box:hover{
            transform:translateY(-12px);
            box-shadow:0 25px 50px rgba(0,0,0,0.5);
        }

        .feature-box i{
            font-size:60px;
            margin-bottom:25px;
            display:block;
        }

        .feature-box h3{
            font-size:24px;
            margin-bottom:20px;
            font-weight:700;
        }

        .feature-box p{
            color:#9ca3af;
            line-height:1.8;
            font-size:16px;
        }

        /* ABOUT */
        .about{
            background:#111827;
            border-radius:35px;
            padding:70px;
            line-height:2;
            color:#d1d5db;
            border:1px solid rgba(255,255,255,0.05);
            text-align:center;
            max-width:800px;
            margin:0 auto;
            opacity:0;
            transform:translateY(50px);
        }

        .about h3{
            font-size:28px;
            margin-bottom:25px;
            color:white;
        }

        /* BANNER */
        .banner{
            padding:140px 10%;
            text-align:center;
            background:
            linear-gradient(rgba(0,0,0,0.75),rgba(0,0,0,0.8)),
            url('https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1600&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            margin:60px 0;
            border-radius:40px;
        }

        .banner h1{
            font-size:70px;
            text-transform:uppercase;
            margin-bottom:25px;
            letter-spacing:3px;
        }

        .banner p{
            color:#d1d5db;
            max-width:700px;
            margin:auto;
            line-height:2;
            margin-bottom:45px;
            font-size:20px;
        }

        /* CONTACT */
        .contact-info{
            background:#111827;
            border-radius:35px;
            padding:70px;
            text-align:center;
            border:1px solid rgba(255,255,255,0.05);
        }

        .contact-item{
            display:inline-block;
            margin:0 20px;
            font-size:24px;
            transition:0.3s;
        }

        .contact-item:hover{
            transform:translateY(-5px);
            color:#9ca3af;
        }

        /* FOOTER */
        footer{
            padding:60px 10% 40px;
            text-align:center;
            color:#9ca3af;
            border-top:1px solid rgba(255,255,255,0.06);
            font-size:14px;
        }

        /* ANIMATIONS */
        .fade-in{
            opacity:0;
            transform:translateY(50px);
            transition:0.8s;
        }

        .fade-in.visible{
            opacity:1;
            transform:translateY(0);
        }

        /* RESPONSIVE */
        @media(max-width:900px){
            nav ul{
                position:fixed;
                top:100px;
                right:-100%;
                width:80%;
                height:calc(100vh - 100px);
                background:rgba(13,17,23,0.98);
                backdrop-filter:blur(20px);
                flex-direction:column;
                justify-content:flex-start;
                align-items:center;
                padding:60px 0;
                transition:0.4s right;
                border-top:1px solid rgba(255,255,255,0.1);
            }

            nav ul.active{
                right:0;
            }

            nav ul li{
                margin:25px 0;
                opacity:0;
                transform:translateX(30px);
                animation:slideInLeft 0.3s forwards;
            }

            @keyframes slideInLeft{
                to{
                    opacity:1;
                    transform:translateX(0);
                }
            }

            .mobile-menu{
                display:block;
            }

            .hero{
                padding:120px 5% 60px;
                text-align:center;
            }

            .hero h1{
                font-size:55px;
            }

            .title{
                font-size:40px;
            }

            .banner h1{
                font-size:50px;
            }

            section{
                padding:80px 5%;
            }

            .products{
                grid-template-columns:1fr;
                gap:30px;
            }

            .product-card img{
                height:300px;
            }
        }

        @media(max-width:600px){
            .hero h1{
                font-size:45px;
            }
            
            .title{
                font-size:32px;
            }
            
            .about, .contact-info{
                padding:40px 20px;
            }
        }
    </style>
</head>

<body>
    <!-- LOADING SCREEN -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">
            <div class="logo-mask">⚔️</div>
            <h1>JAMES <span>BOOGIE</span></h1>
        </div>

        <ul id="nav-menu">
            <li><a href="#home">Home</a></li>
            <li><a href="#product">Product</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

        <i class="fas fa-bars mobile-menu" onclick="toggleMenu()"></i>
    </nav>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="hero-content">
            <small>SEMI MILITARY STREETWEAR</small>
            <h1>JAMES <span>BOOGIE</span></h1>
            <p>
                Premium semi military jacket dengan desain modern, 
                dark aesthetic, dan detail streetwear eksklusif. 
                Dibuat untuk tampil bold, elegant, dan berbeda.
            </p>
            <a href="#product" class="btn">Shop Now</a>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section id="product">
        <h1 class="title">Our <span>Collection</span></h1>
        <div class="products">
            <div class="product-card fade-in">
                <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?q=80&w=1200&auto=format&fit=crop" alt="Shadow Tactical Jacket">
                <div class="product-content">
                    <h3>Shadow Tactical</h3>
                    <p>Jaket semi military dengan detail tactical modern dan material premium anti air.</p>
                    <div class="price">Rp 599.000</div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>

            <div class="product-card fade-in">
                <img src="https://images.unsplash.com/photo-1503341504253-dff4815485f1?q=80&w=1200&auto=format&fit=crop" alt="Night Raider Jacket">
                <div class="product-content">
                    <h3>Night Raider</h3>
                    <p>Desain dark streetwear dengan nuansa elegant tactical dan multiple pockets.</p>
                    <div class="price">Rp 749.000</div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>

            <div class="product-card fade-in">
                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200&auto=format&fit=crop" alt="Urban Warrior Jacket">
                <div class="product-content">
                    <h3>Urban Warrior</h3>
                    <p>Jaket premium untuk gaya urban dan futuristic dengan zipper premium YKK.</p>
                    <div class="price">Rp 899.000</div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section>
        <h1 class="title">Why <span>Choose Us</span></h1>
        <div class="features">
            <div class="feature-box fade-in">
                <i class="fas fa-shield-alt"></i>
                <h3>Premium Quality</h3>
                <p>Material premium anti air dan nyaman digunakan sehari-hari dengan jahitan double stitch.</p>
            </div>

            <div class="feature-box fade-in">
                <i class="fas fa-bolt"></i>
                <h3>Modern Style</h3>
                <p>Desain modern semi military dengan nuansa streetwear yang timeless dan versatile.</p>
            </div>

            <div class="feature-box fade-in">
                <i class="fas fa-fire"></i>
                <h3>Exclusive Design</h3>
                <p>Tampilan eksklusif limited edition untuk gaya yang lebih berkarakter dan standout.</p>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about">
        <h1 class="title">About <span>Brand</span></h1>
        <div class="about fade-in">
            <h3>James Boogie</h3>
            <p>
                James Boogie adalah brand fashion Indonesia dengan konsep semi military 
                dan dark streetwear aesthetic. Kami menghadirkan jacket dengan desain 
                modern, detail elegan, dan kualitas premium untuk menciptakan karakter 
                yang bold dan berbeda di setiap penampilan Anda.
            </p>
        </div>
    </section>

    <!-- BANNER -->
    <section class="banner">
        <h1>Built For Modern Warrior</h1>
        <p>
            Style bukan hanya tentang pakaian. Ini tentang identitas, 
            karakter, dan cara tampil berbeda di tengah keramaian.
        </p>
        <a href="#product" class="btn">Explore Collection</a>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <h1 class="title">Contact <span>Us</span></h1>
        <div class="contact-info fade-in">
            <div class="contact-item">
                <i class="fas fa-envelope"></i><br>
                jamesboogie@email.com
            </div>
            <div class="contact-item">
                <i class="fab fa-instagram"></i><br>
                @jamesboogie
            </div>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i><br>
                Indonesia
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 JAMES BOOGIE • ALL RIGHTS RESERVED</p>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
        // Loading Screen
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loading').classList.add('hidden');
            }, 1500);
        });

        // Mobile Menu Toggle
        function toggleMenu() {
            const navUl = document.getElementById('nav-menu');
            navUl.classList.toggle('active');
        }

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(13,17,23,0.95)';
                nav.style.backdropFilter = 'blur(20px)';
            } else {
                nav.style.background = 'rgba(13,17,23,0.7)';
                nav.style.backdropFilter = 'blur(10px)';
            }
        });

        // Smooth Scroll untuk Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Close mobile menu
                document.getElementById('nav-menu').classList.remove('active');
            });
        });

        // Fade In Animation on Scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Add to Cart Functionality
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const productName = this.parentElement.querySelector('h3').textContent;
                const price = this.parentElement.querySelector('.price').textContent;
                
                // Simple notification
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position:fixed;
                    top:20px;
                    right:20px;
                    background:#10b981;
                    color:white;
                    padding:15px 25px;
                    border-radius:10px;
                    z-index:10000;
                    font-weight:600;
                    box-shadow:0 10px 30px rgba(16,185,129,0.4);
                    transform:translateX(400px);
                    transition:0.4s;
                `;
                notification.innerHTML = `
                    <i class="fas fa-check"></i>
                    ${productName} ditambahkan ke cart!
                `;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            });
        });

        // Parallax Effect untuk Hero & Banner
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero');
            const banner = document.querySelector('.banner');
            
            if(hero) hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            if(banner) banner.style.transform = `translateY(${scrolled * 0.3}px)`;
        });
    </script>
</body>
</html>