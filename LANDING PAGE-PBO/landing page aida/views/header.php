<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tari Reog Ponorogo</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* --- RESET & BASIC --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; color: #4a3b32; background-color: #fdfaf6; scroll-behavior: smooth; }
        
        /* --- PALETTE WARNA BROWN LEMBUT --- */
        :root {
            --brown-utama: #8b5a2b;
            --brown-muda: #d2b48c;
            --brown-sangat-muda: #f5e6d3;
            --coklat-gelap: #3e2723;
            --emas: #c59d5f;
        }

        /* --- HERO SECTION --- */
        .hero {
            position: relative;
            height: 100vh;
            /* Memanggil layout-bg */
            background: url('./assets/images/layout-bg.jpg') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }

        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(62, 39, 35, 0.7);
            backdrop-filter: blur(3px);
        }

        .hero-content {
            position: relative;
            color: #fff;
            z-index: 2;
            padding: 20px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        /* --- BUTTONS --- */
        .btn-secondary {
            background: var(--emas);
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: white;
            color: var(--coklat-gelap);
            transform: scale(1.05);
        }

        /* --- ABOUT SECTION --- */
        .about {
            padding: 80px 20px;
            text-align: center;
            background-color: white;
        }
        .about h2 { font-family: 'Playfair Display', serif; color: var(--brown-utama); font-size: 2.5rem; }
        .about p { max-width: 600px; margin: 10px auto; color: #666; }

        /* --- MENU (GALERI REOG) --- */
        .menu {
            padding: 80px 20px;
            text-align: center;
            background: var(--brown-sangat-muda);
        }

        .menu h2 { font-family: 'Playfair Display', serif; color: var(--brown-utama); font-size: 2.5rem; margin-bottom: 40px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* --- CARD STYLING --- */
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.4s;
            cursor: pointer;
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }

        .card-img {
            height: 200px;
            overflow: hidden;
        }
        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }
        .card:hover .card-img img { transform: scale(1.1); }

        .card-body { padding: 20px; }
        .card-body h3 { font-size: 1.2rem; margin-bottom: 5px; color: var(--brown-utama); }
        .card-body p { font-weight: bold; color: var(--emas); }

        /* --- BOOKING SECTION --- */
        .booking {
            padding: 80px 20px;
            background: linear-gradient(rgba(62, 39, 35, 0.8), rgba(62, 39, 35, 0.9)), url('./assets/images/reog2.jpg') center/cover no-repeat;
            color: white;
        }
        .booking-container { max-width: 900px; margin: auto; text-align: center; }
        .booking-text h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 10px; }
        
        .booking-form {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(5px);
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .booking-form input, .booking-form button {
            padding: 12px;
            border: none;
            border-radius: 8px;
            width: 100%;
        }
        .booking-form button {
            background: var(--emas);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .booking-form button:hover { background: #a67c3c; transform: scale(1.02); }

        /* --- FOOTER --- */
        .footer {
            background: #2c1e16;
            color: #d2b48c;
            padding: 50px 20px 20px;
        }
        .footer-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        .footer-col h3, .footer-col h4 { color: white; margin-bottom: 15px; }
        .footer-col p { font-size: 14px; margin: 5px 0; line-height: 1.6; }
        
        .social a {
            display: block;
            color: #d2b48c;
            text-decoration: none;
            margin: 5px 0;
            transition: 0.3s;
        }
        .social a:hover { color: var(--emas); padding-left: 5px; }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #4a3b32;
            padding-top: 15px;
            font-size: 13px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>