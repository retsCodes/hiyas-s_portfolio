<?php
// Simple student portfolio data
$student = [
    'name' => 'Karla Hiyas',
    'major' => 'Bachelor of Science in Information Technology',
    'university' => 'ACLC of Mandaue',
    'about' => 'I am an Information Technology student with a passion for building practical and user-friendly digital solutions. I enjoy working on web-based systems, combining clean design with efficient functionality, and continuously improving my skills through hands-on projects.',
    'profile_pic' => 'pic.jpg',
    'projects' => [
        [
            'title' => 'Digital Library',
            'description' => 'Online Reading Platform for kids to read books',
            'tech' => ['MySQL', 'PHP', 'JavaScript', 'HTML', 'CSS']
        ],
        [
            'title' => 'Inventory System',
            'description' => 'Keep track and manage of items from businesses',
            'tech' => ['HTML', ' CSS', 'JS']
        ],
        [
            'title' => 'Student Information Tracker',
            'description' => 'System that stores student informations',
            'tech' => ['PHP', 'MySQL', 'HTML']
        ]
    ],
    'skills' => ['UI/UX Design', 'HTML/CSS', 'JavaScript', 'PHP'],
    'contact' => [
        'email' => 'kaimilan55@gmail.com',
        'github' => 'github.com/kaimilan1'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $student['name']; ?> | Student Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361EE;
            --accent: #4CC9F0;
            --dark: #0A0A14;
            --light: #F8F9FF;
            --transition: all 0.4s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark);
            color: var(--light);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 0;
            background: rgba(10, 10, 20, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-weight: 700;
            font-size: 24px;
            color: var(--light);
            text-decoration: none;
        }
        
        .logo span {
            color: var(--accent);
        }
        
        nav a {
            color: var(--light);
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
            transition: var(--transition);
        }
        
        nav a:hover {
            color: var(--accent);
        }
        
        /* Hero Section with Picture */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-text h1 span {
            color: var(--accent);
            display: block;
        }
        
        .highlight {
            display: inline-block;
            padding: 5px 15px;
            background: rgba(67, 97, 238, 0.2);
            border: 1px solid var(--primary);
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .subtitle {
            font-size: 1.3rem;
            color: #B8B8D1;
            margin-bottom: 30px;
        }
        
        .profile-image-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .profile-frame {
            width: 380px;
            height: 380px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            border: 3px solid transparent;
            background: linear-gradient(45deg, var(--primary), var(--accent)) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: borderGlow 3s infinite alternate;
        }
        
        @keyframes borderGlow {
            0% { box-shadow: 0 0 20px rgba(67, 97, 238, 0.3); }
            100% { box-shadow: 0 0 40px rgba(76, 201, 240, 0.5); }
        }
        
        .profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .profile-frame:hover .profile-image {
            transform: scale(1.05);
        }
        
        .image-decoration {
            position: absolute;
            width: 100px;
            height: 100px;
            border: 2px dashed var(--accent);
            border-radius: 10px;
            top: -20px;
            right: -20px;
            z-index: -1;
            animation: rotateSlow 20s linear infinite;
        }
        
        .image-decoration:nth-child(2) {
            width: 80px;
            height: 80px;
            border: 2px solid var(--primary);
            bottom: -15px;
            left: -15px;
            top: auto;
            right: auto;
            animation: rotateReverse 25s linear infinite;
        }
        
        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes rotateReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        
        /* Moving Objects */
        .floating-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(67, 97, 238, 0.1) 0%, transparent 70%);
            top: 10%;
            right: 5%;
            z-index: -1;
        }
        
        .floating-square {
            position: absolute;
            width: 200px;
            height: 200px;
            border: 2px solid rgba(76, 201, 240, 0.3);
            bottom: 15%;
            left: 5%;
            transform: rotate(45deg);
            z-index: -1;
        }
        
        /* Projects */
        .section {
            padding: 100px 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .project-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
            transition: var(--transition);
            transform: translateY(20px);
            opacity: 0;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .project-card.visible {
            transform: translateY(0);
            opacity: 1;
        }
        
        .project-card:hover {
            transform: translateY(-10px);
            border-color: rgba(67, 97, 238, 0.3);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }
        
        .project-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--accent);
        }
        
        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        
        .tech-tag {
            padding: 5px 15px;
            background: rgba(67, 97, 238, 0.2);
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        /* Skills */
        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            max-width: 800px;
        }
        
        .skill-item {
            padding: 12px 25px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            font-weight: 500;
            transition: var(--transition);
            transform: scale(0.9);
            opacity: 0;
            border: 1px solid transparent;
        }
        
        .skill-item.visible {
            transform: scale(1);
            opacity: 1;
        }
        
        .skill-item:hover {
            background: rgba(67, 97, 238, 0.3);
            transform: scale(1.05);
            border-color: rgba(67, 97, 238, 0.5);
        }
        
        /* Contact */
        .contact-links {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            color: var(--light);
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid transparent;
        }
        
        .contact-link:hover {
            background: rgba(67, 97, 238, 0.3);
            transform: translateY(-3px);
            border-color: var(--primary);
        }
        
        /* About Me Section */
        .about-section {
            background: rgba(0, 0, 0, 0.3);
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .about-text h2 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--accent);
        }
        
        .about-text p {
            font-size: 1.1rem;
            color: #B8B8D1;
            margin-bottom: 20px;
        }
        
        .about-image {
            border-radius: 15px;
            overflow: hidden;
            height: 400px;
        }
        
        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .about-image:hover img {
            transform: scale(1.05);
        }
        
        /* Footer */
        footer {
            text-align: center;
            padding: 50px 0;
            margin-top: 80px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #888;
        }
        
        /* Scroll Progress */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            z-index: 1001;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }
            
            .hero-text {
                order: 2;
            }
            
            .profile-image-container {
                order: 1;
                justify-content: center;
            }
            
            .profile-frame {
                width: 300px;
                height: 300px;
            }
            
            .hero-text h1 {
                font-size: 2.8rem;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-text h1 {
                font-size: 2.3rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            nav {
                display: none;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .floating-circle,
            .floating-square {
                display: none;
            }
            
            .profile-frame {
                width: 250px;
                height: 250px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 2rem;
            }
            
            .contact-links {
                flex-direction: column;
            }
            
            .contact-link {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>
    
    <!-- Header -->
    <header>
        <div class="container header-content">
            <a href="#" class="logo"><?php echo explode(' ', $student['name'])[0]; ?><span>.</span></a>
            <nav>
                <a href="#about">About</a>
                <a href="#projects">Projects</a>
                <a href="#skills">Skills</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>
    
    <!-- Hero Section with Picture -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <div class="highlight">Student Portfolio</div>
                <h1><?php echo $student['name']; ?> <span><?php echo $student['major']; ?></span></h1>
                <div class="subtitle"><?php echo $student['university']; ?></div>
                <p style="color: #A0A0C0; margin-bottom: 40px;">
                    <?php echo $student['about']; ?>
                </p>
                <a href="#projects" style="display: inline-block; padding: 12px 35px; background: var(--primary); color: white; text-decoration: none; border-radius: 30px; font-weight: 500;">View My Work</a>
            </div>
            
            <div class="profile-image-container">
                <div class="profile-frame">
                    <img src="<?php echo $student['profile_pic']; ?>" alt="<?php echo $student['name']; ?>" class="profile-image">
                </div>
                <div class="image-decoration"></div>
                <div class="image-decoration"></div>
            </div>
        </div>
        
        <!-- Floating Background Elements -->
        <div class="floating-circle" id="floatingCircle"></div>
        <div class="floating-square" id="floatingSquare"></div>
    </section>
    
    <!-- About Section -->
    <section id="about" class="section about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <img src="pic.jpg" alt="Student at work">
                </div>
                <div class="about-text">
                <p>
    I am an Information Technology student who is passionate about creating functional, user-friendly, and visually appealing digital solutions. I enjoy turning ideas into working systems through coding, problem-solving, and thoughtful design.
</p>

<p>
    Currently pursuing my degree at <?php echo $student['university']; ?>, I have experience developing web-based projects such as inventory systems, digital libraries, and student information trackers. These projects have helped me strengthen my skills in PHP, MySQL, HTML, CSS, and JavaScript.
</p>

<p>
    I am always eager to learn new technologies, improve my technical abilities, and explore UI/UX design to enhance user experience. My goal is to grow as a future IT professional who builds reliable systems that make everyday tasks easier and more efficient.
</p>

                </div>
            </div>
        </div>
    </section>
    
    <!-- Projects Section -->
    <section id="projects" class="section">
        <div class="container">
            <h2 class="section-title">My Projects</h2>
            <div class="projects-grid">
                <?php foreach($student['projects'] as $index => $project): ?>
                <div class="project-card" id="project-<?php echo $index; ?>">
                    <h3><?php echo $project['title']; ?></h3>
                    <p style="color: #B8B8D1;"><?php echo $project['description']; ?></p>
                    <div class="project-tech">
                        <?php foreach($project['tech'] as $tech): ?>
                        <span class="tech-tag"><?php echo $tech; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Skills Section -->
    <section id="skills" class="section" style="background: rgba(0,0,0,0.3);">
        <div class="container">
            <h2 class="section-title">My Skills</h2>
            <div class="skills-container">
                <?php foreach($student['skills'] as $index => $skill): ?>
                <div class="skill-item" id="skill-<?php echo $index; ?>">
                    <?php echo $skill; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p style="font-size: 1.1rem; color: #B8B8D1; max-width: 600px; margin-bottom: 30px;">
                Interested in collaborating or learning more about my work? Feel free to reach out!
            </p>
            <div class="contact-links">
                <a href="mailto:<?php echo $student['contact']['email']; ?>" class="contact-link">
                    <i class="fas fa-envelope"></i>
                    <?php echo $student['contact']['email']; ?>
                </a>
                <a href="https://<?php echo $student['contact']['github']; ?>" class="contact-link" target="_blank">
                    <i class="fab fa-github"></i>
                    GitHub
                </a>
            </div>
        </div>
    </section>
    
    <script>
        // Scroll Progress Bar
        window.addEventListener('scroll', () => {
            const scrollProgress = document.getElementById('scrollProgress');
            const totalHeight = document.body.scrollHeight - window.innerHeight;
            const progress = (window.pageYOffset / totalHeight) * 100;
            scrollProgress.style.width = progress + '%';
            
            // Move floating objects
            moveFloatingObjects();
            
            // Check for element visibility
            checkVisibility();
        });
        
        // Move floating objects with scroll
        function moveFloatingObjects() {
            const scrollY = window.scrollY;
            const circle = document.getElementById('floatingCircle');
            const square = document.getElementById('floatingSquare');
            
            // Circle moves diagonally
            const circleX = 5 + (scrollY * 0.015);
            const circleY = 10 + (scrollY * 0.01);
            circle.style.transform = `translate(${circleX}vw, ${circleY}vh)`;
            
            // Square rotates and moves
            const squareRotate = 45 + (scrollY * 0.03);
            const squareY = 15 + (scrollY * 0.008);
            square.style.transform = `rotate(${squareRotate}deg) translateY(${squareY}px)`;
        }
        
        // Check element visibility for animations
        function checkVisibility() {
            const projectCards = document.querySelectorAll('.project-card');
            const skillItems = document.querySelectorAll('.skill-item');
            
            projectCards.forEach(card => {
                const position = card.getBoundingClientRect();
                if (position.top < window.innerHeight - 100) {
                    card.classList.add('visible');
                    
                    // Add staggered animation delay
                    const index = Array.from(card.parentElement.children).indexOf(card);
                    card.style.transitionDelay = `${index * 0.1}s`;
                }
            });
            
            skillItems.forEach(skill => {
                const position = skill.getBoundingClientRect();
                if (position.top < window.innerHeight - 100) {
                    skill.classList.add('visible');
                    
                    // Add staggered animation delay
                    const index = Array.from(skill.parentElement.children).indexOf(skill);
                    skill.style.transitionDelay = `${index * 0.05}s`;
                }
            });
        }
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Initialize
        checkVisibility();
        moveFloatingObjects();
        
        // Profile image hover effect
        const profileImage = document.querySelector('.profile-image');
        const profileFrame = document.querySelector('.profile-frame');
        
        if (profileImage && profileFrame) {
            profileFrame.addEventListener('mouseenter', () => {
                profileImage.style.transform = 'scale(1.05)';
            });
            
            profileFrame.addEventListener('mouseleave', () => {
                profileImage.style.transform = 'scale(1)';
            });
        }
    </script>
</body>
</html>