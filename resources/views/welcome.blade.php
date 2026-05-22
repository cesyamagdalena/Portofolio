<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Cesya</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Reset & Base Styles --- */
        html {
            scroll-behavior: smooth; 
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(180deg, #1f1112 0%, #0a0a0a 15%, #050505 50%, #150d0e 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1100px; 
            padding: 0 20px;
        }

        /* --- Sticky Navbar Styles --- */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            background: linear-gradient(to bottom, #1f1112 60%, transparent);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon-img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 0 10px rgba(0, 180, 216, 0.2);
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            background-color: #242424; 
            padding: 10px 30px;
            border-radius: 30px;
            display: flex;
            gap: 25px;
        }

        .nav-menu a {
            color: #999999;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            padding-bottom: 2px;
            border-bottom: 2px solid transparent;
        }

        .nav-menu a:hover, .nav-menu a.active {
            color: #ffffff;
        }
        
        .nav-menu a.active {
            border-bottom: 2px solid #ffffff;
        }

        /* --- Section Common Style --- */
        section {
            padding: 80px 0; /* Jarak antar-section yang lebih ideal saat di-scroll */
            scroll-margin-top: 110px; 
            display: flex;
        }

        /* --- 1. Hero / Home Section --- */
        .hero {
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .hero-content {
            flex: 1;
            max-width: 520px;
        }

        .hero-content h1 {
            color: #e5a4a4; 
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .hero-content h2 {
            color: #a3c4f3; 
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .email-text {
            font-size: 11px;
            font-weight: 400;
            margin-bottom: 25px;
            color: #b0b0b0;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn-cv {
            background-color: #5c636a;
            color: #ffffff;
            padding: 7px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid #7c838a;
            transition: background 0.3s;
        }

        .btn-cv:hover {
            background-color: #4f555b;
        }

        .social-icons {
            display: flex;
            gap: 12px;
        }

        .social-icons a {
            color: #ffffff;
            font-size: 18px;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #a3c4f3;
        }

        .description {
            color: #b8b8b8;
            font-size: 13px;
            line-height: 1.6;
            text-align: left;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-img {
            width: 320px;
            height: 320px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #ffffff; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
        }

        /* --- 2. About Me Section --- */
        .about-section {
            flex-direction: column;
            justify-content: center;
            text-align: center;
            width: 100%;
        }

        .about-section h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .about-section h2 span {
            color: #e5a4a4;
        }

        .about-text {
            color: #dddddd;
            font-size: 14px;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 40px auto;
        }

        .about-section h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 30px;
            letter-spacing: 0.5px;
        }

        .approach-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            width: 100%;
        }

        .approach-card {
            background-color: rgba(255, 255, 255, 0.05); 
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
            text-align: left;
        }

        .card-num {
            background-color: #e0e0e0;
            color: #2b2b2b;
            font-weight: 700;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .card-text {
            font-size: 13px;
            color: #ffffff;
            font-weight: 500;
        }

        /* --- 3. Project Section --- */
        .project-section {
            flex-direction: column;
            width: 100%;
        }

        .project-header {
            width: 100%;
            display: flex;
            justify-content: flex-end; 
            margin-bottom: 40px;
        }

        .project-header h2 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .project-header h2 span:first-child {
            color: #a3c4f3; 
        }

        .project-header h2 span:last-child {
            color: #e5a4a4; 
        }

        .project-grid {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            width: 100%;
        }

        .project-card {
            background-color: #2b2b2b;
            border-radius: 16px;
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .project-img-wrapper {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
        }

        .project-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .project-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 5px;
        }

        .project-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .project-info h4 span {
            color: #e5a4a4;
        }

        .project-info h4 .span-jejak {
            color: #81c784; /* Menyesuaikan aksen hijau JejakSehat */
        }

        .tag-figma {
            display: inline-block;
            background-color: #444444;
            color: #cccccc;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 12px;
            border-radius: 12px;
            border: 1px solid #555555;
        }

        .btn-arrow {
            width: 36px;
            height: 36px;
            background-color: #e5a4a4; 
            color: #2b2b2b;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            font-size: 14px;
            transition: transform 0.3s;
        }

        .btn-arrow:hover {
            transform: scale(1.1);
        }

        /* --- 4. Skills Section --- */
        .skills-section {
            flex-direction: column;
            width: 100%;
            margin-bottom: 100px; /* Memberikan space di akhir halaman */
        }

        .skills-header {
            width: 100%;
            display: flex;
            justify-content: flex-start; 
            margin-bottom: 40px;
        }

        .skills-header h2 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .skills-header h2 span {
            color: #a3c4f3;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 20px;
            width: 100%;
        }

        .skill-card {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .skill-card:hover {
            transform: translateY(-5px);
            background-color: rgba(255, 255, 255, 0.07);
            border-color: rgba(163, 196, 243, 0.4);
        }

        .skill-card i {
            font-size: 36px;
        }

        /* Custom warna icon sesuai tech stack */
        .fa-html5 { color: #e34c26; }
        .fa-css3-alt { color: #264de4; }
        .fa-js { color: #f7df1e; }
        .fa-php { color: #777bb4; }
        .fa-laravel { color: #ff2d20; }
        .fa-react { color: #61dafb; }
        .fa-bootstrap { color: #7952b3; }
        .fa-figma { color: #f24e1e; }

        .skill-card span {
            font-size: 13px;
            font-weight: 500;
            color: #dddddd;
        }

        /* --- Responsif --- */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
            }
            .hero {
                flex-direction: column-reverse;
                text-align: center;
                gap: 30px;
            }
            .hero-content {
                max-width: 100%;
            }
            .action-group {
                justify-content: center;
            }
            .approach-container, .project-grid {
                flex-direction: column;
                gap: 25px;
            }
            .project-header, .skills-header {
                justify-content: center;
            }
            .skills-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <div class="logo">
                <img src="{{ asset('images/logoweb.png') }}" alt="CMP Logo" class="logo-icon-img">
                <div class="logo-text">Portofolio.</div>
            </div>
            <nav class="nav-menu">
                <a href="#home" class="active">HOME</a>
                <a href="#about">ABOUT ME</a>
                <a href="#project">PROJECT</a>
                <a href="#skills">SKILLS</a>
            </nav>
        </header>

        <section id="home" class="hero">
            <div class="hero-content">
                <h1>CESYA MAGDALENA PARDEDE</h1>
                <h2>Student SMK PRESTASI PRIMA</h2>
                <p class="email-text">@cesyamagdalena.gmail.com</p>

                <div class="action-group">
                    <a href="{{ asset('files/Cv-cesya.pdf') }}" download="Cv-cesya.pdf" class="btn-cv">Download CV</a>
                    <div class="social-icons">
                        <a href="https://github.com/cesyamagdalena" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://instagram.com/cesyamgdlna" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <p class="description">
                    I am a student at Prestasi Prima Vocational School, majoring in FrontEnd and UI/UX Design. I am currently actively learning the programming languages PHP, HTML, CSS, JavaScript, Java & Python, as well as the Laravel, Tailwind, Bootstrap, and React JS frameworks. I am interested in web design and am a highly motivated individual who can work well both in a team and independently. I am also involved in an organization called Rohkris and serve as treasurer.
                </p>
            </div>

            <div class="hero-image">
                <img src="{{ asset('images/fotogw.jpeg') }}" alt="Foto Cesya" class="profile-img">
            </div>
        </section>

        <section id="about" class="about-section">
            <h2>About <span>Me</span></h2>
            <p class="about-text">
                I'm a Front-End Developer and UI/UX Design student at Prestasi Prima Vocational School. I bridge the gap between design and code, turning creative concepts into functional web experiences.
            </p>

            <h3>My Approach</h3>

            <div class="approach-container">
                <div class="approach-card">
                    <div class="card-num">01</div>
                    <div class="card-text">Understand users & goals</div>
                </div>
                <div class="approach-card">
                    <div class="card-num">02</div>
                    <div class="card-text">Create clean UI layouts</div>
                </div>
                <div class="approach-card">
                    <div class="card-num">03</div>
                    <div class="card-text">Responsive experiences</div>
                </div>
            </div>
        </section>

        <section id="project" class="project-section">
            <div class="project-header">
                <h2><span>Project</span> <span>Me</span></h2>
            </div>

            <div class="project-grid">
                <div class="project-card">
                    <div class="project-img-wrapper">
                        <img src="{{ asset('images/website-perpus.png') }}" alt="Web Design Perpus">
                    </div>
                    <div class="project-footer">
                        <div class="project-info">
                            <h4>Web Design <span>Perpus</span></h4>
                            <span class="tag-figma">Figma</span>
                        </div>
                        <a href="#" class="btn-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-img-wrapper">
                        <img src="{{ asset('images/website-jejaksehat.png') }}" alt="Web Design JejakSehat">
                    </div>
                    <div class="project-footer">
                        <div class="project-info">
                            <h4>Web Design <span class="span-jejak">JejakSehat</span></h4>
                            <span class="tag-figma">Figma</span>
                        </div>
                        <a href="#" class="btn-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="skills-section">
            <div class="skills-header">
                <h2>My <span>Skills</span></h2>
            </div>
            <div class="skills-grid">
                <div class="skill-card">
                    <i class="fab fa-html5"></i>
                    <span>HTML5</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-css3-alt"></i>
                    <span>CSS3</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-js"></i>
                    <span>JavaScript</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-php"></i>
                    <span>PHP</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-laravel"></i>
                    <span>Laravel</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-react"></i>
                    <span>React JS</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-bootstrap"></i>
                    <span>Bootstrap</span>
                </div>
                <div class="skill-card">
                    <i class="fab fa-figma"></i>
                    <span>Figma</span>
                </div>
            </div>
        </section>
    </div>

    <script>
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-menu a');

        // Fungsi otomatis mengubah menu active saat user scroll halaman
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 150)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>