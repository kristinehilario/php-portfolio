<?php

$page_title = "Contact Me";
$subtitle = "I'm excited to work with you!";
$location = "Toril, Davao City";
$country = "Philippines";
$postal_code = "8000";
$phone = "123-456-789-0";
$email = "kristinehilario13@gmail.com";

$nav_items = [
    "Home" => "index.php",
    "About" => "about.php", 
    "Projects" => "projects.php",
    "Contact" => "contact.php"
];

function generateNavigation($nav_items, $current_page = 'Contact') {
    $nav_html = '';
    foreach ($nav_items as $item => $link) {
        $active_class = ($item === $current_page) ? 'active' : '';
        $nav_html .= "<a href=\"$link\" class=\"nav-link $active_class\">$item</a>";
    }
    return $nav_html;
}

$message_sent = false;
if ($_POST) {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    

    if (!empty($name) && !empty($email) && !empty($message)) {
        $message_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Kristine Hilario</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #d9dae4ff;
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

        .contact-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .contact-section h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: #333;
            font-weight: 300;
        }

        .contact-section p {
            font-size: 18px;
            color: #666;
            margin-bottom: 50px;
        }

        .contact-content {
            display: flex;
            justify-content: center;
            gap: 100px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .contact-form {
            flex: 1;
            max-width: 400px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: #333;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: #555;
        }

        /* Contact Info */
        .contact-info {
            flex: 1;
            max-width: 300px;
            text-align: left;
        }

        .contact-item {
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .contact-icon {
            width: 20px;
            height: 20px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .contact-details {
            color: #666;
            font-size: 16px;
            line-height: 1.5;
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

        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .contact-content {
                flex-direction: column;
                gap: 50px;
                align-items: center;
            }

            .contact-info {
                text-align: center;
            }

            .contact-item {
                justify-content: center;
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
            <?php echo generateNavigation($nav_items, 'Contact'); ?>
        </nav>

        <div class="contact-section">
            <h1><?php echo $page_title; ?></h1>
            <p><?php echo $subtitle; ?></p>
        </div>

        <div class="contact-content">
            <div class="contact-form">
                <?php if ($message_sent): ?>
                    <div class="success-message">
                        Thank you for your message! I'll get back to you soon.
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Message" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Submit</button>
                </form>
            </div>

            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <?php echo $location; ?><br>
                        <?php echo $country; ?><br>
                        <?php echo $postal_code; ?>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-details">
                        <?php echo $phone; ?>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-details">
                        <?php echo $email; ?>
                    </div>
                </div>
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