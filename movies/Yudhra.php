<?php
session_start();
$_SESSION["movie"] ="Yudhra";
$_SESSION["moviecode"] = "Yudhra";
if(!isset($_SESSION["name"]))
header("location:../login.php");
$name=$gender=$phone=$email=$city = "";
$name=$_SESSION["name"];
$gender=$_SESSION["gender"];
$phone=$_SESSION["phone"];
$city=$_SESSION["city"];
$email=$_SESSION["email"];
$member=$_SESSION["member"];
$movie=$_SESSION["movie"];
$moviecode = $_SESSION["moviecode"];

// Include modern components
include __DIR__ . '/../includes/components/navbar.php';
include __DIR__ . '/../includes/components/footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Yudhra - Book Movie Tickets">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yudhra — MovieBazaar</title>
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
            padding: var(--space-12) 0;
            margin-top: 70px;
        }
        
        .movie-hero-content {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: var(--space-8);
            align-items: start;
        }
        
        .movie-poster {
            width: 100%;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .movie-info h1 {
            font-family: var(--font-heading);
            font-size: 3rem;
            margin-bottom: var(--space-4);
            color: var(--light);
        }
        
        .movie-meta {
            display: flex;
            gap: var(--space-4);
            flex-wrap: wrap;
            margin-bottom: var(--space-6);
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            color: var(--light-300);
        }
        
        .meta-item i {
            color: var(--primary);
        }
        
        .genre-tags {
            display: flex;
            gap: var(--space-2);
            margin-bottom: var(--space-6);
        }
        
        .genre-tag {
            padding: var(--space-2) var(--space-4);
            background: var(--glass-bg);
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .movie-description {
            margin-bottom: var(--space-6);
        }
        
        .movie-description h3 {
            color: var(--primary);
            margin-bottom: var(--space-3);
        }
        
        .movie-description p {
            color: var(--light-400);
            line-height: 1.8;
        }
        
        .book-btn {
            display: inline-flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4) var(--space-8);
            background: var(--primary);
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            text-decoration: none;
            transition: all var(--transition-base);
        }
        
        .book-btn:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.5);
        }
        
        /* Cast Section */
        .cast-section {
            padding: var(--space-12) 0;
        }
        
        .cast-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-6);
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
            height: 250px;
            object-fit: cover;
        }
        
        .cast-info {
            padding: var(--space-4);
        }
        
        .cast-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--light);
        }
        
        /* Trailer Section */
        .trailer-section {
            padding: var(--space-12) 0;
            background: linear-gradient(180deg, rgba(15,15,15,1) 0%, var(--dark) 100%);
        }
        
        .trailer-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .trailer-wrapper {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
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
            .movie-hero-content {
                grid-template-columns: 1fr;
            }
            
            .movie-info h1 {
                font-size: 2rem;
            }
            
            .cast-grid {
                grid-template-columns: repeat(2, 1fr);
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
                <img src="../img/movies/yudhra.jpg" alt="Yudhra" class="movie-poster">
            </div>
            
            <div class="movie-info">
                <h1>Yudhra</h1>
                
                <div class="movie-meta">
                    <div class="meta-item">
                        <i class="far fa-clock"></i>
                        <span>2h 30m</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-star"></i>
                        <span>7.5/10</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-language"></i>
                        <span>Hindi</span>
                    </div>
                </div>
                
                <div class="genre-tags">
                    <span class="genre-tag">Action</span>
                    <span class="genre-tag">Drama</span>
                    <span class="genre-tag">Thriller</span>
                </div>
                
                <div class="movie-description">
                    <h3><i class="fas fa-info-circle"></i> About the Movie</h3>
                    <p>
                        The story revolves around Yudhra, played by Siddhant Chaturvedi. A boy orphaned at birth, 
                        he has anger issues. Doctors had told Rehman and Karthick (played by Ram Kapoor and Gajraj Rao), 
                        friends of his deceased father, a cop, that since the mother died before giving birth, 
                        the blood supply was cut off for five minutes. This intense action thriller follows 
                        Yudhra's journey as he battles his inner demons while seeking justice.
                    </p>
                </div>
                
                <div class="meta-item" style="margin-bottom: var(--space-6);">
                    <i class="fas fa-film"></i>
                    <span><strong>Directed by:</strong> Ravi Udyawar</span>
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
            <div class="cast-card">
                <img src="../img/movies/Siddhant.jpg" alt="Siddhant Chaturvedi" class="cast-photo">
                <div class="cast-info">
                    <div class="cast-name">Siddhant Chaturvedi</div>
                    <div class="text-muted" style="font-size: 0.9rem;">as Yudhra</div>
                </div>
            </div>
            
            <div class="cast-card">
                <img src="../img/movies/Malavika.jpg" alt="Malavika Mohanan" class="cast-photo">
                <div class="cast-info">
                    <div class="cast-name">Malavika Mohanan</div>
                    <div class="text-muted" style="font-size: 0.9rem;">Lead Role</div>
                </div>
            </div>
            
            <div class="cast-card">
                <img src="../img/movies/Raghav.jpeg" alt="Raghav Juyal" class="cast-photo">
                <div class="cast-info">
                    <div class="cast-name">Raghav Juyal</div>
                    <div class="text-muted" style="font-size: 0.9rem;">Antagonist</div>
                </div>
            </div>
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
                    src="https://www.youtube.com/embed/5SrgUF4DXeQ?si=_13fjoLHP5W02URX" 
                    title="Yudhra Official Trailer" 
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
