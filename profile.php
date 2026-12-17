<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizPro - Profile</title>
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

        .profile-header h2 {
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        p, span, div, button, input, select, textarea, .nav-label, .stat-label {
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

        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .profile-header {
            background: white;
            border-radius: 30px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 60px;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #ffd700;
            border: 4px solid #ffd700;
        }

        .profile-header h2 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(44, 62, 80, 0.1);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-label {
            color: #4a6b8a;
            margin-top: 0.5rem;
        }

        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(44, 62, 80, 0.1);
        }

        .info-card h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: #e6eef9;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .badge-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .badge-item {
            text-align: center;
            padding: 1rem;
            background: #e6eef9;
            border-radius: 12px;
        }

        .badge-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .progress-bars {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .progress-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            color: #4a6b8a;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .progress-bar-container {
            width: 100%;
            height: 12px;
            background: #e6eef9;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c3e50, #4a6b8a);
            border-radius: 20px;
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
            .section-grid {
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
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">BS</div>
                <h2>Balasri</h2>
                <p style="color: #4a6b8a;">⚡ Quiz Enthusiast | Science Lover | Tech Geek</p>
                <p style="color: #4a6b8a; margin-top: 0.5rem;">Member since January 2024</p>
            </div>

            <div class="profile-stats">
                <div class="stat-card">
                    <div class="stat-value">156</div>
                    <div class="stat-label">Quizzes Taken</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">85%</div>
                    <div class="stat-label">Average Score</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">5,230</div>
                    <div class="stat-label">Total Points</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">12</div>
                    <div class="stat-label">Current Level</div>
                </div>
            </div>

            <div class="section-grid">
                <div class="info-card">
                    <h3>Recent Activity</h3>
                    <div class="activity-item">
                        <span>Quantum Physics</span>
                        <span style="color: #2c3e50; font-weight: 600;">85%</span>
                        <span style="color: #4a6b8a;">2 days ago</span>
                    </div>
                    <div class="activity-item">
                        <span>Ancient Egypt</span>
                        <span style="color: #2c3e50; font-weight: 600;">92%</span>
                        <span style="color: #4a6b8a;">5 days ago</span>
                    </div>
                    <div class="activity-item">
                        <span>World Capitals</span>
                        <span style="color: #2c3e50; font-weight: 600;">78%</span>
                        <span style="color: #4a6b8a;">1 week ago</span>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Achievements</h3>
                    <div class="badge-grid">
                        <div class="badge-item">
                            <div class="badge-icon">🏆</div>
                            <div>First Quiz</div>
                        </div>
                        <div class="badge-item">
                            <div class="badge-icon">⭐</div>
                            <div>Perfect Score</div>
                        </div>
                        <div class="badge-item">
                            <div class="badge-icon">🔬</div>
                            <div>Science Whiz</div>
                        </div>
                        <div class="badge-item">
                            <div class="badge-icon">🌍</div>
                            <div>Globe Trotter</div>
                        </div>
                        <div class="badge-item">
                            <div class="badge-icon">🔥</div>
                            <div>7 Day Streak</div>
                        </div>
                        <div class="badge-item">
                            <div class="badge-icon">🎯</div>
                            <div>Event Winner</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <h3>Category Performance</h3>
                <div class="progress-bars">
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>Science</span>
                            <span>92%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: 92%;"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>History</span>
                            <span>78%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: 78%;"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>Geography</span>
                            <span>88%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: 88%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>⚡ QuizPro - Advanced Quiz Platform</p>
        <p style="margin-top: 1rem;">© 2024 QuizPro. All rights reserved. | Made for Balasri</p>
    </footer>
</body>
</html>