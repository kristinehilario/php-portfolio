<?php

$name = "Kristine Hilario";
$profile_image = "img/img.jpg";


$about_text1 = "I am a 3rd year Computer Science student with a strong interest in software development and innovative technology solutions. I am continuously building my skills in programming, system design, and application development, and I enjoy applying these skills to practical projects.";
$about_text2 = "As I progress in my studies, I aim to further develop my knowledge and experiences to prepare for a professional career in the field of computer science.";

$nav_items = [
    "Home" => "index.php",
    "About" => "about.php", 
    "Projects" => "projects.php",
    "Contact" => "contact.php"
];

function generateNavigation($nav_items, $current_page = 'About') {
    $nav_html = '';
    foreach ($nav_items as $item => $link) {
        $active_class = ($item === $current_page) ? 'class="active"' : '';
        $nav_html .= "<a href=\"$link\" $active_class>$item</a>";
    }
    return $nav_html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?> - About</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #ffffff;
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        nav {
            text-align: center;
            margin-bottom: 50px;
            padding-top: 20px;
        }

        nav a {
            color: #333;
            text-decoration: none;
            margin: 0 15px;
            font-size: 16px;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
            transition: border-bottom 0.3s;
        }

        nav a:hover,
        nav a.active {
            border-bottom: 2px solid #667eea;
        }

        .about-section {
            display: flex;
            align-items: flex-start;
            gap: 50px;
            max-width: 1000px;
            margin: 0 auto;
            padding: 50px 0;
        }

        .profile-image {
            width: 300px;
            height: 400px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about-content {
            flex: 1;
        }

        .about-content h1 {
            font-size: 2.5em;
            margin-bottom: 30px;
            color: #333;
            font-weight: 300;
        }

        .about-content p {
            font-size: 19px;
            line-height: 1.8;
            margin-bottom: 25px;
            color: #555;
            text-align: justify;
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
            background: #f0f0f0;
            border-radius: 50%;
            margin: 0 10px;
            line-height: 40px;
            text-align: center;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .about-section {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 30px;
            }

            .profile-image {
                width: 250px;
                height: 300px;
            }

            .about-content h1 {
                font-size: 2em;
            }

            nav a {
                margin: 0 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <?php echo generateNavigation($nav_items, 'About'); ?>
        </nav>

        <div class="about-section">
            <img src="<?php echo $profile_image; ?>" alt="<?php echo $name; ?>" class="profile-image">
            
            <div class="about-content">
                <h1><?php echo $name; ?></h1>
                <p><?php echo $about_text1; ?></p>
                <p><?php echo $about_text2; ?></p>
            </div>
        </div>

        <div class="social-icons">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Twitter">𝕏</a>
            <a href="#" aria-label="Instagram">📷</a>
        </div>
    </div>
</body>
</html>