<?php
/**
 * Modern Footer Component
 * A responsive footer with company info, quick links, and social media
 * 
 * Usage:
 * include __DIR__ . '/includes/components/footer.php';
 * renderFooter();
 */

function renderFooter() {
  $currentYear = date('Y');
  ?>
  <style>
    .modern-footer {
      background: linear-gradient(180deg, rgba(15, 15, 15, 0.95) 0%, rgba(5, 5, 5, 1) 100%);
      color: var(--light-300);
      padding: var(--space-12) 0 var(--space-6);
      margin-top: var(--space-12);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .footer-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 var(--space-4);
    }
    
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1.5fr;
      gap: var(--space-8);
      margin-bottom: var(--space-8);
    }
    
    .footer-section h3 {
      color: var(--light);
      font-family: var(--font-heading);
      font-size: 1.25rem;
      margin-bottom: var(--space-4);
      position: relative;
      padding-bottom: var(--space-2);
    }
    
    .footer-section h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 3px;
      background: var(--primary);
      border-radius: 2px;
    }
    
    .footer-brand {
      display: flex;
      align-items: center;
      gap: var(--space-3);
      margin-bottom: var(--space-4);
    }
    
    .footer-brand img {
      height: 50px;
      width: auto;
    }
    
    .footer-brand-text {
      font-family: var(--font-heading);
      font-size: 1.8rem;
      color: var(--primary);
      letter-spacing: 1px;
    }
    
    .footer-description {
      line-height: 1.8;
      margin-bottom: var(--space-4);
      color: var(--light-400);
    }
    
    .footer-social {
      display: flex;
      gap: var(--space-3);
      margin-top: var(--space-4);
    }
    
    .social-link {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--glass-bg);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--light);
      font-size: 1.1rem;
      transition: all var(--transition-base);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .social-link:hover {
      background: var(--primary);
      color: white;
      transform: translateY(-4px);
      box-shadow: 0 6px 20px rgba(229, 9, 20, 0.4);
      border-color: var(--primary);
    }
    
    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .footer-links li {
      margin-bottom: var(--space-3);
    }
    
    .footer-links a {
      color: var(--light-300);
      display: flex;
      align-items: center;
      gap: var(--space-2);
      transition: all var(--transition-fast);
    }
    
    .footer-links a:hover {
      color: var(--primary);
      transform: translateX(5px);
    }
    
    .footer-links a i {
      font-size: 0.85rem;
      opacity: 0.6;
    }
    
    .footer-newsletter {
      background: var(--glass-bg);
      padding: var(--space-4);
      border-radius: var(--radius-lg);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .newsletter-text {
      margin-bottom: var(--space-3);
      color: var(--light-400);
      font-size: 0.9rem;
    }
    
    .newsletter-form {
      display: flex;
      gap: var(--space-2);
    }
    
    .newsletter-input {
      flex: 1;
      padding: var(--space-3);
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: var(--radius-md);
      color: var(--light);
      font-size: 0.9rem;
      transition: all var(--transition-fast);
    }
    
    .newsletter-input:focus {
      outline: none;
      border-color: var(--primary);
      background: rgba(255, 255, 255, 0.08);
    }
    
    .newsletter-input::placeholder {
      color: var(--light-500);
    }
    
    .newsletter-btn {
      padding: var(--space-3) var(--space-4);
      background: var(--primary);
      color: white;
      border: none;
      border-radius: var(--radius-md);
      font-weight: 600;
      cursor: pointer;
      transition: all var(--transition-fast);
      white-space: nowrap;
    }
    
    .newsletter-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(229, 9, 20, 0.4);
    }
    
    .footer-contact {
      display: flex;
      flex-direction: column;
      gap: var(--space-3);
      margin-top: var(--space-4);
    }
    
    .contact-item {
      display: flex;
      align-items: start;
      gap: var(--space-3);
      color: var(--light-400);
    }
    
    .contact-item i {
      color: var(--primary);
      margin-top: 4px;
      font-size: 1.1rem;
    }
    
    .footer-bottom {
      padding-top: var(--space-6);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: var(--space-4);
    }
    
    .footer-copyright {
      color: var(--light-500);
      font-size: 0.9rem;
    }
    
    .footer-copyright a {
      color: var(--primary);
      font-weight: 600;
    }
    
    .footer-payment {
      display: flex;
      align-items: center;
      gap: var(--space-3);
    }
    
    .payment-icon {
      height: 30px;
      padding: var(--space-2);
      background: white;
      border-radius: var(--radius-sm);
      opacity: 0.8;
      transition: opacity var(--transition-fast);
    }
    
    .payment-icon:hover {
      opacity: 1;
    }
    
    @media (max-width: 1024px) {
      .footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: var(--space-6);
      }
    }
    
    @media (max-width: 640px) {
      .footer-grid {
        grid-template-columns: 1fr;
        gap: var(--space-6);
      }
      
      .footer-bottom {
        flex-direction: column;
        text-align: center;
      }
      
      .footer-payment {
        justify-content: center;
        flex-wrap: wrap;
      }
    }
  </style>
  
  <footer class="modern-footer">
    <div class="footer-container">
      <div class="footer-grid">
        <!-- Brand Section -->
        <div class="footer-section">
          <div class="footer-brand">
            <img src="../img/logo2.png" alt="MovieBazaar">
            <span class="footer-brand-text">MOVIEBAZAAR</span>
          </div>
          <p class="footer-description">
            Your ultimate destination for movie bookings, dining experiences, and premium memberships. 
            Experience cinema like never before with our state-of-the-art facilities and exclusive benefits.
          </p>
          <div class="footer-social">
            <a href="#" class="social-link" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-link" aria-label="Twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="social-link" aria-label="YouTube">
              <i class="fab fa-youtube"></i>
            </a>
            <a href="#" class="social-link" aria-label="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
          </div>
        </div>
        
        <!-- Quick Links -->
        <div class="footer-section">
          <h3>Quick Links</h3>
          <ul class="footer-links">
            <li>
              <a href="../index.php?r=index">
                <i class="fas fa-chevron-right"></i>
                <span>Home</span>
              </a>
            </li>
            <li>
              <a href="../index.php?r=dining">
                <i class="fas fa-chevron-right"></i>
                <span>Dining</span>
              </a>
            </li>
            <li>
              <a href="../index.php?r=membership">
                <i class="fas fa-chevron-right"></i>
                <span>Membership</span>
              </a>
            </li>
            <li>
              <a href="../index.php?r=aboutus">
                <i class="fas fa-chevron-right"></i>
                <span>About Us</span>
              </a>
            </li>
            <li>
              <a href="../index.php?r=profile">
                <i class="fas fa-chevron-right"></i>
                <span>My Profile</span>
              </a>
            </li>
          </ul>
        </div>
        
        <!-- Policies -->
        <div class="footer-section">
          <h3>Policies</h3>
          <ul class="footer-links">
            <li>
              <a href="#">
                <i class="fas fa-chevron-right"></i>
                <span>Privacy Policy</span>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fas fa-chevron-right"></i>
                <span>Terms & Conditions</span>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fas fa-chevron-right"></i>
                <span>Refund Policy</span>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fas fa-chevron-right"></i>
                <span>Cookie Policy</span>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fas fa-chevron-right"></i>
                <span>FAQs</span>
              </a>
            </li>
          </ul>
        </div>
        
        <!-- Newsletter & Contact -->
        <div class="footer-section">
          <h3>Stay Updated</h3>
          <div class="footer-newsletter">
            <p class="newsletter-text">Subscribe to get latest movie updates and exclusive offers!</p>
            <form class="newsletter-form" onsubmit="return false;">
              <input type="email" class="newsletter-input" placeholder="Your email" required>
              <button type="submit" class="newsletter-btn">
                <i class="fas fa-paper-plane"></i>
              </button>
            </form>
          </div>
          
          <div class="footer-contact">
            <div class="contact-item">
              <i class="fas fa-map-marker-alt"></i>
              <span>123 Cinema Street, Bhayendar West MH</span>
            </div>
            <div class="contact-item">
              <i class="fas fa-phone"></i>
              <span>+91 8591277068</span>
            </div>
            <div class="contact-item">
              <i class="fas fa-envelope"></i>
              <span>gaurav@moviebazaar.in</span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <p class="footer-copyright">
          © <?php echo $currentYear; ?> <a href="../index.php?r=index">MovieBazaar</a>. All rights reserved. 
          Made with <i class="fas fa-heart" style="color: var(--primary);"></i> in India.
        </p>
        
        <div class="footer-payment">
          <span style="color: var(--light-500); font-size: 0.9rem; margin-right: var(--space-2);">We Accept:</span>
          <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="payment-icon">
          <img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard" class="payment-icon">
          <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" class="payment-icon">
          <img src="https://img.icons8.com/color/48/paytm.png" alt="Paytm" class="payment-icon">
          <img src="https://img.icons8.com/color/48/google-pay-india.png" alt="GPay" class="payment-icon">
        </div>
      </div>
    </div>
  </footer>
  <?php
}
?>
