<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karya Indah Jaya - Toko Bangunan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #f97316; /* Orange for order button */
            --dark: #1e293b;
            --light: #f8f9fa;
            --white: #ffffff;
            --text: #334155;
            --text-light: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            color: var(--text);
            background-color: var(--white);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            z-index: 1000;
            transition: 0.3s ease;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--dark);
            text-decoration: none;
        }

        .navbar-brand span {
            color: var(--primary);
        }

        .navbar-nav {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .navbar-nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            transition: 0.3s;
        }

        .navbar-nav a:hover {
            color: var(--primary);
        }

        /* General Section Layout */
        section {
            padding: 100px 50px 80px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 50px;
        }

        .section-title span {
            color: var(--primary);
        }

        /* Buttons */
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-orange {
            background-color: var(--secondary);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
        }

        .btn-orange:hover {
            background-color: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.4);
        }

        /* Profil Section */
        #profil {
            background-color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
        }

        .profil-container {
            display: flex;
            align-items: center;
            gap: 50px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .profil-image {
            flex: 1;
            background: var(--light);
            padding: 20px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            position: relative;
        }

        .profil-image img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .profil-content {
            flex: 1;
        }

        .profil-content h1 {
            font-size: 3rem;
            color: var(--dark);
            margin-bottom: 20px;
            line-height: 1.2;
            font-weight: 800;
        }

        .profil-content h1 span {
            color: var(--primary);
        }

        .profil-content p {
            font-size: 1.1rem;
            color: var(--text-light);
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* Produk Section */
        #produk {
            background-color: var(--light);
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Product Card styling */
        .product-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .product-card .img-wrapper {
            width: 100%;
            height: 200px;
            background-color: #f1f5f9;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-card .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s ease;
        }

        .product-card:hover .img-wrapper img {
            transform: scale(1.05);
        }

        .product-card h3 {
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .product-card p.price {
            color: var(--primary);
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            flex: 1;
        }
        
        .product-card p.price span {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Footer / Contact */
        #contact {
            background-color: var(--dark);
            color: var(--white);
            padding: 80px 50px;
            text-align: center;
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .footer-content h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .footer-content p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }

        .contact-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
        }

        .contact-item .icon-wrapper {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
            transition: 0.3s;
        }

        .contact-item:hover .icon-wrapper {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-5px);
        }

        .contact-item h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--white);
        }

        .contact-item span {
            color: rgba(255,255,255,0.7);
            transition: 0.3s;
        }

        .contact-item:hover span {
            color: var(--white);
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .profil-container {
                flex-direction: column;
            }
            .contact-info {
                flex-direction: column;
                gap: 20px;
            }
            .navbar {
                padding: 15px 20px;
            }
            section {
                padding: 80px 20px 60px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="#" class="navbar-brand">KARYA INDAH <span>JAYA</span></a>
        <ul class="navbar-nav">
            <li><a href="#profil">Profil</a></li>
            <li><a href="#produk">Produk</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    @yield('content')

    <section id="contact">
        <div class="footer-content">
            <h2>Hubungi Kami</h2>
            <p>Punya pertanyaan atau butuh bantuan untuk memilih material bangunan? Jangan ragu untuk menghubungi kami.</p>
            
            <div class="contact-info">
                <a href="https://wa.me/6287872928553" target="_blank" class="contact-item">
                    <div class="icon-wrapper">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h4>WhatsApp</h4>
                    <span>0878-7292-8553</span>
                </a>
                <a href="mailto:karya.indah.jaya@gmail.com" class="contact-item">
                    <div class="icon-wrapper">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email</h4>
                    <span>karya.indah.jaya@gmail.com</span>
                </a>
                <a href="https://www.google.com/maps/search/?api=1&query=Toko+Bangunan+Karya+Indah+Jaya" target="_blank" class="contact-item">
                    <div class="icon-wrapper">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Lokasi</h4>
                    <span>Toko Karya Indah Jaya</span>
                </a>
            </div>

            <div class="copyright">
                &copy; {{ date('Y') }} Karya Indah Jaya. All rights reserved.
            </div>
        </div>
    </section>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const headerOffset = 70;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                }
            });
        });
    </script>
</body>
</html>
