<?php
/**
 * Modern Navbar Component
 * A glassmorphism sticky navbar with mobile menu and profile dropdown
 * 
 * Usage:
 * include __DIR__ . '/includes/components/navbar.php';
 * renderNavbar($activePage, $userName, $userMember, $basePath);
 */

function renderNavbar($activePage = 'home', $userName = '', $userMember = '', $basePath = '../') {
  // Get session data if not provided
  if (empty($userName) && isset($_SESSION["name"])) {
    $userName = $_SESSION["name"];
  }
  if (empty($userMember) && isset($_SESSION["member"])) {
    $userMember = $_SESSION["member"];
  }
  
  $navItems = [
    'home' => ['label' => 'Home', 'route' => 'index', 'icon' => 'fa-home'],
    'dining' => ['label' => 'Dining', 'route' => 'dining', 'icon' => 'fa-utensils'],
    'membership' => ['label' => 'Membership', 'route' => 'membership', 'icon' => 'fa-crown'],
    'aboutus' => ['label' => 'About Us', 'route' => 'aboutus', 'icon' => 'fa-info-circle'],
  ];
  
  // Determine badge class based on membership
  $badgeClass = '';
  if ($userMember === 'gold') {
    $badgeClass = 'badge-gold';
  } elseif ($userMember === 'silver') {
    $badgeClass = 'badge-silver';
  }
  
  ?>
  <style>
    .modern-navbar {
      position: sticky;
      top: 0;
      z-index: var(--z-sticky);
      background: rgba(10, 10, 10, 0.85);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
      transition: all var(--transition-base);
      /* allow dropdowns to extend outside the navbar */
      overflow: visible;
    }
    
    .modern-navbar.scrolled {
      background: rgba(10, 10, 10, 0.95);
      box-shadow: var(--shadow-lg);
    }
    
    .navbar-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 var(--space-4);
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 70px;
    }

    /* Prevent navbar content from creating horizontal scroll */
    .navbar-container, .navbar-menu, .profile-trigger {
      max-width: 100%;
      box-sizing: border-box;
    }
    
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      font-family: var(--font-heading);
      font-size: 1.8rem;
      color: var(--primary);
      letter-spacing: 1px;
      text-shadow: 0 0 10px rgba(229, 9, 20, 0.5);
    }
    
    .navbar-brand img {
      height: 50px;
      width: auto;
    }
    
    .navbar-menu {
      display: flex;
      align-items: center;
      gap: var(--space-6);
      list-style: none;
    }
    
    .nav-item a {
      display: flex;
      align-items: center;
      gap: var(--space-2);
      color: var(--light-300);
      font-weight: 500;
      padding: var(--space-2) var(--space-3);
      border-radius: var(--radius-md);
      transition: all var(--transition-base);
    }
    
    .nav-item a:hover,
    .nav-item.active a {
      color: var(--primary);
      background: var(--glass-bg);
    }
    
    .nav-item a i {
      font-size: 1.1rem;
    }
    
    .navbar-profile {
      position: relative;
    }
    
    .profile-trigger {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      padding: var(--space-2) var(--space-4);
      background: var(--glass-bg);
      border-radius: var(--radius-full);
      cursor: pointer;
      transition: all var(--transition-base);
      min-width: 0; /* allow child elements to shrink */
    }
    
    .profile-trigger:hover {
      background: var(--glass-bg-hover);
    }
    
    .profile-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 0.9rem;
    }
    
    .profile-dropdown {
      position: absolute;
      top: calc(100% + var(--space-2));
      right: 0;
      min-width: 220px;
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding: var(--space-3);
      box-shadow: var(--shadow-lg);
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all var(--transition-base);
      z-index: var(--z-modal);
      pointer-events: none; /* disabled while hidden to avoid accidental clicks */
    }

    /* Constrain long profile names to avoid pushing the navbar */
    .profile-trigger .hide-mobile {
      display: inline-block;
      max-width: 160px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      vertical-align: middle;
    }
    
    .profile-dropdown.active {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
      pointer-events: auto;
    }
    
    .dropdown-item {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      padding: var(--space-3);
      border-radius: var(--radius-md);
      color: var(--light);
      transition: all var(--transition-fast);
    }
    
    .dropdown-item:hover {
      background: var(--glass-bg);
      color: var(--primary);
    }
    
    .mobile-toggle {
      display: none;
      font-size: 1.5rem;
      color: var(--light);
      background: transparent;
      border: none;
      cursor: pointer;
    }
    
    @media (max-width: 768px) {
      .navbar-menu {
        position: fixed;
        top: 70px;
        left: 0;
        right: 0;
        flex-direction: column;
        background: rgba(10, 10, 10, 0.98);
        padding: var(--space-6);
        gap: var(--space-4);
        transform: translateX(-100%);
        transition: transform var(--transition-base);
      }
      
      .navbar-menu.active {
        transform: translateX(0);
      }
      
      .mobile-toggle {
        display: block;
      }
      
      .nav-item a {
        font-size: 1.1rem;
        justify-content: center;
      }

      /* On small screens hide profile text and keep avatar only to save space */
      .profile-trigger .hide-mobile {
        display: none;
      }
    }
  </style>
  
  <nav class="modern-navbar" id="modernNavbar">
    <div class="navbar-container">
      <a href="<?php echo $basePath; ?>index.php?r=index" class="navbar-brand">
        <img src="<?php echo $basePath; ?>img/logo2.png" alt="MovieBazaar">
        <span>MOVIEBAZAAR</span>
      </a>
      
      <ul class="navbar-menu" id="navbarMenu">
        <?php foreach ($navItems as $key => $item): ?>
          <li class="nav-item <?php echo $activePage === $key ? 'active' : ''; ?>">
            <a href="<?php echo $basePath; ?>index.php?r=<?php echo $item['route']; ?>">
              <i class="fas <?php echo $item['icon']; ?>"></i>
              <span><?php echo $item['label']; ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      
      <div class="navbar-profile">
  <div class="profile-trigger" onclick="toggleProfileDropdown(event)">
          <div class="profile-avatar">
            <?php echo strtoupper(substr($userName, 0, 1)); ?>
          </div>
          <span class="hide-mobile">
            <?php echo htmlspecialchars($userName); ?>
            <?php if ($badgeClass): ?>
              <span class="badge <?php echo $badgeClass; ?> ml-2"><?php echo strtoupper($userMember); ?></span>
            <?php endif; ?>
          </span>
          <i class="fas fa-chevron-down hide-mobile"></i>
        </div>
        
        <div class="profile-dropdown" id="profileDropdown">
          <a href="<?php echo $basePath; ?>index.php?r=profile" class="dropdown-item">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
          </a>
          <a href="<?php echo $basePath; ?>index.php?r=membership" class="dropdown-item">
            <i class="fas fa-crown"></i>
            <span>Membership</span>
          </a>
          <hr style="border-color: rgba(255,255,255,0.1); margin: var(--space-2) 0;">
          <a href="<?php echo $basePath; ?>index.php?r=logout" class="dropdown-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </a>
        </div>
      </div>
      
      <button class="mobile-toggle" onclick="toggleMobileMenu()">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>
  
  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('modernNavbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }, { passive: true });

    // Portal + positioning logic for profile dropdown
    (function() {
      const dropdownId = 'profileDropdown';
      const triggerSelector = '.profile-trigger';
      const dropdown = document.getElementById(dropdownId);
      let portal = null;

      function ensurePortal() {
        if (!portal) {
          portal = document.createElement('div');
          portal.id = 'dropdown-portal';
          portal.style.position = 'absolute';
          portal.style.top = '0';
          portal.style.left = '0';
          portal.style.width = '100%';
          portal.style.height = '0';
          portal.style.pointerEvents = 'none';
          document.body.appendChild(portal);
        }
      }

      function openDropdown(triggerEl) {
        if (!dropdown) return;
        ensurePortal();
        // move dropdown into portal (one-time)
        if (dropdown.parentElement !== portal) portal.appendChild(dropdown);
        // compute position relative to viewport
        const rect = triggerEl.getBoundingClientRect();
        dropdown.style.position = 'fixed';
        // place just below the trigger, aligned to the right edge of trigger
        const top = Math.max(rect.bottom + 8, 8); // 8px gap
        // prefer to align right edge of dropdown with right edge of trigger
        dropdown.style.maxWidth = '320px';
        dropdown.style.minWidth = '160px';
        dropdown.style.left = Math.max(rect.right - dropdown.offsetWidth, rect.left) + 'px';
        // If dropdown offsetWidth is zero (not rendered yet), temporarily show to measure
        if (!dropdown.offsetWidth) {
          dropdown.style.visibility = 'hidden';
          dropdown.classList.add('active');
          const measured = dropdown.offsetWidth;
          dropdown.classList.remove('active');
          dropdown.style.visibility = '';
          dropdown.style.left = Math.max(rect.right - measured, rect.left) + 'px';
        }
        // If placing by left causes overflow, clamp
        const clampedLeft = Math.min(Math.max(parseInt(dropdown.style.left, 10), 8), window.innerWidth - (dropdown.offsetWidth + 8));
        dropdown.style.left = clampedLeft + 'px';
        dropdown.style.top = top + 'px';
        dropdown.classList.add('active');
      }

      function closeDropdown() {
        if (!dropdown) return;
        dropdown.classList.remove('active');
      }

      // Toggle handler wired from HTML
      window.toggleProfileDropdown = function(e) {
        const trigger = e && e.currentTarget ? e.currentTarget : document.querySelector(triggerSelector);
        if (!trigger) return;
        // stop bubbling
        if (e) e.stopPropagation();
        if (dropdown.classList.contains('active')) {
          closeDropdown();
        } else {
          // close any other open dropdowns first
          document.querySelectorAll('.profile-dropdown.active').forEach(d => d.classList.remove('active'));
          openDropdown(trigger);
        }
      };

      // Close when clicking outside
      document.addEventListener('click', (ev) => {
        const profile = document.querySelector('.navbar-profile');
        if (!profile) return;
        if (!profile.contains(ev.target) && !dropdown.contains(ev.target)) closeDropdown();
      });

      // Close on resize or scroll (to avoid floating mismatched position)
      window.addEventListener('resize', () => closeDropdown(), { passive: true });
      window.addEventListener('scroll', () => closeDropdown(), { passive: true });
    })();

    // Mobile menu toggle
    function toggleMobileMenu() {
      const menu = document.getElementById('navbarMenu');
      menu.classList.toggle('active');
    }
  </script>
  <?php
}
?>
