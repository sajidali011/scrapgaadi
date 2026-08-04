<?php
/**
 * footer.php
 * Closes the page and loads shared JS.
 * Usage: <?php include 'footer.php'; ?>
 */
?>


<!-- =========================================================
   SCRAPGAADI FOOTER SECTION (Mobile Responsive)
   Map embed added instead of "Enter your email" box.
   Apne index.php mein </body> se pehle copy-paste kar dena.
   Address/coordinates change karne ke liye niche "MAP EMBED"
   comment dekh lena.
   ========================================================= -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">

<footer class="sg-footer">
  <div class="sg-footer-glow"></div>

  <div class="sg-footer-container">

    <!-- ABOUT -->
    <div class="sg-col">
      <h3 class="sg-heading">About Company</h3>
      <span class="sg-underline"></span>

      <div class="sg-logo-box">
        <span class="sg-logo-text">Scrap<span class="sg-logo-accent">Gaadi</span></span>
      </div>

      <p class="sg-about-text">
        At <strong>ScrapGaadi</strong>, we make selling your old or scrap car simple, transparent,
        and completely hassle-free. From instant valuation to doorstep pickup and RC transfer,
        we handle the entire process so you don't have to worry about a thing.
      </p>

      <div class="sg-social">
        <a href="#" class="sg-social-icon" aria-label="Facebook"><i class="ti ti-brand-facebook"></i></a>
        <a href="#" class="sg-social-icon" aria-label="Instagram"><i class="ti ti-brand-instagram"></i></a>
        <a href="#" class="sg-social-icon" aria-label="Twitter"><i class="ti ti-brand-twitter"></i></a>
        <a href="#" class="sg-social-icon" aria-label="LinkedIn"><i class="ti ti-brand-linkedin"></i></a>
        <a href="#" class="sg-social-icon" aria-label="YouTube"><i class="ti ti-brand-youtube"></i></a>
      </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="sg-col">
      <h3 class="sg-heading">Quick Links</h3>
      <span class="sg-underline"></span>
      <ul class="sg-links">
        <li><a href="index.php"><i class="ti ti-chevron-right"></i> Home</a></li>
        <li><a href="about.php"><i class="ti ti-chevron-right"></i> About Us</a></li>
        <li><a href="how-it-works.php"><i class="ti ti-chevron-right"></i> How It Works</a></li>
        <li><a href="privacy-policy.php"><i class="ti ti-chevron-right"></i> Privacy Policy</a></li>
        <li><a href="faqs.php"><i class="ti ti-chevron-right"></i> FAQs</a></li>
        <li><a href="contact.php"><i class="ti ti-chevron-right"></i> Contact Us</a></li>
      </ul>
    </div>

    <!-- CONTACT INFO -->
    <div class="sg-col">
      <h3 class="sg-heading">Contact Info</h3>
      <span class="sg-underline"></span>

      <div class="sg-contact-item">
        <i class="ti ti-map-pin"></i>
        <p>Gurugram, Haryana, India</p>
      </div>
      <div class="sg-contact-item">
        <i class="ti ti-phone"></i>
        <p><a href="tel:+911234567890">+91-XXXXXXXXXX</a></p>
      </div>
      <div class="sg-contact-item">
        <i class="ti ti-mail"></i>
        <p><a href="mailto:support@scrapgaadi.com">support@scrapgaadi.com</a></p>
      </div>
      <div class="sg-contact-item">
        <i class="ti ti-clock"></i>
        <p>Mon - Sun: 9:00 AM - 8:00 PM</p>
      </div>
    </div>

    <!-- MAP -->
    <div class="sg-col">
      <h3 class="sg-heading">Find Us</h3>
      <span class="sg-underline"></span>

      <!-- ================= MAP EMBED =================
           Apna exact address/location google maps par search
           karke "Share" -> "Embed a map" se iframe src copy
           karke yahan neeche wale src me paste kar dena.
           ================================================ -->
      <div class="sg-map-wrapper">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.origin!2d77.0266!3d28.4595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sGurugram%2C%20Haryana!5e0!3m2!1sen!2sin!4v1690000000000"
          width="100%"
          height="220"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

      <a href="https://www.google.com/maps" target="_blank" class="sg-map-btn">
        <i class="ti ti-map-2"></i> Get Directions
      </a>
    </div>

  </div>

  <!-- BOTTOM BAR -->
  <div class="sg-bottom-bar">
    <p>&copy; <span id="sg-year"></span> ScrapGaadi. All Rights Reserved.</p>
    <p class="sg-credit">Designed &amp; Developed by <strong>ScrapGaadi Team</strong></p>
  </div>

  <!-- FLOATING BUTTONS -->
  <a href="https://wa.me/91XXXXXXXXXX" target="_blank" class="sg-float sg-whatsapp" aria-label="WhatsApp">
    <i class="ti ti-brand-whatsapp"></i>
  </a>
  <a href="tel:+91XXXXXXXXXX" class="sg-float sg-call" aria-label="Call">
    <i class="ti ti-phone"></i>
  </a>
</footer>

