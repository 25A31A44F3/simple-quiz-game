<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizPro - Quizzes</title>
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

        .quiz-info h3 {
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

        .filter-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-bar {
            flex: 1;
            padding: 1rem;
            border: 2px solid #2c3e50;
            border-radius: 50px;
            font-size: 1rem;
            background: white;
            min-width: 250px;
        }

        .filter-select {
            padding: 1rem;
            border: 2px solid #2c3e50;
            border-radius: 50px;
            background: white;
            color: #2c3e50;
            font-weight: 600;
            min-width: 150px;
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

        .quiz-meta {
            display: flex;
            gap: 1rem;
            margin: 0.5rem 0;
            color: #4a6b8a;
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
        }

        .play-button:hover {
            background: #2c3e50;
            color: white;
            border-color: #ffd700;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(44, 62, 80, 0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 30px;
            padding: 2rem;
            max-width: 600px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(44, 62, 80, 0.4);
            border: 3px solid #ffd700;
        }

        .close-modal {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: #2c3e50;
        }

        .modal-content h2 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .quiz-progress {
            margin: 1rem 0;
            color: #4a6b8a;
        }

        .question-text {
            font-size: 1.2rem;
            margin: 1rem 0;
            color: #2c3e50;
        }

        .option-item {
            padding: 1rem;
            border: 2px solid #e6eef9;
            border-radius: 12px;
            margin: 0.5rem 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .option-item:hover {
            border-color: #2c3e50;
            background: #e6eef9;
        }

        .option-item.selected {
            background: #2c3e50;
            color: white;
            border-color: #ffd700;
        }

        .quiz-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .nav-btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #2c3e50;
            color: white;
        }

        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(44, 62, 80, 0.3);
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
            .filter-section {
                flex-direction: column;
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
            <span>❓</span>
            <span>All Quizzes</span>
        </h1>
        
        <div class="filter-section">
            <input type="text" class="search-bar" placeholder="🔍 Search quizzes...">
            <select class="filter-select">
                <option>All Categories</option>
                <option>Science</option>
                <option>History</option>
                <option>Geography</option>
                <option>Entertainment</option>
                <option>Sports</option>
                <option>Technology</option>
            </select>
            <select class="filter-select">
                <option>Sort by: Popular</option>
                <option>Sort by: Newest</option>
                <option>Sort by: Difficulty</option>
            </select>
        </div>

        <div class="quiz-grid">
            <div class="quiz-card">
                <div class="quiz-image">🔬</div>
                <div class="quiz-info">
                    <h3>Quantum Physics</h3>
                    <p>Advanced physics concepts · 20 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.8</span>
                        <span>📊 Difficulty: Hard</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(1)">Start Quiz</button>
                </div>
            </div>
            <div class="quiz-card">
                <div class="quiz-image">📜</div>
                <div class="quiz-info">
                    <h3>Ancient Egypt</h3>
                    <p>Pyramids, Pharaohs, and more · 15 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.7</span>
                        <span>📊 Difficulty: Medium</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(2)">Start Quiz</button>
                </div>
            </div>
            <div class="quiz-card">
                <div class="quiz-image">🌍</div>
                <div class="quiz-info">
                    <h3>World Capitals</h3>
                    <p>Test your knowledge of capitals · 25 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.9</span>
                        <span>📊 Difficulty: Easy</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(3)">Start Quiz</button>
                </div>
            </div>
            <div class="quiz-card">
                <div class="quiz-image">🎬</div>
                <div class="quiz-info">
                    <h3>Oscar Winners</h3>
                    <p>Best Picture through the years · 18 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.6</span>
                        <span>📊 Difficulty: Medium</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(4)">Start Quiz</button>
                </div>
            </div>
            <div class="quiz-card">
                <div class="quiz-image">⚽</div>
                <div class="quiz-info">
                    <h3>World Cup History</h3>
                    <p>Football championship facts · 22 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.8</span>
                        <span>📊 Difficulty: Hard</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(5)">Start Quiz</button>
                </div>
            </div>
            <div class="quiz-card">
                <div class="quiz-image">💻</div>
                <div class="quiz-info">
                    <h3>Programming Basics</h3>
                    <p>Python, JavaScript, and more · 30 questions</p>
                    <div class="quiz-meta">
                        <span>⭐ 4.9</span>
                        <span>📊 Difficulty: Medium</span>
                    </div>
                    <button class="play-button" onclick="startQuiz(6)">Start Quiz</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Modal -->
    <div id="quizModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeQuiz()">&times;</span>
            <h2 id="quizTitle">Science Quiz</h2>
            <div class="quiz-progress" id="quizProgress">Question 1 of 10</div>
            <div class="question-text" id="questionText">What is the capital of France?</div>
            <div class="options-list" id="optionsList">
                <div class="option-item" onclick="selectOption(this)">London</div>
                <div class="option-item" onclick="selectOption(this)">Berlin</div>
                <div class="option-item" onclick="selectOption(this)">Paris</div>
                <div class="option-item" onclick="selectOption(this)">Madrid</div>
            </div>
            <div class="quiz-navigation">
                <button class="nav-btn" onclick="prevQuestion()">Previous</button>
                <button class="nav-btn" onclick="nextQuestion()">Next</button>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>⚡ QuizPro - Advanced Quiz Platform</p>
        <p style="margin-top: 1rem;">© 2024 QuizPro. All rights reserved. | Made for Balasri</p>
    </footer>

    <script>
        let currentQuestion = 0;

        function startQuiz(quizId) {
            const titles = {
                1: 'Quantum Physics',
                2: 'Ancient Egypt',
                3: 'World Capitals',
                4: 'Oscar Winners',
                5: 'World Cup History',
                6: 'Programming Basics'
            };
            document.getElementById('quizTitle').textContent = titles[quizId] || 'Science Quiz';
            document.getElementById('quizModal').classList.add('active');
            currentQuestion = 0;
            updateQuestion();
        }

        function closeQuiz() {
            document.getElementById('quizModal').classList.remove('active');
        }

        function selectOption(option) {
            document.querySelectorAll('.option-item').forEach(opt => {
                opt.classList.remove('selected');
            });
            option.classList.add('selected');
        }

        function prevQuestion() {
            if (currentQuestion > 0) {
                currentQuestion--;
                updateQuestion();
            }
        }

        function nextQuestion() {
            if (currentQuestion < 9) {
                currentQuestion++;
                updateQuestion();
            } else {
                alert('Quiz completed!');
                closeQuiz();
            }
        }

        function updateQuestion() {
            document.getElementById('quizProgress').textContent = `Question ${currentQuestion + 1} of 10`;
            const questions = [
                'What is the capital of France?',
                'Which planet is known as the Red Planet?',
                'Who painted the Mona Lisa?',
                'What is the largest ocean on Earth?',
                'In which year did World War II end?'
            ];
            document.getElementById('questionText').textContent = questions[currentQuestion % questions.length];
            
            document.querySelectorAll('.option-item').forEach(opt => {
                opt.classList.remove('selected');
            });
        }
    </script>
</body>
</html>