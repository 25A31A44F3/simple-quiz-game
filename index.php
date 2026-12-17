<?php
require_once 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get dynamic data
$user_id = $_SESSION['user_id'];

// Get category-wise performance
$category_performance = [];
$perf_query = "SELECT 
                    c.name,
                    c.color,
                    AVG(s.percentage) as avg_percentage,
                    COUNT(s.id) as attempts
                FROM scores s
                JOIN categories c ON s.category_id = c.id
                WHERE s.user_id = ?
                GROUP BY s.category_id
                ORDER BY avg_percentage DESC";
$stmt = mysqli_prepare($conn, $perf_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$perf_result = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($perf_result)) {
    $category_performance[] = $row;
}

// Get daily updates/news
$updates_query = "SELECT 
                    'score' as type,
                    CONCAT(u.username, ' scored ', s.score, '/', s.total_questions, ' in ', c.name) as description,
                    s.played_at as created_at,
                    s.score as value
                FROM scores s
                JOIN users u ON s.user_id = u.id
                JOIN categories c ON s.category_id = c.id
                ORDER BY s.played_at DESC
                LIMIT 5";
$updates_result = mysqli_query($conn, $updates_query);
$updates = [];
while ($row = mysqli_fetch_assoc($updates_result)) {
    $updates[] = $row;
}

// Get recommended quizzes
$recommended_query = "SELECT 
                        q.*, 
                        c.name as category_name,
                        c.icon as category_icon
                    FROM questions q
                    JOIN categories c ON q.category_id = c.id
                    WHERE q.difficulty = 'Medium'
                    GROUP BY q.category_id
                    ORDER BY RAND()
                    LIMIT 3";
$recommended_result = mysqli_query($conn, $recommended_query);
$recommended = [];
while ($row = mysqli_fetch_assoc($recommended_result)) {
    $recommended[] = $row;
}