<style>
  .sg-footer, .sg-footer *{
    box-sizing:border-box;
  }
  .sg-footer{
    position:relative;
    width:100%;
    background:#0d1b2a; /* Deep Navy */
    color:#cbd5e1;
    padding:60px 20px 0;
    overflow-x:hidden; /* safety net: never allow horizontal scroll */
    font-family: inherit;
  }
  .sg-footer-glow{
    position:absolute;
    top:-100px; right:-100px;
    width:300px; height:300px;
    background:radial-gradient(circle, rgba(212,175,55,0.15) 0%, transparent 70%);
    pointer-events:none;
  }
  .sg-footer-container{
    max-width:1300px;
    width:100%;
    margin:0 auto;
    display:grid;
    grid-template-columns:1.3fr 1fr 1fr 1.1fr;
    gap:40px;
    position:relative;
    z-index:2;
  }
  /* Classic CSS Grid overflow bug fix: grid items default to min-width:auto
     which forces them wider than their column, breaking wrap on mobile. */
  .sg-col{
    min-width:0;
    width:100%;
  }
  .sg-heading{
    color:#fff;
    font-size:1.25rem;
    font-weight:700;
    margin:0 0 10px;
  }
  .sg-underline{
    display:block;
    width:40px;
    height:3px;
    background:#d4af37; /* Gold */
    border-radius:3px;
    margin-bottom:20px;
  }
  .sg-logo-box{
    margin-bottom:16px;
  }
  .sg-logo-text{
    font-size:1.6rem;
    font-weight:800;
    color:#fff;
    letter-spacing:0.5px;
  }
  .sg-logo-accent{ color:#2dd4bf; } /* Teal */

  .sg-about-text{
    font-size:0.92rem;
    line-height:1.7;
    color:#94a3b8;
    margin-bottom:20px;
  }
  .sg-about-text strong{ color:#d4af37; }

  .sg-social{
    display:flex;
    gap:12px;
  }
  .sg-social-icon{
    width:38px; height:38px;
    border-radius:50%;
    background:rgba(255,255,255,0.08);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:1rem;
    text-decoration:none;
    transition:all .25s ease;
  }
  .sg-social-icon:hover{
    background:#2dd4bf;
    color:#0d1b2a;
    transform:translateY(-4px);
  }

  .sg-links{
    list-style:none;
    margin:0; padding:0;
  }
  .sg-links li{ margin-bottom:12px; }
  .sg-links a{
    color:#cbd5e1;
    text-decoration:none;
    font-size:0.95rem;
    display:flex;
    align-items:center;
    gap:6px;
    transition:color .2s ease, padding-left .2s ease;
  }
  .sg-links a i{ color:#d4af37; font-size:0.85rem; }
  .sg-links a:hover{
    color:#2dd4bf;
    padding-left:5px;
  }

  .sg-contact-item{
    display:flex;
    align-items:flex-start;
    gap:12px;
    margin-bottom:18px;
  }
  .sg-contact-item i{
    color:#d4af37;
    font-size:1.15rem;
    margin-top:3px;
    flex-shrink:0;
  }
  .sg-contact-item p{
    margin:0;
    font-size:0.92rem;
    line-height:1.6;
    color:#cbd5e1;
  }
  .sg-contact-item a{
    color:#cbd5e1;
    text-decoration:none;
  }
  .sg-contact-item a:hover{ color:#2dd4bf; }

  .sg-map-wrapper{
    border-radius:12px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.1);
    filter:grayscale(30%) contrast(1.1);
    margin-bottom:16px;
  }
  .sg-map-wrapper iframe{ display:block; }

  .sg-map-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#2dd4bf;
    color:#0d1b2a;
    font-weight:700;
    font-size:0.9rem;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    transition:background .2s ease;
  }
  .sg-map-btn:hover{ background:#d4af37; }

  .sg-bottom-bar{
    margin-top:50px;
    padding:20px;
    border-top:1px solid rgba(255,255,255,0.1);
    max-width:1300px;
    margin-left:auto;
    margin-right:auto;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:8px;
    font-size:0.85rem;
    color:#94a3b8;
    position:relative;
    z-index:2;
  }
  .sg-credit strong{ color:#d4af37; }

  .sg-float{
    position:fixed;
    right:20px;
    width:52px; height:52px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:1.4rem;
    text-decoration:none;
    box-shadow:0 4px 15px rgba(0,0,0,0.3);
    z-index:999;
    animation:sgPulse 2s infinite;
  }
  .sg-whatsapp{ background:#25D366; bottom:90px; }
  .sg-call{ background:#0d1b2a; bottom:20px; }
  @keyframes sgPulse{
    0%{ box-shadow:0 0 0 0 rgba(37,211,102,0.5); }
    70%{ box-shadow:0 0 0 12px rgba(37,211,102,0); }
    100%{ box-shadow:0 0 0 0 rgba(37,211,102,0); }
  }

  /* ============ RESPONSIVE ============ */
  @media(max-width:1024px){
    .sg-footer-container{
      grid-template-columns:1fr 1fr !important;
      gap:35px;
    }
  }

  @media(max-width:640px){
    .sg-footer{ padding:40px 16px 0; }
    .sg-footer-container{
      grid-template-columns:100% !important;
      width:100%;
      gap:32px;
      text-align:left;
    }
    .sg-col{
      width:100% !important;
      max-width:100%;
    }
    .sg-heading{ font-size:1.1rem; }
    .sg-about-text{ font-size:0.88rem; }
    .sg-bottom-bar{
      flex-direction:column;
      text-align:center;
      gap:6px;
    }
    .sg-float{
      width:46px; height:46px;
      font-size:1.2rem;
      right:14px;
    }
    .sg-whatsapp{ bottom:78px; }
    .sg-call{ bottom:16px; }
    .sg-map-wrapper iframe{ height:180px; }
  }
</style>

<script>
  document.getElementById('sg-year').textContent = new Date().getFullYear();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="main.js"></script>
</body>
</html>