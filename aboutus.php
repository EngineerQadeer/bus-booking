<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Easy Journey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f4f6fa;
            background-image: none;
            min-height: 100vh;
            color: #222;
        }
        
        header {
            position: relative;
            background-color: white;
            padding: 30px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 50px;
        }
        
        .title {
            font-size: 28px;
            color: #3498db;
            text-align: center;
            margin-bottom: 20px;
            animation: fadeInDown 0.8s ease;
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .main {
            display: flex;
            justify-content: space-between;
        }
        
        .main a {
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            color: #3498db;
            background-color: #f0f7ff;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .main a:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);
        }
        
        .main a i {
            margin-right: 8px;
        }
        
        .box {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            animation: fadeIn 1s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .box p {
            line-height: 1.8;
            color: #555;
            font-size: 16px;
            text-align: justify;
        }
        
        hr {
            border: none;
            height: 1px;
            background-color: #e0e7ff;
            margin: 40px 0;
        }
        
        .team-section {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .section-header h1 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .section-header p {
            color: #7f8c8d;
            font-size: 18px;
        }
        
        .team-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }
        
        .team-member {
            flex: 0 0 calc(33.333% - 30px);
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            animation: fadeIn 1s ease;
            animation-delay: 0.3s;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .team-inner {
            padding: 20px;
            display: flex;
            align-items: center;
        }
        
        .team-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 20px;
            border: 3px solid #e4f1fe;
        }
        
        .team-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .team-content {
            flex: 1;
        }
        
        .team-name {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .team-role, .team-email {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .social-links a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #f0f7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-3px);
        }
        
        @media (max-width: 992px) {
            .team-member {
                flex: 0 0 calc(50% - 30px);
            }
        }
        
        @media (max-width: 768px) {
            .team-member {
                flex: 0 0 100%;
            }
            .team-grid {
                gap: 20px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="title">
            <h1>Easy Journey</h1>
        </div>
        <div class="main">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
        </div>
    </header>

            <div class="box">
        <p>"Travel is the main thing you purchase that makes you more extravagant". We, at 'Easy Journey',
                    swear by this and put stock in satisfying travel dreams that make you perpetually rich constantly.
                    We have been moving excellent encounters for a considerable length of time through our cutting edge
                    planned occasion bundles and other fundamental travel administrations. We rouse our clients to carry
                    on with a rich life, brimming with extraordinary travel encounters.

                    Through our exceptionally curated occasion bundles, we need to take you on an adventure where you
            personally enjoy with the stunning magnificence of Pakistan and far off terrains. We need you to
                    observe sensational scenes that are a long ways past your creative ability.

            The powerful inclination of Pakistani voyagers to travel more nowadays is something that keeps us
                    inspired to satisfy your vacation necessities. Our vision to give you a consistent occasion
                    encounter makes us one of the main visit administrators in the regularly extending travel industry.
                </p>
            </div>

    <hr>
    
    <section class="team-section">
        <div class="section-header">
            <h1>Our Team Members</h1>
            <p>Pakistan's largest online bus ticketing platform. Trusted by over 1 million Pakistanis.</p>
            </div>

        <div class="team-grid">
            <div class="team-member">
                <div class="team-inner">
                    <div class="team-img">
                        <img src="/DP/2AMIRSHB.jpg" alt="Shaazia">
                    </div>
                    <div class="team-content">
                        <h2 class="team-name">Shaazia</h2>
                        <p class="team-role">Designer & Developer</p>
                        <p class="team-email">shaazia@gmail.com</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                        </div>
                        </div>
                    </div>
                </div>

            <div class="team-member">
                <div class="team-inner">
                    <div class="team-img">
                        <img src="/DP/2RaoAsad.jpg" alt="Muqaddas Tufail">
                    </div>
                    <div class="team-content">
                        <h2 class="team-name">Muqaddas Tufail</h2>
                        <p class="team-role">Designer & Developer</p>
                        <p class="team-email">muqaddastufail@gmail.com</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="team-member">
                <div class="team-inner">
                    <div class="team-img">
                        <img src="/DP/2MAAZ.jpg" alt="Faiqa">
                    </div>
                    <div class="team-content">
                        <h2 class="team-name">Faiqa</h2>
                        <p class="team-role">Designer & Developer</p>
                        <p class="team-email">faiqa@gmail.com</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>