// Get user level based on total points
$level_query = "SELECT total_score FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $level_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$level_result = mysqli_stmt_get_result($stmt);
$user_points = mysqli_fetch_assoc($level_result)['total_score'];
$user_level = floor($user_points / 100) + 1;
$points_to_next = 100 - ($user_points % 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizPro - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* All your existing CSS styles remain exactly the same */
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

        .hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            letter-spacing: -0.02em;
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

        .quiz-info h3 {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        p, span, div, button, input, select, textarea, .nav-label, .update-desc, .reward-points, .quiz-count {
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
            text-transform: uppercase;
        }

        .main-content {
            padding: 2rem 5%;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .dashboard {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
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
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c3e50, #4a6b8a);
            border-radius: 20px;
            position: relative;
            animation: fillBar 1.5s ease-out;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .progress-fill::after {
            content: '';
            width: 20px;
            height: 20px;
            background: #ffd700;
            border-radius: 50%;
            position: absolute;
            right: -5px;
            top: -4px;
            box-shadow: 0 0 15px #ffd700;
            animation: glow 2s infinite;
        }

        @keyframes fillBar {
            from { width: 0; }
            to { width: var(--target); }
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 15px #ffd700; }
            50% { box-shadow: 0 0 25px #ffd700; }
        }

        .percentage-value {
            font-size: 0.8rem;
            color: white;
            margin-right: 8px;
            font-weight: 600;
            z-index: 1;
        }

        .rewards-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
        }

        .rewards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        .reward-item {
            background: linear-gradient(145deg, #f0f4f8, #e6eef9);
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            transition: transform 0.3s ease;
            border: 2px solid transparent;
        }

        .reward-item:hover {
            transform: translateY(-5px);
            border-color: #ffd700;
        }

        .reward-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .reward-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .reward-points {
            color: #4a6b8a;
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        .reward-progress {
            width: 100%;
            height: 4px;
            background: #d9e2ef;
            border-radius: 10px;
            margin-top: 0.8rem;
            overflow: hidden;
        }

        .reward-progress-fill {
            height: 100%;
            background: #ffd700;
            border-radius: 10px;
        }

        .hero-section {
            background: white;
            border-radius: 30px;
            padding: 3rem;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
            border: 1px solid #e6eef9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .hero-content {
            flex: 1;
        }

        .hero-image-container {
            flex: 0 0 300px;
            height: 250px;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(44, 62, 80, 0.2);
            border: 3px solid #ffd700;
        }

        .hero-image {
            font-size: 8rem;
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-image-decoration {
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: #ffd700;
            opacity: 0.2;
            border-radius: 50%;
        }

        .hero-image-decoration2 {
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 150px;
            height: 150px;
            background: #2c3e50;
            opacity: 0.1;
            border-radius: 50%;
        }

        .hero-title {
            font-size: 2.8rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .hero-highlight {
            color: #ffd700;
            text-shadow: 2px 2px 4px rgba(44, 62, 80, 0.1);
        }

        .cta-button {
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3);
            border: 2px solid #ffd700;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.4);
            background: linear-gradient(145deg, #4a6b8a, #2c3e50);
        }

        .updates-section {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
            border: 1px solid #e6eef9;
        }

        .updates-timeline {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .update-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: linear-gradient(145deg, #f0f4f8, #e6eef9);
            border-radius: 16px;
            transition: transform 0.3s ease;
            border-left: 4px solid #ffd700;
        }

        .update-item:hover {
            transform: translateX(10px);
        }

        .update-time {
            font-weight: 600;
            color: #2c3e50;
            min-width: 80px;
            font-size: 0.9rem;
        }

        .update-icon {
            font-size: 1.5rem;
            min-width: 40px;
            text-align: center;
        }

        .update-content {
            flex: 1;
        }

        .update-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }

        .update-desc {
            color: #4a6b8a;
            font-size: 0.9rem;
        }

        .update-badge {
            background: #ffd700;
            color: #2c3e50;
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .section-title {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .quiz-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(44, 62, 80, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e6eef9;
        }

        .quiz-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(44, 62, 80, 0.2);
            border-color: #ffd700;
        }

        .quiz-image {
            height: 120px;
            background: linear-gradient(145deg, #2c3e50, #4a6b8a);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            position: relative;
        }

        .quiz-info {
            padding: 1.5rem;
        }

        .quiz-info h3 {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .quiz-info p {
            color: #4a6b8a;
            margin-bottom: 1rem;
        }

        .play-button {
            width: 100%;
            background: #e6eef9;
            color: #2c3e50;
            border: 2px solid #2c3e50;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .play-button:hover {
            background: #2c3e50;
            color: white;
            border-color: #ffd700;
        }

        .footer {
            background: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
            border-top: 3px solid #2c3e50;
            color: #4a6b8a;
        }

        .no-data {
            text-align: center;
            color: #4a6b8a;
            padding: 2rem;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .dashboard {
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
            
            .updates-timeline {
                gap: 0.8rem;
            }
            
            .update-item {
                flex-wrap: wrap;
            }
            
            .update-time {
                min-width: 60px;
            }

            .hero-section {
                flex-direction: column;
                text-align: center;
            }

            .hero-image-container {
                flex: 0 0 200px;
                width: 100%;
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
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Welcome back, <span class="hero-highlight">
                    <?php 
                    if ($userData && isset($userData['full_name'])) {
                        $first_name = explode(' ', $userData['full_name'])[0];
                        echo htmlspecialchars($first_name);
                    } else {
                        echo 'Guest';
                    }
                    ?>!
                </span></h1>
                <p style="color: #4a6b8a; margin-bottom: 2rem;">
                    <?php 
                    $total_quizzes = isset($userStats['total_quizzes']) ? $userStats['total_quizzes'] : 0;
                    $avg_accuracy = isset($userStats['avg_accuracy']) ? round($userStats['avg_accuracy'], 1) : 0;
                    echo "You've completed $total_quizzes quizzes with $avg_accuracy% accuracy. Keep learning!";
                    ?>
                </p>
                <a href="quizzes.php" class="cta-button">Continue Learning →</a>
            </div>
            <div class="hero-image-container">
                <div class="hero-image-decoration"></div>
                <div class="hero-image-decoration2"></div>
                <div class="hero-image">🎯</div>
            </div>
        </div>

        <div class="updates-section">
            <div class="card-title">
                <span>📰</span>
                <span>Daily Updates</span>
            </div>
            
            <div class="updates-timeline">
                <?php if (empty($updates)): ?>
                    <div class="no-data">No recent updates available</div>
                <?php else: ?>
                    <?php foreach ($updates as $index => $update): 
                        $time_ago = '';
                        $update_time = strtotime($update['created_at']);
                        $time_diff = time() - $update_time;
                        
                        if ($time_diff < 60) {
                            $time_ago = 'Just now';
                        } elseif ($time_diff < 3600) {
                            $minutes = floor($time_diff / 60);
                            $time_ago = $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
                        } elseif ($time_diff < 86400) {
                            $hours = floor($time_diff / 3600);
                            $time_ago = $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
                        } else {
                            $days = floor($time_diff / 86400);
                            $time_ago = $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
                        }
                        
                        $badge = 'New';
                        $icon = '🏆';
                        if ($index == 0) $badge = 'New';
                        else if ($index == 1) $badge = 'New';
                        else $badge = 'Hot';
                    ?>
                    <div class="update-item">
                        <span class="update-time"><?php echo $time_ago; ?></span>
                        <span class="update-icon"><?php echo $icon; ?></span>
                        <div class="update-content">
                            <div class="update-title">New Score Record</div>
                            <div class="update-desc"><?php echo htmlspecialchars($update['description']); ?></div>
                        </div>
                        <span class="update-badge"><?php echo $badge; ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="dashboard">
            <div class="performance-card">
                <div class="card-title">
                    <span>📊</span>
                    <span>Your Performance</span>
                </div>
                
                <div class="progress-bars">
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>Overall Accuracy</span>
                            <span><?php echo isset($userStats['avg_accuracy']) ? round($userStats['avg_accuracy'], 1) : 0; ?>%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: <?php echo isset($userStats['avg_accuracy']) ? round($userStats['avg_accuracy']) : 0; ?>%;">
                                <span class="percentage-value"><?php echo isset($userStats['avg_accuracy']) ? round($userStats['avg_accuracy']) : 0; ?>%</span>
                            </div>
                        </div>
                    </div>

                    <?php 
                    $display_categories = array_slice($category_performance, 0, 3);
                    foreach ($display_categories as $cat): 
                        $percentage = round($cat['avg_percentage']);
                    ?>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span><?php echo htmlspecialchars($cat['name']); ?></span>
                            <span><?php echo $percentage; ?>%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%;">
                                <span class="percentage-value"><?php echo $percentage; ?>%</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rewards-card">
                <div class="card-title">
                    <span>🎁</span>
                    <span>Your Rewards</span>
                </div>
                
                <div class="rewards-grid">
                    <?php 
                    $achievements = [
                        ['icon' => '🏅', 'name' => 'Perfect Streak', 'progress' => min(($userStats['total_quizzes'] ?? 0) * 10, 100)],
                        ['icon' => '⭐', 'name' => 'Quiz Master', 'progress' => min(($userStats['total_points'] ?? 0) / 5, 100)],
                        ['icon' => '🔬', 'name' => 'Science Expert', 'progress' => 0],
                        ['icon' => '🌍', 'name' => 'Globe Trotter', 'progress' => 0]
                    ];
                    
                    foreach ($achievements as $achievement): 
                    ?>
                    <div class="reward-item">
                        <div class="reward-icon"><?php echo $achievement['icon']; ?></div>
                        <div class="reward-name"><?php echo $achievement['name']; ?></div>
                        <div class="reward-points"><?php echo round($achievement['progress']); ?>%</div>
                        <div class="reward-progress">
                            <div class="reward-progress-fill" style="width: <?php echo $achievement['progress']; ?>%;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top: 1.5rem; padding: 1rem; background: #e6eef9; border-radius: 12px;">
                    <div style="display: flex; justify-content: space-between; color: #2c3e50;">
                        <span>Next Level:</span>
                        <span>🏆 Level <?php echo $user_level + 1; ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 0.5rem; font-size: 0.9rem; color: #4a6b8a;">
                        <span>Progress: <?php echo $user_points % 100; ?>/100 points</span>
                        <span><?php echo $points_to_next; ?> points to go</span>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">
            <span>🔥</span>
            <span>Recommended Quizzes</span>
        </h2>

        <div class="quiz-grid">
            <?php if (empty($recommended)): ?>
                <div class="no-data" style="grid-column: 1/-1;">No quizzes available at the moment</div>
            <?php else: ?>
                <?php foreach ($recommended as $quiz): ?>
                <div class="quiz-card">
                    <div class="quiz-image"><?php echo htmlspecialchars($quiz['category_icon'] ?? '📝'); ?></div>
                    <div class="quiz-info">
                        <h3><?php echo htmlspecialchars($quiz['category_name']); ?> Quiz</h3>
                        <p><?php echo $quiz['points']; ?> points · <?php echo $quiz['difficulty']; ?></p>
                        <a href="quiz.php?category=<?php echo $quiz['category_id']; ?>" class="play-button">Start Quiz</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>⚡ QuizPro - Advanced Quiz Platform</p>
        <p style="margin-top: 1rem;">© 2024 QuizPro. All rights reserved. | Made for Quiz Enthusiasts</p>
    </footer>
</body>
</html>