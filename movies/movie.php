<?php
session_start();
if(!isset($_SESSION["name"])) {
    header("location:../login.php");
    exit;
}

$name = $_SESSION["name"];
$gender = $_SESSION["gender"];
$phone = $_SESSION["phone"];
$city = $_SESSION["city"];
$email = $_SESSION["email"];
$member = $_SESSION["member"];

// Get movie ID from URL parameter
$movieId = isset($_GET['id']) ? trim($_GET['id']) : '';

// Movie database - Add all your movies here
$movies = [
    'stree2' => [
        'title' => 'Stree 2: Sarkate Ka Aatank',
        'code' => 'Stree2',
        'image' => '../img/movies/Stree2.jfif',
        'rating' => '8.2',
        'duration' => '2h 27m',
        'language' => 'Hindi',
        'genres' => ['Horror', 'Comedy'],
        'director' => 'Amar Kaushik',
        'description' => 'After the events of Stree, the town of Chanderi is being haunted again. This time, women are mysteriously abducted by a terrifying headless entity. Stree returns to aid Vicky and his friends in fighting this new threat.',
        'cast' => [
            ['name' => 'Rajkummar Rao', 'image' => '../img/movies/Rajkumar_Rao.jfif', 'role' => 'Vicky'],
            ['name' => 'Shraddha Kapoor', 'image' => '../img/movies/shraddhakapoor.jfif', 'role' => 'Stree'],
            ['name' => 'Pankaj Tripathi', 'image' => '../img/movies/Pankaj_Tripathi.jfif', 'role' => 'Rudra']
        ],
        'trailer' => 'https://www.youtube.com/embed/KVnheaKFlXY'
    ],
    'yudhra' => [
        'title' => 'Yudhra',
        'code' => 'Yudhra',
        'image' => '../img/movies/yudhra.jpg',
        'rating' => '7.5',
        'duration' => '2h 30m',
        'language' => 'Hindi',
        'genres' => ['Action', 'Drama', 'Thriller'],
        'director' => 'Ravi Udyawar',
        'description' => 'The story revolves around Yudhra, a boy orphaned at birth with anger issues. Doctors had told Rehman and Karthick, friends of his deceased father (a cop), that since the mother died before giving birth, the blood supply was cut off for five minutes. This intense action thriller follows Yudhra\'s journey as he battles his inner demons while seeking justice.',
        'cast' => [
            ['name' => 'Siddhant Chaturvedi', 'image' => '../img/movies/Siddhant.jpg', 'role' => 'Yudhra'],
            ['name' => 'Malavika Mohanan', 'image' => '../img/movies/Malavika.jpg', 'role' => 'Lead Role'],
            ['name' => 'Raghav Juyal', 'image' => '../img/movies/Raghav.jpeg', 'role' => 'Antagonist']
        ],
        'trailer' => 'https://www.youtube.com/embed/5SrgUF4DXeQ'
    ],
    'veerzaara' => [
        'title' => 'Veer Zaara',
        'code' => 'VeerZaara',
        'image' => '../img/movies/veerzaara.jpg',
        'rating' => '8.9',
        'duration' => '3h 12m',
        'language' => 'Hindi',
        'genres' => ['Romance', 'Drama'],
        'director' => 'Yash Chopra',
        'description' => 'A love story that transcends borders. Veer Pratap Singh, an Indian Air Force pilot, falls in love with Zaara, a Pakistani woman. Their love story is one of sacrifice, devotion, and the power of love that knows no boundaries. This timeless classic explores themes of love, duty, and the human spirit.',
        'cast' => [
            ['name' => 'Shah Rukh Khan', 'image' => '../img/movies/srk.jpg', 'role' => 'Veer Pratap Singh'],
            ['name' => 'Preity Zinta', 'image' => '../img/movies/preity.jfif', 'role' => 'Zaara Hayaat Khan'],
            ['name' => 'Priyanka Chopra', 'image' => '../img/movies/priyanka.jpg', 'role' => 'Saamiya Siddiqui']
        ],
        'trailer' => 'https://www.youtube.com/embed/tCPy0YBPE9U'
    ],
    'pushpa2' => [
        'title' => 'Pushpa 2: The Rule',
        'code' => 'Pushpa2',
        'image' => '../img/movies/Pushpa_2-_The_Rule.jpg',
        'rating' => '8.7',
        'duration' => '2h 45m',
        'language' => 'Telugu, Hindi',
        'genres' => ['Action', 'Drama', 'Thriller'],
        'director' => 'Sukumar',
        'description' => 'The second installment of the Pushpa franchise. After rising to power in the red sandalwood smuggling syndicate, Pushpa Raj faces new challenges and enemies. This action-packed sequel follows his journey as he consolidates his empire and fights to protect what he has built.',
        'cast' => [
            ['name' => 'Allu Arjun', 'image' => '../img/movies/allu.jpg', 'role' => 'Pushpa Raj'],
            ['name' => 'Rashmika Mandanna', 'image' => '../img/movies/rashmika.jpg', 'role' => 'Srivalli'],
            ['name' => 'Fahadh Faasil', 'image' => '../img/movies/fahadh.jpg', 'role' => 'Bhanwar Singh Shekhawat']
        ],
        'trailer' => 'https://www.youtube.com/embed/KFXuHIY6R6k'
    ]
];

