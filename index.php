<?php

$name = "Kristine Hilario";
$title = "Junior Developer | Junior UX Designer";
$profile_image = "img/image.jpeg"; 

$nav_items = [
    "Home" => "index.php",
    "About" => "about.php", 
    "Projects" => "projects.php",
    "Contact" => "contact.php"
];

function generateNavigation($nav_items, $current_page = 'Home') {
    $nav_html = '';
    foreach ($nav_items as $item => $link) {
        $active_class = ($item === $current_page) ? 'active' : '';
        $nav_html .= "<a href=\"$link\" class=\"nav-link $active_class\">$item</a>";
    }
    return $nav_html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?> - Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a237e 0%, #0d47a1 15%, #006064 35%, #4a148c 65%, #2e1065 85%, #1a1a2e 100%);
            min-height: 100vh;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: transparent;
            text-align: center;
            padding: 15px 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 16px;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            display: inline-block;
        }

        nav.scrolled .nav-link {
            color: #333;
        }

        .nav-link:hover {
            border-bottom: 2px solid white;
            transform: translateY(-2px);
        }

        nav.scrolled .nav-link:hover {
            border-bottom: 2px solid #667eea;
        }

        .nav-link.active {
            border-bottom: 2px solid white;
            font-weight: bold;
        }

        nav.scrolled .nav-link.active {
            border-bottom: 2px solid #667eea;
        }

        .hero {
            margin-top: 0;
            padding-top: 100px;
        }


        .hero {
            text-align: center;
            padding: 50px 0;
            margin-top: 80px;
        }

        .profile-image {
            width: 200px;
            height: 200px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 50px;
            opacity: 0.9;
        }


        .button-grid {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            max-width: 500px;
            margin: 0 auto;
        }

        .nav-button {
            display: block;
            width: 100%;
            padding: 15px 30px;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.7);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .nav-button:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-2px);
        }

        .social-icons {
            text-align: center;
            margin-top: 100px;
            padding: 50px 0;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin: 0 10px;
            line-height: 40px;
            text-align: center;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-icons a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2em;
            }
            
            .profile-image {
                width: 150px;
                height: 150px;
            }
            
            nav .nav-link {
                margin: 0 10px;
                font-size: 14px;
                padding: 6px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <?php echo generateNavigation($nav_items, 'Home'); ?>
        </nav>

        <div class="hero">
            <img src="<?php echo $profile_image; ?>" alt="<?php echo $name; ?>" class="profile-image">
            <h1><?php echo $name; ?></h1>
            <p><?php echo $title; ?></p>

            <div class="button-grid">
                <a href="about.php" class="nav-button">About me</a>
                <a href="projects.php" class="nav-button">My projects</a>
                <a href="contact.php" class="nav-button">Contact me</a>
            </div>
        </div>

        <div class="social-icons">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Twitter">𝕏</a>
            <a href="#" aria-label="Instagram">📷</a>
        </div>
    </div>

    <script>

        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>