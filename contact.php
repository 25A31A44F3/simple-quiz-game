<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizPro - Contact</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }

        h1, h2, h3, h4, h5, h6, 
        .hero-title, .section-title, .card-title, 
        .quiz-info h3, .category-card h3, .event-card h3,
        .profile-header h2, .stat-value, .update-title,
        .logo-text, .nav-label, .reward-name,
        .modal-content h2, .question-text {
            font-family: 'Playfair Display', 'Times New Roman', serif;
            font-weight: 700;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .contact-card h3 {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        p, span, div, button, input, select, textarea, .nav-label {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }

        .nav-label {
            font-size: 0.75rem;
            font-weight: 600;
        }

        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #e6eef9 50%, #d9e2ef 100%);
            min-height: 100vh;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(145deg, #2c3e50, #1e2b37);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            transform: rotate(5deg);
            transition: transform 0.3s ease;
        }

        .logo-icon:hover {
            transform: rotate(0deg) scale(1.05);
        }

        .logo-icon::before {
            content: '?';
            font-size: 32px;
            font-weight: 800;
            color: #ffd700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            animation: pulse 2s infinite;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            top: -3px;
            right: -3px;
            width: 15px;
            height: 15px;
            background: #ffd700;
            border-radius: 50%;
            border: 2px solid white;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            position: relative;
        }

        .logo-text::after {
            content: '™';
            font-size: 12px;
            position: absolute;
            top: 0;
            right: -20px;
            background: #ffd700;
            color: #1e2b37;
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: 600;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .navbar {
            background: white;
            padding: 0.8rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(44, 62, 80, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid #2c3e50;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            list-style: none;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-icon {
            font-size: 1.5rem;
            margin-bottom: 4px;
            filter: drop-shadow(0 2px 4px rgba(44, 62, 80, 0.2));
        }

        .nav-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #4a6b8a;
        }

        .nav-item:hover {
            background: #e6eef9;
            transform: translateY(-2px);
        }

        .nav-item.active {
            background: #2c3e50;
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
        }

        .nav-item.active .nav-label {
            color: white;
        }

        .nav-item.active .nav-icon {
            color: #ffd700;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-badge {
            background: linear-gradient(145deg, #ffd700, #ffed4a);
            padding: 0.3rem 1rem;
            border-radius: 50px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.3);
        }

        .profile-img {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
            border: 2px solid #ffd700;
        }

        .main-content {
            padding: 2rem 5%;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .section-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .contact-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
        }

        .contact-card h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: #e6eef9;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .contact-details {
            flex: 1;
        }

        .contact-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }

        .contact-value {
            color: #4a6b8a;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e6eef9;
            border-radius: 12px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #2c3e50;
        }

        textarea.form-input {
            resize: none;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(44, 62, 80, 0.4);
        }

        .footer {
            background: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
            border-top: 3px solid #2c3e50;
            color: #4a6b8a;
        }

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                gap: 0.3rem;
            }
            
            .nav-item {
                padding: 0.4rem 0.8rem;
            }
            
            .nav-icon {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon"></div>
            <span class="logo-text">QuizPro</span>
        </div>

        <ul class="nav-links">
            <li><a href="index.php" class="nav-item active"><span class="nav-icon">📊</span><span class="nav-label">Home</span></a></li>
            <li><a href="categories.php" class="nav-item"><span class="nav-icon">📚</span><span class="nav-label">Categories</span></a></li>
            <li><a href="quizzes.php" class="nav-item"><span class="nav-icon">❓</span><span class="nav-label">Quizzes</span></a></li>
            <li><a href="events.php" class="nav-item"><span class="nav-icon">🎯</span><span class="nav-label">Events</span></a></li>
            <li><a href="leaderboard.php" class="nav-item"><span class="nav-icon">🏆</span><span class="nav-label">Leaderboard</span></a></li>
            <li><a href="profile.php" class="nav-item"><span class="nav-icon">👤</span><span class="nav-label">Profile</span></a></li>
            <li><a href="contact.php" class="nav-item"><span class="nav-icon">📞</span><span class="nav-label">Contact</span></a></li>
        </ul>

        <div class="profile-section">
            <div class="profile-badge">⭐ Level <?php echo $user_level; ?></div>
            <a href="profile.php" class="profile-img">
                <?php 
                if ($userData && isset($userData['full_name'])) {
                    $name_parts = explode(' ', $userData['full_name']);
                    echo strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : ''));
                } else {
                    echo 'U';
                }
                ?>
            </a>
        </div>
    </nav>
    <div class="main-content">
        <h1 class="section-title">
            <span>📞</span>
            <span>Contact Us</span>
        </h1>
        
        <div class="contact-grid">
            <div class="contact-card">
                <h3>Get in Touch</h3>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div class="contact-details">
                            <div class="contact-label">Email</div>
                            <div class="contact-value">support@quizpro.com</div>
                            <div class="contact-value">balasri@quizpro.com</div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📱</div>
                        <div class="contact-details">
                            <div class="contact-label">Phone</div>
                            <div class="contact-value">+1 (555) 123-4567</div>
                            <div class="contact-value">+1 (555) 987-6543</div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-details">
                            <div class="contact-label">Address</div>
                            <div class="contact-value">123 Quiz Street</div>
                            <div class="contact-value">Silicon Valley, CA 94025</div>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">⏰</div>
                        <div class="contact-details">
                            <div class="contact-label">Working Hours</div>
                            <div class="contact-value">Mon-Fri: 9:00 AM - 6:00 PM</div>
                            <div class="contact-value">Sat-Sun: Closed</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-card">
                <h3>Send Message</h3>
                
                <form onsubmit="event.preventDefault(); alert('Message sent successfully!');">
                    <div class="form-group">
                        <input type="text" class="form-input" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-input" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-input" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea class="form-input" placeholder="Your Message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message ✉️</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>⚡ QuizPro - Advanced Quiz Platform</p>
        <p style="margin-top: 1rem;">© 2024 QuizPro. All rights reserved. | Made for Balasri</p>
    </footer>
</body>
</html>