<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trisaka Aircond - Spesialis AC Jogja</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ==================== ROOT VARIABLES ==================== */
        :root {
            --primary-black: #0a0a0a;
            --secondary-black: #1a1a1a;
            --dark-gray: #2a2a2a;
            --medium-gray: #3a3a3a;
            --light-gray: #4a4a4a;
            --primary-gold: #D4AF37;
            --light-gold: #F4E5B1;
            --dark-gold: #B8941E;
            --white: #ffffff;
            --text-gray: #b0b0b0;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
            
            --font-primary: 'Poppins', sans-serif;
            --transition: all 0.3s ease;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.5);
            --shadow-gold: 0 4px 16px rgba(212, 175, 55, 0.3);
        }

        /* ==================== RESET & BASE ==================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--primary-black);
            color: var(--white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        /* ==================== TYPOGRAPHY ==================== */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.2;
        }

        .text-gold {
            color: var(--primary-gold);
        }

        .text-outline {
            -webkit-text-stroke: 2px var(--primary-gold);
            -webkit-text-fill-color: transparent;
        }

        /* ==================== CONTAINER ==================== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ==================== BUTTONS ==================== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border: none;
            border-radius: 50px;
            font-family: var(--font-primary);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            color: var(--primary-black);
            box-shadow: var(--shadow-gold);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            border: 2px solid var(--primary-gold);
        }

        .btn-secondary:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
        }

        .btn-lg {
            padding: 16px 36px;
            font-size: 18px;
        }

        /* ==================== NAVIGATION ==================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 15px 0;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(10, 10, 10, 0.98);
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-gold);
        }

        .logo i {
            font-size: 36px;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .logo small {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-gray);
        }

        .nav-menu {
            display: flex;
            gap: 35px;
            align-items: center;
        }

        .nav-link {
            font-weight: 500;
            font-size: 15px;
            transition: var(--transition);
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: var(--transition);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-gold);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--primary-gold);
            transition: var(--transition);
            border-radius: 3px;
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-image: url('https://instagram.fjog3-1.fna.fbcdn.net/v/t51.82787-19/641155932_17949533205098439_6433442320170815886_n.jpg?efg=eyJ2ZW5jb2RlX3RhZyI6InByb2ZpbGVfcGljLmRqYW5nby4xMDgwLmMyIn0&_nc_ht=instagram.fjog3-1.fna.fbcdn.net&_nc_cat=103&_nc_oc=Q6cZ2gFkz5PA4uc1br0rtsSk4vvCzf-o5jvIECFjD_BlPFo8S-ffrw1i_6p-BiwNfKSa52QAnJbcdbuGNHwX2JOzegkX&_nc_ohc=gwSm69IRKuIQ7kNvwHVcSJs&_nc_gid=Q9S8mNtMnCci8NeyLQOJ7w&edm=AP4sbd4BAAAA&ccb=7-5&oh=00_Af2LbFd9SvvtGh8NyPqq-uGsVVSyKyq6csn4yigQWLxBIg&oe=69F95B6A&_nc_sid=7a9f4b');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.85), rgba(26, 26, 26, 0.75));
            z-index: 0;
        }

        /* Animated Background Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: var(--primary-gold);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-duration: 15s;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 60px;
            height: 60px;
            left: 70%;
            animation-duration: 20s;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            width: 100px;
            height: 100px;
            left: 40%;
            animation-duration: 25s;
            animation-delay: 4s;
        }

        .particle:nth-child(4) {
            width: 50px;
            height: 50px;
            left: 80%;
            animation-duration: 18s;
            animation-delay: 1s;
        }

        .particle:nth-child(5) {
            width: 70px;
            height: 70px;
            left: 20%;
            animation-duration: 22s;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.15;
            }
            90% {
                opacity: 0.15;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 100px 20px;
        }

        .hero-title {
            font-size: 72px;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
        }

        .hero-subtitle {
            font-size: 24px;
            color: var(--white);
            margin-bottom: 40px;
            animation: fadeInUp 1s ease 0.2s backwards;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
            animation: fadeInUp 1s ease 0.4s backwards;
        }

        .hero-stats {
            display: flex;
            gap: 60px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.6s backwards;
        }

        .stat-item {
            text-align: center;
            transition: var(--transition);
            background: rgba(0, 0, 0, 0.5);
            padding: 20px 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .stat-item:hover {
            transform: scale(1.1);
            background: rgba(212, 175, 55, 0.2);
        }

        .stat-item i {
            font-size: 48px;
            color: var(--primary-gold);
            margin-bottom: 10px;
        }

        .stat-item h3 {
            font-size: 36px;
            color: var(--primary-gold);
            margin-bottom: 5px;
            counter-reset: num var(--num);
        }

        .stat-item p {
            color: var(--white);
            font-size: 14px;
        }

        /* ==================== SECTIONS ==================== */
        section {
            padding: 100px 0;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-tag {
            display: inline-block;
            background: var(--medium-gray);
            color: var(--primary-gold);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .section-title {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .section-subtitle {
            font-size: 18px;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* ==================== ABOUT SECTION ==================== */
        .about {
            background: var(--secondary-black);
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image {
            position: relative;
        }

        .image-wrapper {
            width: 100%;
            aspect-ratio: 1;
            background: linear-gradient(135deg, var(--dark-gray), var(--medium-gray));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        .image-wrapper::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent,
                rgba(212, 175, 55, 0.3),
                transparent 30%
            );
            animation: rotateGradient 6s linear infinite;
            z-index: 1;
        }

        @keyframes rotateGradient {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .image-wrapper i {
            font-size: 200px;
            color: var(--primary-gold);
            opacity: 0.3;
            z-index: 2;
            animation: bounce 3s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .experience-badge {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow-gold);
            animation: float-badge 3s ease-in-out infinite;
            z-index: 3;
        }

        @keyframes float-badge {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .experience-badge h3 {
            font-size: 48px;
            color: var(--primary-black);
        }

        .experience-badge p {
            color: var(--primary-black);
            font-size: 14px;
            font-weight: 600;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .feature-item {
            display: flex;
            gap: 20px;
            align-items: start;
            opacity: 0;
            transform: translateX(-50px);
            animation: slideInLeft 0.6s ease forwards;
        }

        .feature-item:nth-child(1) { animation-delay: 0.1s; }
        .feature-item:nth-child(2) { animation-delay: 0.2s; }
        .feature-item:nth-child(3) { animation-delay: 0.3s; }
        .feature-item:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .feature-icon {
            background: var(--medium-gray);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .feature-item:hover .feature-icon {
            background: var(--primary-gold);
            transform: rotate(360deg);
        }

        .feature-icon i {
            font-size: 28px;
            color: var(--primary-gold);
            transition: var(--transition);
        }

        .feature-item:hover .feature-icon i {
            color: var(--primary-black);
        }

        .feature-content h4 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .feature-content p {
            color: var(--text-gray);
            font-size: 15px;
        }

        /* ==================== SERVICES SECTION ==================== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: var(--secondary-black);
            border: 2px solid var(--dark-gray);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
            transition: var(--transition);
        }

        .service-card:hover::before {
            left: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: var(--shadow-gold);
        }

        .service-card.featured {
            border-color: var(--primary-gold);
            background: linear-gradient(135deg, var(--secondary-black), var(--dark-gray));
        }

        .featured-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-gold);
            color: var(--primary-black);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            animation: wiggle 1s ease-in-out infinite;
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }

        .service-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
            background: var(--medium-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .service-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            opacity: 0;
            position: absolute;
        }

        .service-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--primary-gold);
            opacity: 0;
            transform: scale(0);
            transition: var(--transition);
        }

        .service-card:hover .service-icon::after {
            opacity: 1;
            transform: scale(1);
        }

        .service-icon i {
            font-size: 48px;
            color: var(--primary-gold);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .service-card:hover .service-icon i {
            color: var(--primary-black);
            transform: scale(1.2);
        }

        .service-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .service-card > p {
            color: var(--text-gray);
            margin-bottom: 20px;
        }

        .service-features {
            text-align: left;
            margin-bottom: 25px;
        }

        .service-features li {
            padding: 8px 0;
            color: var(--text-gray);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }

        .service-features li:hover {
            color: var(--primary-gold);
            padding-left: 10px;
        }

        .service-features li i {
            color: var(--primary-gold);
        }

        .service-btn {
            display: inline-block;
            background: var(--medium-gray);
            color: var(--primary-gold);
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .service-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: var(--primary-gold);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }

        .service-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .service-btn span {
            position: relative;
            z-index: 1;
        }

        .service-btn:hover {
            color: var(--primary-black);
        }

        /* ==================== PRODUCTS SECTION ==================== */
        .products {
            background: var(--secondary-black);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--primary-black);
            border: 2px solid var(--dark-gray);
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: var(--primary-gold);
            box-shadow: var(--shadow-gold);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--success);
            color: var(--white);
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            z-index: 1;
            animation: pulse 2s infinite;
        }

        .product-badge.second {
            background: var(--warning);
        }

        .product-badge.special {
            background: var(--danger);
        }

        .product-image {
            height: 250px;
            background: var(--dark-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(212, 175, 55, 0.1), transparent);
            animation: shimmer 3s infinite;
            z-index: 1;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .product-image i {
            font-size: 100px;
            color: var(--primary-gold);
            opacity: 0.5;
            animation: float 3s ease-in-out infinite;
            position: relative;
            z-index: 2;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .product-info {
            padding: 25px;
        }

        .product-info h4 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .product-brand {
            color: var(--text-gray);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .product-price {
            margin-bottom: 20px;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-gold);
        }

        .product-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: var(--medium-gray);
            color: var(--primary-gold);
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: var(--transition);
        }

        .product-btn:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: scale(1.05);
        }

        /* ==================== TESTIMONIALS ==================== */
        .testimonials {
            background: var(--primary-black);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            background: var(--secondary-black);
            border: 2px solid var(--dark-gray);
            border-radius: 20px;
            padding: 35px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            right: 20px;
            font-size: 150px;
            color: var(--primary-gold);
            opacity: 0.1;
            font-family: Georgia, serif;
        }

        .testimonial-card:hover {
            border-color: var(--primary-gold);
            box-shadow: var(--shadow-gold);
            transform: scale(1.03);
        }

        .rating {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
        }

        .rating i {
            color: var(--primary-gold);
            font-size: 18px;
            animation: starPop 0.5s ease;
        }

        .rating i:nth-child(1) { animation-delay: 0.1s; }
        .rating i:nth-child(2) { animation-delay: 0.2s; }
        .rating i:nth-child(3) { animation-delay: 0.3s; }
        .rating i:nth-child(4) { animation-delay: 0.4s; }
        .rating i:nth-child(5) { animation-delay: 0.5s; }

        @keyframes starPop {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .testimonial-text {
            color: var(--text-gray);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 25px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-avatar i {
            font-size: 28px;
            color: var(--primary-black);
        }

        .author-info h5 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .author-info p {
            color: var(--text-gray);
            font-size: 14px;
        }

        /* ==================== CTA SECTION ==================== */
        .cta {
            background: linear-gradient(135deg, var(--dark-gold), var(--primary-gold));
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -250px;
            right: -250px;
            animation: float 6s ease-in-out infinite;
        }

        .cta-content {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 42px;
            color: var(--primary-black);
            margin-bottom: 15px;
        }

        .cta p {
            font-size: 20px;
            color: var(--primary-black);
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* ==================== CONTACT SECTION ==================== */
        .contact {
            background: var(--secondary-black);
        }

        .contact-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 900px;
            margin: 0 auto;
        }

        .contact-card {
            background: var(--dark-gray);
            border: 2px solid var(--medium-gray);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
            transform: scale(0);
            transition: var(--transition);
        }

        .contact-card:hover::before {
            transform: scale(1);
        }

        .contact-card:hover {
            border-color: var(--primary-gold);
            transform: translateY(-10px);
            box-shadow: var(--shadow-gold);
        }

        .contact-icon-wrapper {
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
            background: var(--medium-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: var(--transition);
            overflow: hidden;
        }

        .contact-icon-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            opacity: 0;
            position: absolute;
        }

        .contact-card:hover .contact-icon-wrapper {
            background: var(--primary-gold);
            transform: scale(1.1) rotate(360deg);
        }

        .contact-icon-wrapper i {
            font-size: 48px;
            color: var(--primary-gold);
            transition: var(--transition);
        }

        .contact-card:hover .contact-icon-wrapper i {
            color: var(--primary-black);
        }

        .contact-card h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .contact-card p {
            color: var(--text-gray);
            margin-bottom: 20px;
            font-size: 15px;
        }

        .contact-card .contact-info {
            font-size: 18px;
            color: var(--primary-gold);
            font-weight: 600;
            margin-bottom: 20px;
        }

        .contact-card .btn {
            width: 100%;
            justify-content: center;
        }

        /* ==================== FOOTER ==================== */
        .footer {
            background: var(--primary-black);
            border-top: 2px solid var(--dark-gray);
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h4 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--primary-gold);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .footer-logo i {
            font-size: 32px;
            color: var(--primary-gold);
        }

        .footer-section p {
            color: var(--text-gray);
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            background: var(--medium-gray);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateY(-5px) rotate(360deg);
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: var(--text-gray);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-section ul li a:hover {
            color: var(--primary-gold);
            padding-left: 5px;
        }

        .contact-list li {
            display: flex;
            align-items: start;
            gap: 12px;
            margin-bottom: 15px;
        }

        .contact-list i {
            color: var(--primary-gold);
            margin-top: 3px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--dark-gray);
            color: var(--text-gray);
        }

        .footer-bottom p {
            margin-bottom: 5px;
        }

        .footer-bottom i {
            color: var(--primary-gold);
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.2); }
            50% { transform: scale(1); }
        }

        /* ==================== WHATSAPP FLOAT ==================== */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: var(--white);
            box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
            z-index: 999;
            transition: var(--transition);
            animation: bounce-wa 2s infinite;
        }

        @keyframes bounce-wa {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }

        /* ==================== SCROLL TO TOP ==================== */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: var(--medium-gray);
            border: 2px solid var(--primary-gold);
            border-radius: 12px;
            color: var(--primary-gold);
            font-size: 20px;
            cursor: pointer;
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            z-index: 999;
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateY(-5px);
        }

        /* ==================== ANIMATIONS ==================== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .about-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background: rgba(10, 10, 10, 0.98);
                flex-direction: column;
                padding: 40px 20px;
                transition: var(--transition);
                align-items: flex-start;
            }
            
            .nav-menu.active {
                left: 0;
            }
            
            .hamburger {
                display: flex;
            }
            
            .hero {
                background-attachment: scroll;
            }

            .hero-title {
                font-size: 42px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-stats {
                gap: 30px;
            }
            
            .section-title {
                font-size: 36px;
            }
            
            .services-grid,
            .products-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }

            /* Mobile Performance - Disable heavy animations */
            .particle {
                display: none;
            }

            .image-wrapper::before {
                animation: none;
            }

            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 32px;
            }
            
            .stat-item h3 {
                font-size: 28px;
            }
            
            .section-title {
                font-size: 28px;
            }

            .cta h2 {
                font-size: 28px;
            }

            /* Further optimize for very small screens */
            .service-icon,
            .contact-icon-wrapper {
                width: 80px;
                height: 80px;
            }

            .service-icon i,
            .contact-icon-wrapper i {
                font-size: 36px;
            }
        }

        /* Reduce motion for users who prefer it */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <i class="fas fa-snowflake"></i>
                    <span>TRISAKA</span>
                    <small>AIRCOND</small>
                </div>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link active">Home</a></li>
                    <li><a href="#about" class="nav-link">Tentang</a></li>
                    <li><a href="#services" class="nav-link">Layanan</a></li>
                    <li><a href="#products" class="nav-link">Produk</a></li>
                    <li><a href="#contact" class="nav-link">Kontak</a></li>
                </ul>
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="text-gold">Kontraktor AC</span> Profesional<br>
                    <span class="text-outline">Jogja</span>
                </h1>
                <p class="hero-subtitle">Spesialis Perawatan, Instalasi & Penjualan AC Berkualitas</p>
                <div class="hero-buttons">
                    <a href="https://wa.me/6282124223959" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i> Hubungi Kami
                    </a>
                    <a href="#services" class="btn btn-secondary">
                        <i class="fas fa-info-circle"></i> Lihat Layanan
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <h3>500+</h3>
                        <p>Pelanggan Puas</p>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-tools"></i>
                        <h3>1000+</h3>
                        <p>AC Terservice</p>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-award"></i>
                        <h3>5 Tahun</h3>
                        <p>Pengalaman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Tentang Kami</span>
                <h2 class="section-title">Mengapa Memilih <span class="text-gold">Trisaka Aircond?</span></h2>
                <p class="section-subtitle">Kami adalah spesialis AC terpercaya di Jogja dengan layanan profesional</p>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <div class="image-wrapper">
                        <img src="https://instagram.fjog3-1.fna.fbcdn.net/v/t51.82787-19/641155932_17949533205098439_6433442320170815886_n.jpg?efg=eyJ2ZW5jb2RlX3RhZyI6InByb2ZpbGVfcGljLmRqYW5nby4xMDgwLmMyIn0&_nc_ht=instagram.fjog3-1.fna.fbcdn.net&_nc_cat=103&_nc_oc=Q6cZ2gFkz5PA4uc1br0rtsSk4vvCzf-o5jvIECFjD_BlPFo8S-ffrw1i_6p-BiwNfKSa52QAnJbcdbuGNHwX2JOzegkX&_nc_ohc=gwSm69IRKuIQ7kNvwHVcSJs&_nc_gid=Q9S8mNtMnCci8NeyLQOJ7w&edm=AP4sbd4BAAAA&ccb=7-5&oh=00_Af2LbFd9SvvtGh8NyPqq-uGsVVSyKyq6csn4yigQWLxBIg&oe=69F95B6A&_nc_sid=7a9f4b" alt="Trisaka Aircond">
                    </div>
                    <div class="experience-badge">
                        <h3>5+</h3>
                        <p>Tahun Pengalaman</p>
                    </div>
                </div>
                <div class="about-text">
                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Teknisi Bersertifikat</h4>
                                <p>Tim teknisi profesional dan berpengalaman</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Harga Kompetitif</h4>
                                <p>Harga terjangkau dengan kualitas terbaik</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Garansi Layanan</h4>
                                <p>Garansi service untuk kepuasan pelanggan</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Respon Cepat</h4>
                                <p>Siap melayani 24/7 untuk kebutuhan darurat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Layanan Kami</span>
                <h2 class="section-title">Layanan <span class="text-gold">Profesional</span></h2>
                <p class="section-subtitle">Berbagai layanan AC untuk kebutuhan Anda</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Service AC</h3>
                    <p>Perbaikan dan perawatan AC segala merk</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Diagnosa Kerusakan</li>
                        <li><i class="fas fa-check"></i> Perbaikan Komponen</li>
                        <li><i class="fas fa-check"></i> Garansi Service</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20pesan%20layanan%20*Service%20AC*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>

                <div class="service-card featured">
                    <div class="featured-badge">Popular</div>
                    <div class="service-icon">
                        <i class="fas fa-spray-can"></i>
                    </div>
                    <h3>Cuci AC</h3>
                    <p>Pembersihan AC menyeluruh dan berkualitas</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Cuci Filter & Evaporator</li>
                        <li><i class="fas fa-check"></i> Chemical Cleaning</li>
                        <li><i class="fas fa-check"></i> Cek Freon</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20pesan%20layanan%20*Cuci%20AC*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3>Bongkar Pasang</h3>
                    <p>Instalasi dan pemindahan AC profesional</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Bongkar Pasang Aman</li>
                        <li><i class="fas fa-check"></i> Instalasi Pipa</li>
                        <li><i class="fas fa-check"></i> Vakum & Isi Freon</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20pesan%20layanan%20*Bongkar%20Pasang%20AC*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-plug"></i>
                    </div>
                    <h3>Instalasi Baru</h3>
                    <p>Pemasangan AC baru dengan garansi</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Survey Lokasi</li>
                        <li><i class="fas fa-check"></i> Instalasi Lengkap</li>
                        <li><i class="fas fa-check"></i> Testing & Garansi</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20pesan%20layanan%20*Instalasi%20AC%20Baru*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                    <h3>Isi Freon</h3>
                    <p>Pengisian freon berkualitas semua tipe</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Freon Original</li>
                        <li><i class="fas fa-check"></i> Cek Kebocoran</li>
                        <li><i class="fas fa-check"></i> Harga Transparan</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20pesan%20layanan%20*Isi%20Freon%20AC*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Maintenance Kontrak</h3>
                    <p>Perawatan rutin untuk villa, kost, office, hotel</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Perawatan Berkala</li>
                        <li><i class="fas fa-check"></i> Prioritas Service</li>
                        <li><i class="fas fa-check"></i> Harga Spesial</li>
                    </ul>
                    <a href="https://wa.me/6282124223959?text=Halo%20Trisaka%20Aircond,%20saya%20ingin%20informasi%20*Maintenance%20Kontrak%20AC*" class="service-btn">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Produk Kami</span>
                <h2 class="section-title">Jual Beli <span class="text-gold">AC & Sparepart</span></h2>
                <p class="section-subtitle">AC Baru, Bekas, dan Sparepart Berkualitas</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-badge">Baru</div>
                    <div class="product-image">
                        <i class="fas fa-snowflake"></i>
                    </div>
                    <div class="product-info">
                        <h4>AC Split 1/2 PK</h4>
                        <p class="product-brand">Berbagai Merk Tersedia</p>
                        <div class="product-price">
                            <span class="price">Hubungi Kami</span>
                        </div>
                        <a href="https://wa.me/6282124223959?text=Halo,%20saya%20ingin%20tanya%20harga%20*AC%20Split%201/2%20PK%20Baru*" class="product-btn">
                            <i class="fab fa-whatsapp"></i> Tanya Harga
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-badge">Baru</div>
                    <div class="product-image">
                        <i class="fas fa-wind"></i>
                    </div>
                    <div class="product-info">
                        <h4>AC Split 1 PK</h4>
                        <p class="product-brand">Berbagai Merk Tersedia</p>
                        <div class="product-price">
                            <span class="price">Hubungi Kami</span>
                        </div>
                        <a href="https://wa.me/6282124223959?text=Halo,%20saya%20ingin%20tanya%20harga%20*AC%20Split%201%20PK%20Baru*" class="product-btn">
                            <i class="fab fa-whatsapp"></i> Tanya Harga
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-badge special">Promo</div>
                    <div class="product-image">
                        <i class="fas fa-fan"></i>
                    </div>
                    <div class="product-info">
                        <h4>AC Split 2 PK</h4>
                        <p class="product-brand">Berbagai Merk Tersedia</p>
                        <div class="product-price">
                            <span class="price">Hubungi Kami</span>
                        </div>
                        <a href="https://wa.me/6282124223959?text=Halo,%20saya%20ingin%20tanya%20harga%20*AC%20Split%202%20PK%20Promo*" class="product-btn">
                            <i class="fab fa-whatsapp"></i> Tanya Harga
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-badge second">Bekas</div>
                    <div class="product-image">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <div class="product-info">
                        <h4>AC Second Berkualitas</h4>
                        <p class="product-brand">Garansi & Bergaransi</p>
                        <div class="product-price">
                            <span class="price">Mulai 1 Jutaan</span>
                        </div>
                        <a href="https://wa.me/6282124223959?text=Halo,%20saya%20ingin%20tanya%20stock%20*AC%20Second*" class="product-btn">
                            <i class="fab fa-whatsapp"></i> Tanya Stock
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Testimoni</span>
                <h2 class="section-title">Apa Kata <span class="text-gold">Pelanggan</span></h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Pelayanan sangat profesional dan cepat. AC di kost saya langsung dingin lagi setelah di service. Recommended!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h5>Budi Santoso</h5>
                            <p>Pemilik Kost</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Harga terjangkau dan hasil memuaskan. Teknisinya ramah dan menjelaskan dengan detail. Terima kasih Trisaka!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h5>Siti Aminah</h5>
                            <p>Pemilik Rumah</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Maintenance kontrak untuk hotel kami sangat membantu. Semua AC selalu terawat dengan baik. Sangat puas!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h5>Agus Prasetyo</h5>
                            <p>Manager Hotel</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Butuh Layanan AC Profesional?</h2>
                <p>Hubungi kami sekarang untuk konsultasi gratis dan penawaran terbaik!</p>
                <a href="https://wa.me/6282124223959" class="btn btn-primary btn-lg">
                    <i class="fab fa-whatsapp"></i> Chat WhatsApp Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Hubungi Kami</span>
                <h2 class="section-title">Kontak <span class="text-gold">Trisaka Aircond</span></h2>
                <p class="section-subtitle">Pilih metode komunikasi yang Anda inginkan</p>
            </div>
            <div class="contact-methods">
                <div class="contact-card">
                    <div class="contact-icon-wrapper">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3>WhatsApp</h3>
                    <p>Chat langsung dengan kami untuk respon cepat</p>
                    <div class="contact-info">082124223959</div>
                    <a href="https://wa.me/6282124223959" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i> Chat Sekarang
                    </a>
                </div>

                <div class="contact-card">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Telepon</h3>
                    <p>Hubungi kami melalui telepon</p>
                    <div class="contact-info">082124223959</div>
                    <a href="tel:+6282124223959" class="btn btn-primary">
                        <i class="fas fa-phone"></i> Telepon
                    </a>
                </div>

                <div class="contact-card">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Lokasi</h3>
                    <p>Kami melayani area Yogyakarta</p>
                    <div class="contact-info">Yogyakarta</div>
                    <a href="https://wa.me/6282124223959?text=Halo,%20saya%20ingin%20tanya%20lokasi%20layanan" class="btn btn-primary">
                        <i class="fas fa-location-arrow"></i> Tanya Lokasi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-snowflake"></i>
                        <span>TRISAKA AIRCOND</span>
                    </div>
                    <p>Kontraktor AC profesional di Jogja. Spesialis perawatan, instalasi, dan penjualan AC berkualitas.</p>
                    <div class="social-links">
                        <a href="https://wa.me/6282124223959"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Layanan Kami</h4>
                    <ul>
                        <li><a href="#services">Service AC</a></li>
                        <li><a href="#services">Cuci AC</a></li>
                        <li><a href="#services">Bongkar Pasang</a></li>
                        <li><a href="#services">Instalasi Baru</a></li>
                        <li><a href="#services">Maintenance Kontrak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Produk</h4>
                    <ul>
                        <li><a href="#products">AC Baru</a></li>
                        <li><a href="#products">AC Bekas</a></li>
                        <li><a href="#products">Sparepart AC</a></li>
                        <li><a href="#products">Aksesoris AC</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <ul class="contact-list">
                        <li>
                            <i class="fab fa-whatsapp"></i>
                            <span>082124223959</span>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Yogyakarta, Indonesia</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Senin - Minggu: 08:00 - 20:00</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Trisaka Aircond. All Rights Reserved.</p>
                <p>Designed with <i class="fas fa-heart"></i> for Excellence</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/6282124223959" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scroll to Top -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // ==================== NAVIGATION ====================
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');

        if (hamburger) {
            hamburger.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
        }

        // Smooth Scroll for Nav Links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                if (link.getAttribute('href').startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(link.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                        navMenu.classList.remove('active');
                        
                        // Update active link
                        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                }
            });
        });

        // ==================== SCROLL TO TOP ====================
        const scrollTop = document.getElementById('scrollTop');

        if (scrollTop) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollTop.classList.add('show');
                } else {
                    scrollTop.classList.remove('show');
                }
            });

            scrollTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // ==================== ACTIVE LINK ON SCROLL ====================
        const sections = document.querySelectorAll('section[id]');
        
        function updateActiveLink() {
            const scrollPosition = window.scrollY + 100;
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute('id');
                
                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === `#${sectionId}`) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }
        
        window.addEventListener('scroll', updateActiveLink);

        // ==================== LAZY LOADING FOR MOBILE ====================
        // Detect mobile device
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        if (isMobile) {
            // Remove heavy animations on mobile
            document.querySelectorAll('.particle').forEach(particle => {
                particle.style.display = 'none';
            });
        }

        // ==================== CONSOLE MESSAGE ====================
        console.log('%c🌬️ Trisaka Aircond', 'font-size: 20px; color: #D4AF37; font-weight: bold;');
        console.log('%cSpesialis AC Jogja - Professional & Trusted', 'font-size: 14px; color: #b0b0b0;');
        console.log('%cWhatsApp: 082124223959', 'font-size: 12px; color: #25D366;');
    </script>
</body>
</html>