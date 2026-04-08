<?php
/**
 * Movie Card Component
 * A modern card component for displaying movie information
 * 
 * Usage:
 * include __DIR__ . '/includes/components/movie-card.php';
 * renderMovieCard([
 *   'title' => 'Movie Title',
 *   'image' => 'path/to/image.jpg',
 *   'rating' => '8.5',
 *   'genre' => 'Action, Thriller',
 *   'duration' => '2h 30m',
 *   'language' => 'Hindi',
 *   'link' => '../index.php?r=movie-stree2',
 *   'cast' => ['Actor 1', 'Actor 2']
 * ]);
 */

function renderMovieCard($movie) {
  $title = htmlspecialchars($movie['title'] ?? 'Untitled');
  $image = htmlspecialchars($movie['image'] ?? '../img/movies/default.jpg');
  $rating = htmlspecialchars($movie['rating'] ?? 'N/A');
  $genre = htmlspecialchars($movie['genre'] ?? '');
  $duration = htmlspecialchars($movie['duration'] ?? '');
  $language = htmlspecialchars($movie['language'] ?? '');
  $link = htmlspecialchars($movie['link'] ?? '#');
  $cast = $movie['cast'] ?? [];
  
  // Determine rating color
  $ratingClass = 'badge-primary';
  $ratingNum = floatval($rating);
  if ($ratingNum >= 8) {
    $ratingClass = 'badge-gold';
  } elseif ($ratingNum >= 6) {
    $ratingClass = 'badge-silver';
  }
  ?>
  <style>
    .movie-card {
      position: relative;
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all var(--transition-base);
      border: 1px solid rgba(255, 255, 255, 0.05);
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .movie-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(229, 9, 20, 0.3);
      border-color: var(--primary);
    }
    
    .movie-card-image {
      position: relative;
      width: 100%;
      padding-top: 150%; /* 2:3 aspect ratio */
      overflow: hidden;
    }
    
    .movie-card-image img {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform var(--transition-base);
    }
    
    .movie-card:hover .movie-card-image img {
      transform: scale(1.05);
    }
    
    .movie-card-badge {
      position: absolute;
      top: var(--space-3);
      right: var(--space-3);
      display: flex;
      align-items: center;
      gap: var(--space-1);
      padding: var(--space-2) var(--space-3);
      border-radius: var(--radius-full);
      font-weight: 700;
      font-size: 0.9rem;
      z-index: 2;
    }
    
    .movie-card-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, transparent 100%);
      padding: var(--space-4);
      transform: translateY(100%);
      transition: transform var(--transition-base);
    }
    
    .movie-card:hover .movie-card-overlay {
      transform: translateY(0);
    }
    
    .movie-card-play {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 60px;
      height: 60px;
      background: rgba(229, 9, 20, 0.9);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: all var(--transition-base);
      z-index: 2;
    }
    
    .movie-card:hover .movie-card-play {
      opacity: 1;
      transform: translate(-50%, -50%) scale(1.1);
    }
    
    .movie-card-play i {
      font-size: 1.5rem;
      color: white;
      margin-left: 4px;
    }
    
    .movie-card-content {
      padding: var(--space-4);
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: var(--space-3);
    }
    
    .movie-card-title {
      font-family: var(--font-heading);
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--light);
      margin: 0;
      line-height: 1.3;
    }
    
    .movie-card-meta {
      display: flex;
      flex-wrap: wrap;
      gap: var(--space-2);
      font-size: 0.85rem;
      color: var(--light-300);
    }
    
    .movie-card-meta span {
      display: flex;
      align-items: center;
      gap: var(--space-1);
    }
    
    .movie-card-genre {
      color: var(--light-400);
      font-size: 0.9rem;
    }
    
    .movie-card-cast {
      display: flex;
      align-items: center;
      gap: var(--space-2);
      margin-top: auto;
    }
    
    .cast-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 2px solid var(--primary);
      margin-left: -8px;
      transition: all var(--transition-fast);
    }
    
    .cast-avatar:first-child {
      margin-left: 0;
    }
    
    .cast-avatar:hover {
      transform: scale(1.2);
      z-index: 2;
    }
    
    .movie-card-actions {
      display: flex;
      gap: var(--space-2);
      margin-top: var(--space-2);
    }
    
    .movie-card-btn {
      flex: 1;
      padding: var(--space-3);
      border-radius: var(--radius-md);
      font-weight: 600;
      text-align: center;
      transition: all var(--transition-fast);
      border: none;
      cursor: pointer;
    }
    
    .movie-card-btn-primary {
      background: var(--primary);
      color: white;
    }
    
    .movie-card-btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(229, 9, 20, 0.4);
    }
    
    .movie-card-btn-outline {
      background: transparent;
      color: var(--light);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .movie-card-btn-outline:hover {
      background: var(--glass-bg);
      border-color: var(--primary);
      color: var(--primary);
    }
  </style>
  
  <div class="movie-card">
    <div class="movie-card-image">
      <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>">
      
      <?php if ($rating && $rating !== 'N/A'): ?>
        <div class="movie-card-badge <?php echo $ratingClass; ?>">
          <i class="fas fa-star"></i>
          <span><?php echo $rating; ?></span>
        </div>
      <?php endif; ?>
      
      <a href="<?php echo $link; ?>" class="movie-card-play">
        <i class="fas fa-play"></i>
      </a>
      
      <div class="movie-card-overlay">
        <div class="movie-card-meta">
          <?php if ($duration): ?>
            <span><i class="far fa-clock"></i> <?php echo $duration; ?></span>
          <?php endif; ?>
          <?php if ($language): ?>
            <span><i class="fas fa-language"></i> <?php echo $language; ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <div class="movie-card-content">
      <h3 class="movie-card-title"><?php echo $title; ?></h3>
      
      <?php if ($genre): ?>
        <p class="movie-card-genre"><?php echo $genre; ?></p>
      <?php endif; ?>
      
      <?php if (!empty($cast)): ?>
        <div class="movie-card-cast">
          <?php foreach (array_slice($cast, 0, 4) as $actor): ?>
            <div class="cast-avatar" title="<?php echo htmlspecialchars($actor); ?>" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.7rem;">
              <?php echo strtoupper(substr($actor, 0, 1)); ?>
            </div>
          <?php endforeach; ?>
          <?php if (count($cast) > 4): ?>
            <span style="color: var(--light-400); font-size: 0.85rem;">+<?php echo count($cast) - 4; ?></span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      
      <div class="movie-card-actions">
        <a href="<?php echo $link; ?>" class="movie-card-btn movie-card-btn-primary">
          <i class="fas fa-ticket-alt"></i> Book Now
        </a>
        <a href="<?php echo $link; ?>" class="movie-card-btn movie-card-btn-outline">
          <i class="fas fa-info-circle"></i>
        </a>
      </div>
    </div>
  </div>
  <?php
}

/**
 * Render a grid of movie cards
 */
function renderMovieGrid($movies, $columns = 4) {
  ?>
  <style>
    .movie-grid {
      display: grid;
      grid-template-columns: repeat(<?php echo $columns; ?>, 1fr);
      gap: var(--space-6);
      padding: var(--space-4) 0;
    }
    
    @media (max-width: 1200px) {
      .movie-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    
    @media (max-width: 768px) {
      .movie-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-4);
      }
    }
    
    @media (max-width: 480px) {
      .movie-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
  
  <div class="movie-grid">
    <?php foreach ($movies as $movie): ?>
      <?php renderMovieCard($movie); ?>
    <?php endforeach; ?>
  </div>
  <?php
}
?>