// Check if movie exists
if (!$movieId || !isset($movies[$movieId])) {
    header("location:../index.php?r=index");
    exit;
}

$movie = $movies[$movieId];

// Set session variables for booking
$_SESSION["movie"] = $movie['title'];
$_SESSION["moviecode"] = $movie['code'];

// Include modern components
include __DIR__ . '/../includes/components/navbar.php';
include __DIR__ . '/../includes/components/footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="<?php echo htmlspecialchars($movie['title']); ?> - Book Movie Tickets">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> — MovieBazaar</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Modern CSS -->
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="icon" href="../img/logo2.png">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: var(--dark);
            color: var(--light);
        }
        
        /* Movie Hero Section */
        .movie-hero {
            background: linear-gradient(135deg, rgba(229, 9, 20, 0.1) 0%, rgba(10, 10, 10, 0.9) 100%);
            padding: var(--space-20) 0;
            margin-top: 70px;
        }
        
        .movie-hero-content {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: var(--space-10);
            align-items: start;
        }
        
        .movie-poster {
            width: 100%;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: transform var(--transition-base);
        }
        
        .movie-poster:hover {
            transform: scale(1.03);
        }
        
        .movie-info h1 {
            font-family: var(--font-heading);
            font-size: 3.5rem;
            margin-bottom: var(--space-5);
            color: var(--light);
            line-height: 1.1;
        }
        
        .movie-meta {
            display: flex;
            gap: var(--space-5);
            flex-wrap: wrap;
            margin-bottom: var(--space-8);
            padding: var(--space-4);
            background: rgba(0, 0, 0, 0.3);
            border-radius: var(--radius-md);
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            color: var(--light-300);
            font-size: 0.95rem;
        }
        
        .meta-item i {
            color: var(--primary);
        }
        
        .genre-tags {
            display: flex;
            gap: var(--space-3);
            margin-bottom: var(--space-8);
            flex-wrap: wrap;
        }
        
        .genre-tag {
            padding: var(--space-3) var(--space-5);
            background: var(--glass-bg);
            border-radius: var(--radius-full);
            font-size: 0.95rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all var(--transition-fast);
        }
        
        .genre-tag:hover {
            background: var(--glass-bg-hover);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .movie-description {
            margin-bottom: var(--space-8);
            padding: var(--space-6);
            background: rgba(0, 0, 0, 0.2);
            border-radius: var(--radius-md);
            border-left: 4px solid var(--primary);
        }
        
        .movie-description h3 {
            color: var(--primary);
            margin-bottom: var(--space-4);
            font-size: 1.4rem;
        }
        
        .movie-description p {
            color: var(--light-300);
            line-height: 1.9;
            font-size: 1.05rem;
        }
        
        .book-btn {
            display: inline-flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-5) var(--space-10);
            background: var(--primary);
            color: white;
            font-size: 1.15rem;
            font-weight: 700;
            border-radius: var(--radius-md);
            text-decoration: none;
            transition: all var(--transition-base);
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
            margin-top: var(--space-6);
        }
        
        .book-btn:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        /* Cast Section */
        .cast-section {
            padding: var(--space-16) 0;
            background: rgba(0, 0, 0, 0.1);
        }
        
        .cast-section h3 {
            font-size: 2rem;
            margin-bottom: var(--space-8);
            text-align: center;
            color: var(--light);
        }
        
        .cast-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: var(--space-8);
        }
        
        .cast-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            overflow: hidden;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-base);
        }
        
        .cast-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(229, 9, 20, 0.3);
            border-color: var(--primary);
        }
        
        .cast-photo {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        
        .cast-info {
            padding: var(--space-6);
        }
        
        .cast-name {
            font-weight: 600;
            font-size: 1.15rem;
            color: var(--light);
            margin-bottom: var(--space-3);
        }
        
        .cast-role {
            color: var(--light-400);
            font-size: 0.95rem;
        }
        
        /* Trailer Section */
        .trailer-section {
            padding: var(--space-16) 0;
            background: linear-gradient(180deg, rgba(15,15,15,1) 0%, var(--dark) 100%);
        }
        
        .trailer-section h3 {
            font-size: 2rem;
            margin-bottom: var(--space-8);
            text-align: center;
            color: var(--light);
        }
        
        .trailer-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 var(--space-6);
        }
        
        .trailer-wrapper {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: var(--dark);
        }
        
        .trailer-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        
        @media (max-width: 768px) {
            .movie-hero {
                padding: var(--space-12) 0;
            }
            
            .movie-hero-content {
                grid-template-columns: 1fr;
                gap: var(--space-8);
            }
            
            .movie-poster {
                width: 100%;
                max-width: 280px;
                margin: 0 auto;
            }
            
            .movie-info h1 {
                font-size: 2.5rem;
            }
            
            .cast-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: var(--space-4);
            }
            
            .cast-section,
            .trailer-section {
                padding: var(--space-12) 0;
            }
        }
        
        @media (max-width: 480px) {
            .movie-info h1 {
                font-size: 2rem;
            }
            
            .cast-grid {
                grid-template-columns: 1fr;
            }
            
            .genre-tags {
                gap: var(--space-2);
            }
            
            .genre-tag {
                padding: var(--space-2) var(--space-4);
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
<?php if (!isset($flash)) $flash = null; include __DIR__ . '/../includes/flash.php'; ?>
<?php renderNavbar('home', $name, $member); ?>

<!-- Movie Hero Section -->
<section class="movie-hero">
    <div class="container">
        <div class="movie-hero-content">
            <div>
                <img src="<?php echo htmlspecialchars($movie['image']); ?>" 
                     alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                     class="movie-poster">
            </div>
            
            <div class="movie-info">
                <h1><?php echo htmlspecialchars($movie['title']); ?></h1>
                
                <div class="movie-meta">
                    <div class="meta-item">
                        <i class="far fa-clock"></i>
                        <span><?php echo htmlspecialchars($movie['duration']); ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-star"></i>
                        <span><?php echo htmlspecialchars($movie['rating']); ?>/10</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-language"></i>
                        <span><?php echo htmlspecialchars($movie['language']); ?></span>
                    </div>
                </div>
                
                <div class="genre-tags">
                    <?php foreach ($movie['genres'] as $genre): ?>
                        <span class="genre-tag"><?php echo htmlspecialchars($genre); ?></span>
                    <?php endforeach; ?>
                </div>
                
                <div class="movie-description">
                    <h3><i class="fas fa-info-circle"></i> About the Movie</h3>
                    <p><?php echo htmlspecialchars($movie['description']); ?></p>
                </div>
                
                <div class="meta-item" style="margin-bottom: var(--space-6);">
                    <i class="fas fa-film"></i>
                    <span><strong>Directed by:</strong> <?php echo htmlspecialchars($movie['director']); ?></span>
                </div>
                
                <a href="../index.php?r=book" class="book-btn">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Book Tickets Now</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cast & Crew Section -->
<section class="cast-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-8);">
            <h2 class="heading-xl" style="color: var(--primary); margin-bottom: var(--space-3);">
                <i class="fas fa-users"></i> Cast & Crew
            </h2>
            <p class="text-lg text-muted">Meet the talented actors bringing this story to life</p>
        </div>
        
        <div class="cast-grid">
            <?php foreach ($movie['cast'] as $actor): ?>
                <div class="cast-card">
                    <img src="<?php echo htmlspecialchars($actor['image']); ?>" 
                         alt="<?php echo htmlspecialchars($actor['name']); ?>" 
                         class="cast-photo"
                         onerror="this.src='../img/movies/default-avatar.jpg'">
                    <div class="cast-info">
                        <div class="cast-name"><?php echo htmlspecialchars($actor['name']); ?></div>
                        <div class="cast-role"><?php echo htmlspecialchars($actor['role']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trailer Section -->
<section class="trailer-section">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-8);">
            <h2 class="heading-xl" style="color: var(--primary); margin-bottom: var(--space-3);">
                <i class="fas fa-play-circle"></i> Trailers & Clips
            </h2>
            <p class="text-lg text-muted">Watch the official trailer</p>
        </div>
        
        <div class="trailer-container">
            <div class="trailer-wrapper">
                <iframe 
                    src="<?php echo htmlspecialchars($movie['trailer']); ?>" 
                    title="<?php echo htmlspecialchars($movie['title']); ?> Official Trailer" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    referrerpolicy="strict-origin-when-cross-origin" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php renderFooter(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
