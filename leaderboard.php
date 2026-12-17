<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizPro - Leaderboard</title>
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

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .stat-value {
            font-size: 1.5rem;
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

        .section-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .leaderboard-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .performance-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
        }

        .card-title {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .leaderboard-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .level-btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 50px;
            background: #e6eef9;
            color: #4a6b8a;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .level-btn.active {
            background: #2c3e50;
            color: white;
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
        }

        .level-btn:hover {
            transform: translateY(-2px);
        }

        .leaderboard-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }

        .table-header {
            display: grid;
            grid-template-columns: 60px 1fr 100px 80px;
            padding: 1rem;
            background: #2c3e50;
            color: white;
            font-weight: 600;
        }

        .leaderboard-row {
            display: grid;
            grid-template-columns: 60px 1fr 100px 80px;
            padding: 1rem;
            border-bottom: 1px solid #e6eef9;
            align-items: center;
        }

        .leaderboard-row:last-child {
            border-bottom: none;
        }

        .rank-gold {
            color: #ffd700;
            font-weight: 700;
        }

        .rank-silver {
            color: #c0c0c0;
            font-weight: 700;
        }

        .rank-bronze {
            color: #cd7f32;
            font-weight: 700;
        }

        .user-row {
            background: #fff3cd;
        }

        .level-graph-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
        }

        .level-selector {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .graph-container {
            position: relative;
            height: 200px;
            margin: 2rem 0;
            display: flex;
            align-items: flex-end;
            gap: 1rem;
        }

        .graph-bar {
            flex: 1;
            background: #e6eef9;
            border-radius: 12px 12px 0 0;
            position: relative;
            transition: height 0.5s ease;
            min-width: 40px;
        }

        .graph-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, #2c3e50, #4a6b8a);
            border-radius: 12px 12px 0 0;
            transition: height 0.5s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding-bottom: 5px;
        }

        .graph-label {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.8rem;
            color: #4a6b8a;
            white-space: nowrap;
        }

        .level-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 3rem;
            text-align: center;
        }

        .stat-item {
            padding: 1rem;
            background: #e6eef9;
            border-radius: 12px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-label {
            color: #4a6b8a;
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        .progress-bar-container {
            width: 100%;
            height: 12px;
            background: #e6eef9;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c3e50, #4a6b8a);
            border-radius: 20px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-end;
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
            .leaderboard-container {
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
            <span>🏆</span>
            <span>Champions Leaderboard</span>
        </h1>
        
        <div class="leaderboard-container">
            <div class="performance-card">
                <div class="leaderboard-tabs">
                    <button class="level-btn active" onclick="filterLeaderboard('all', this)">All Time</button>
                    <button class="level-btn" onclick="filterLeaderboard('month', this)">This Month</button>
                    <button class="level-btn" onclick="filterLeaderboard('week', this)">This Week</button>
                </div>

                <div class="leaderboard-table">
                    <div class="table-header">
                        <span>Rank</span>
                        <span>Player</span>
                        <span>Score</span>
                        <span>Level</span>
                    </div>
                    
                    <div class="leaderboard-row">
                        <span class="rank-gold">🥇 1</span>
                        <span>Alex Johnson</span>
                        <span>12,450</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">15</span> ⭐</span>
                    </div>
                    
                    <div class="leaderboard-row">
                        <span class="rank-silver">🥈 2</span>
                        <span>Sarah Williams</span>
                        <span>11,820</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">14</span> ⭐</span>
                    </div>
                    
                    <div class="leaderboard-row">
                        <span class="rank-bronze">🥉 3</span>
                        <span>Mike Chen</span>
                        <span>11,210</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">14</span> ⭐</span>
                    </div>
                    
                    <div class="leaderboard-row">
                        <span style="font-weight: 600;">4</span>
                        <span>Emma Davis</span>
                        <span>10,890</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">13</span> ⭐</span>
                    </div>
                    
                    <div class="leaderboard-row">
                        <span style="font-weight: 600;">5</span>
                        <span>James Wilson</span>
                        <span>10,450</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">13</span> ⭐</span>
                    </div>

                    <div class="leaderboard-row user-row">
                        <span style="font-weight: 600; color: #2c3e50;">42</span>
                        <span style="font-weight: 600; color: #2c3e50;">Balasri</span>
                        <span style="font-weight: 600; color: #2c3e50;">5,230</span>
                        <span><span style="color: #2c3e50; font-weight: 600;">12</span> ⭐</span>
                    </div>
                </div>
            </div>

            <div class="level-graph-card">
                <div class="card-title">
                    <span>📈</span>
                    <span>Balasri's Daily Performance</span>
                </div>

                <div class="level-selector">
                    <button class="level-btn active" onclick="showLevelGraph('week', this)">This Week</button>
                    <button class="level-btn" onclick="showLevelGraph('month', this)">This Month</button>
                    <button class="level-btn" onclick="showLevelGraph('year', this)">This Year</button>
                </div>

                <div class="graph-container">
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 65%;">65%</div>
                        <span class="graph-label">Mon</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 80%;">80%</div>
                        <span class="graph-label">Tue</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 72%;">72%</div>
                        <span class="graph-label">Wed</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 88%;">88%</div>
                        <span class="graph-label">Thu</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 94%;">94%</div>
                        <span class="graph-label">Fri</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 70%;">70%</div>
                        <span class="graph-label">Sat</span>
                    </div>
                    <div class="graph-bar">
                        <div class="graph-fill" style="height: 82%;">82%</div>
                        <span class="graph-label">Sun</span>
                    </div>
                </div>

                <div class="level-stats">
                    <div class="stat-item">
                        <div class="stat-value">12</div>
                        <div class="stat-label">Current Level</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">2,450</div>
                        <div class="stat-label">XP This Week</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">#42</div>
                        <div class="stat-label">Global Rank</div>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; padding: 1rem; background: #e6eef9; border-radius: 12px;">
                    <div style="display: flex; justify-content: space-between; color: #2c3e50;">
                        <span>Next Level (13):</span>
                        <span>550/1,000 XP</span>
                    </div>
                    <div class="progress-bar-container" style="margin-top: 0.5rem;">
                        <div class="progress-fill" style="width: 55%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>⚡ QuizPro - Advanced Quiz Platform</p>
        <p style="margin-top: 1rem;">© 2024 QuizPro. All rights reserved. | Made for Balasri</p>
    </footer>

    <script>
        function filterLeaderboard(period, element) {
            document.querySelectorAll('.level-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            element.classList.add('active');
            alert(`Showing ${period} leaderboard`);
        }

        function showLevelGraph(period, element) {
            document.querySelectorAll('.level-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            element.classList.add('active');
            alert(`Showing ${period} performance graph`);
        }
    </script>
</body>
</html>