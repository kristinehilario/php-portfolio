<?php   
$page_title = "My Projects";

$projects = [
    [
        "title" => "E-Commerce Website",
        "description" => "A full-stack e-commerce platform built with PHP and MySQL featuring user authentication, shopping cart, and payment integration.",
        "technologies" => ["PHP", "MySQL", "JavaScript", "CSS"],
        "image" => "img/e-commerce.jpg"
    ],
    [
        "title" => "Task Management App",
        "description" => "A responsive web application for managing daily tasks with CRUD operations and user-friendly interface.",
        "technologies" => ["PHP", "Bootstrap", "jQuery", "MySQL"],
        "image" => "img/Work2_Light-Purple.webp"
    ],
    [
        "title" => "Portfolio Website",
        "description" => "Personal portfolio website showcasing design and development skills with modern responsive design.",
        "technologies" => ["HTML", "CSS", "PHP", "JavaScript"],
        "image" => "img/port.webp"
    ],
    [
        "title" => "School Management System",
        "description" => "Complete system for managing student records, grades, and administrative functions.",
        "technologies" => ["PHP", "MySQL", "Bootstrap", "Chart.js"],
        "image" => "img/school.webp"
    ]
];

$nav_items = [
    "Home" => "index.php",
    "About" => "about.php", 
    "Projects" => "projects.php",
    "Contact" => "contact.php"
];

function generateNavigation($nav_items, $current_page = 'Projects') {
    $nav_html = '';
    foreach ($nav_items as $item => $link) {
        $active_class = ($item === $current_page) ? 'active' : '';
        $nav_html .= "<a href=\"$link\" class=\"nav-link $active_class\">$item</a>";
    }
    return $nav_html;
}

function generateProjectCard($project) {
    $tech_tags = '';
    foreach ($project['technologies'] as $tech) {
        $tech_tags .= "<span class=\"tech-tag\">$tech</span>";
    }
    
    return "
    <div class=\"project-card\">
        <div class=\"project-image\">
            <img src=\"{$project['image']}\" alt=\"{$project['title']}\">
        </div>
        <div class=\"project-content\">
            <h3>{$project['title']}</h3>
            <p>{$project['description']}</p>
            <div class=\"tech-stack\">
                $tech_tags
            </div>
        </div>
    </div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Kristine Hilario</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: white;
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

        .nav-link {
            color: #333;
            text-decoration: none;
            margin: 0 15px;
            font-size: 16px;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            display: inline-block;
        }

        .nav-link:hover {
            border-bottom: 2px solid #667eea;
            transform: translateY(-2px);
        }

        .nav-link.active {
            border-bottom: 2px solid #667eea;
            font-weight: bold;
        }

        .projects-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .projects-header h1 {
            font-size: 2.5em;
            color: #333;
            font-weight: 300;
            margin-bottom: 20px;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .project-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .project-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .project-content {
            padding: 25px;
        }

        .project-content h3 {
            font-size: 1.4em;
            margin-bottom: 15px;
            color: #333;
        }

        .project-content p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tech-tag {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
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
            .projects-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .projects-header h1 {
                font-size: 2em;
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
            <?php echo generateNavigation($nav_items, 'Projects'); ?>
        </nav>

        <div class="projects-header">
            <h1><?php echo $page_title; ?></h1>
        </div>

        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <?php echo generateProjectCard($project); ?>
            <?php endforeach; ?>
        </div>

        <div class="social-icons">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Twitter">𝕏</a>
            <a href="#" aria-label="Instagram">📷</a>
        </div>
    </div>
</body>
</html>