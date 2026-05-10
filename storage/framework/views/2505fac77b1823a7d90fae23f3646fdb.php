<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e(config('app.name', 'Laravel')); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/all.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
</head>

<body>

  <!-- ========== NAVBAR ========== -->
  <nav class="site-navbar" id="siteNavbar">
    <div class="nav-inner">
      <a class="nav-brand" href="#">
        <span class="brand-icon">◈</span>
        Clickmartx
      </a>
      <button class="nav-hamburger" id="navToggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#" class="nav-link-item active">Home</a></li>
        <li><a href="#courses" class="nav-link-item">Courses</a></li>
        <li><a href="#about" class="nav-link-item">About</a></li>
        <li><a href="#contact" class="nav-link-item">Contact</a></li>
        <li><a href="#" class="nav-link-item">Learn</a></li>
        <li class="nav-divider"></li>
        <li><a href="<?php echo e(route('login')); ?>" class="nav-btn-ghost">Login</a></li>
        <li><a href="<?php echo e(route('register')); ?>" class="nav-btn-filled">Sign Up</a></li>
      </ul>
    </div>
  </nav>

  <!-- ========== HERO ========== -->
  <section class="hero-section">
    <div class="hero-bg-shapes">
      <div class="shape shape-1"></div>
      <div class="shape shape-2"></div>
      <div class="shape shape-3"></div>
    </div>
    <div class="hero-video-wrap">
      <video playsinline autoplay muted loop class="hero-video">
        <source src="<?php echo e(asset('img/onlinecourse.mp4')); ?>">
      </video>
      <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
      <div class="hero-badge">🎓 #1 Learning Platform</div>
      <h1 class="hero-title">
        Learn. Lead.
        <br>
        <em>Transform</em>
      </h1>
      <p class="hero-sub">World-class courses taught by industry experts.<br>Learn at your pace, grow without limits.</p>
      <div class="hero-actions">
        <a href="#courses" class="btn-primary-hero">Explore Courses</a>
        <a href="#" class="btn-ghost-hero">
          <span class="play-icon">▶</span> Watch Demo
        </a>
      </div>

    </div>
    <div class="hero-scroll-hint">
      <span>Scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- ========== BANNER STRIP ========== -->
  <div class="banner-strip">
    <div class="strip-inner">
      <div class="strip-item">
        <i class="fas fa-book-open"></i>
        <span><strong>100+</strong> Courses Available</span>
      </div>
      <div class="strip-dot"></div>
      <div class="strip-item">
        <i class="fas fa-shield-alt"></i>
        <span><strong>30-Day</strong> Money Back Guarantee</span>
      </div>
      <div class="strip-dot"></div>
      <div class="strip-item">
        <i class="fas fa-chalkboard-teacher"></i>
        <span><strong>Expert</strong> Instructors</span>
      </div>
      <div class="strip-dot"></div>
      <div class="strip-item">
        <i class="fas fa-certificate"></i>
        <span><strong>Certified</strong> Programs</span>
      </div>
    </div>
  </div>

  <!-- ========== COURSES SECTION ========== -->
  <section class="courses-section" id="courses">
    <div class="section-header">
      <span class="section-tag">What We Offer</span>
      <h2 class="section-title">Popular Courses</h2>
      <p class="section-sub">Carefully curated programs to accelerate your career and skills.</p>
    </div>

    <div class="courses-grid">

      <div class="course-card">
        <div class="course-img-wrap">
          <img src="<?php echo e(asset('img/flutter.png')); ?>" alt="Flutter Course" />
          <div class="course-badge">Bestseller</div>
          <div class="course-overlay">
            <a href="<?php echo e(route('coursedetails')); ?>" class="course-enroll-btn">Enroll Now</a>
          </div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <span class="course-cat">Mobile Dev</span>
            <span class="course-rating">⭐ 4.9</span>
          </div>
          <h3 class="course-title">Flutter & Dart Masterclass</h3>
          <p class="course-desc">Build stunning cross-platform mobile apps from scratch with Flutter and Dart.</p>
          <div class="course-footer">
            <div class="course-price">
              <del>$2,000</del>
              <strong>$200</strong>
            </div>
            <div class="course-students">
              <i class="fas fa-user-graduate"></i> 3.2k students
            </div>
          </div>
        </div>
      </div>

      <div class="course-card featured">
        <div class="course-img-wrap">
          <img src="<?php echo e(asset('img/laravel.png')); ?>" alt="Laravel Course" />
          <div class="course-badge new">New</div>
          <div class="course-overlay">
            <a href="<?php echo e(route('coursedetails')); ?>" class="course-enroll-btn">Enroll Now</a>
          </div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <span class="course-cat">Backend</span>
            <span class="course-rating">⭐ 4.8</span>
          </div>
          <h3 class="course-title">Laravel Full Stack Development</h3>
          <p class="course-desc">Master Laravel — the most elegant PHP framework for modern web apps.</p>
          <div class="course-footer">
            <div class="course-price">
              <del>$2,000</del>
              <strong>$200</strong>
            </div>
            <div class="course-students">
              <i class="fas fa-user-graduate"></i> 5.1k students
            </div>
          </div>
        </div>
      </div>

      <div class="course-card">
        <div class="course-img-wrap">
          <img src="<?php echo e(asset('img/python.jpg')); ?>" alt="Python Course" />
          <div class="course-badge hot">🔥 Hot</div>
          <div class="course-overlay">
            <a href="<?php echo e(route('coursedetails')); ?>" class="course-enroll-btn">Enroll Now</a>
          </div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <span class="course-cat">Data Science</span>
            <span class="course-rating">⭐ 4.7</span>
          </div>
          <h3 class="course-title">Python for Data Science & AI</h3>
          <p class="course-desc">From basics to machine learning — a complete Python roadmap for data professionals.</p>
          <div class="course-footer">
            <div class="course-price">
              <del>$2,000</del>
              <strong>$200</strong>
            </div>
            <div class="course-students">
              <i class="fas fa-user-graduate"></i> 7.8k students
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="courses-cta">
      <a href="#" class="btn-view-all">View All Courses <i class="fas fa-arrow-right"></i></a>
    </div>
  </section>

  <!-- ========== ABOUT SECTION ========== -->
  <section class="about-section" id="about">
    <div class="about-inner">
      <div class="about-visual">
        <div class="about-card-stack">
          <div class="about-float-card card-a">
            <i class="fas fa-trophy"></i>
            <span>Award Winning</span>
          </div>
          <div class="about-float-card card-b">
            <i class="fas fa-globe"></i>
            <span>Global Reach</span>
          </div>
          <div class="about-blob"></div>
          <div class="about-img-box">
            <div class="about-img-placeholder">
              <i class="fas fa-graduation-cap"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="about-content">
        <span class="section-tag">Who We Are</span>
        <h2 class="section-title left">Empowering Learners<br>Since <em>2018</em></h2>
        <p class="about-text">Clickmartx was founded with a single belief: quality education should be accessible to everyone, everywhere. We partner with top industry professionals to deliver courses that are practical, current, and career-focused.</p>
        <p class="about-text">From coding to creative arts, business strategy to data science — our platform covers it all. Join thousands of learners who have transformed their lives through our programs.</p>
        <div class="about-pillars">
          <div class="pillar">
            <div class="pillar-icon"><i class="fas fa-bullseye"></i></div>
            <div>
              <strong>Our Mission</strong>
              <p>Make world-class learning accessible to every ambitious person on the planet.</p>
            </div>
          </div>
          <div class="pillar">
            <div class="pillar-icon"><i class="fas fa-eye"></i></div>
            <div>
              <strong>Our Vision</strong>
              <p>A world where skills — not background — determine opportunity.</p>
            </div>
          </div>
        </div>
        <a href="#" class="btn-about-cta">Learn More About Us</a>
      </div>
    </div>
  </section>

  <!-- ========== CONTACT SECTION ========== -->
  <section class="contact-section" id="contact">
    <div class="section-header light">
      <span class="section-tag light-tag">Get In Touch</span>
      <h2 class="section-title light-title">Contact Us</h2>
      <p class="section-sub light-sub">Have questions? We'd love to hear from you. Send us a message and we'll respond within 24 hours.</p>
    </div>
    <div class="contact-inner">
      <div class="contact-info">
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div>
            <strong>Address</strong>
            <p>Qatar, Doha — Al Sadd District</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
          <div>
            <strong>Phone</strong>
            <p>+974 093 356 985</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-envelope"></i></div>
          <div>
            <strong>Email</strong>
            <p>hello@Clickmartx .com</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-clock"></i></div>
          <div>
            <strong>Hours</strong>
            <p>Sun – Thu, 9:00 AM – 6:00 PM</p>
          </div>
        </div>
        <div class="contact-socials">
          <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <form class="contact-form" action="" method="post">
        <div class="form-row-group">
          <div class="form-field">
            <label>Your Name</label>
            <input type="text" name="name" placeholder="e.g. Ahmed Al-Rashid" required />
          </div>
          <div class="form-field">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="you@example.com" required />
          </div>
        </div>
        <div class="form-field">
          <label>Subject</label>
          <input type="text" name="subject" placeholder="How can we help you?" />
        </div>
        <div class="form-field">
          <label>Message</label>
          <textarea name="message" rows="5" placeholder="Tell us more about your inquiry..."></textarea>
        </div>
        <button type="submit" class="btn-send">
          Send Message <i class="fas fa-paper-plane"></i>
        </button>
      </form>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="site-footer">
    <div class="footer-top">
      <div class="footer-brand-col">
        <a class="footer-brand" href="#">
          <span class="brand-icon">◈</span> Clickmartx
        </a>
        <p class="footer-tagline">Transforming ambition into achievement through world-class online education.</p>
        <div class="footer-socials">
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
          <a href="#"><i class="fab fa-facebook-f"></i></a>
        </div>
      </div>

      <div class="footer-links-col">
        <h4>About Us</h4>
        <ul>
          <li><a href="#about">Our Story</a></li>
          <li><a href="#">Our Team</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press & Media</a></li>
          <li><a href="#">Partnerships</a></li>
        </ul>
      </div>

      <div class="footer-links-col">
        <h4>Courses</h4>
        <ul>
          <li><a href="#">Web Development</a></li>
          <li><a href="#">Mobile Apps</a></li>
          <li><a href="#">Data Science</a></li>
          <li><a href="#">UI/UX Design</a></li>
          <li><a href="#">Business & Finance</a></li>
        </ul>
      </div>

      <div class="footer-links-col">
        <h4>Support</h4>
        <ul>
          <li><a href="#contact">Contact Us</a></li>
          <li><a href="#">Help Center</a></li>
          <li><a href="<?php echo e(route('terms')); ?>">Privacy Policy</a></li>
          <li><a href="<?php echo e(route('terms')); ?>">Terms of Service</a></li>
          <li><a href="<?php echo e(route('terms')); ?>">Refund Policy</a></li>
        </ul>
      </div>

      <div class="footer-newsletter-col">
        <h4>Stay Updated</h4>
        <p>Get the latest courses and learning tips in your inbox.</p>
        <form class="footer-newsletter">
          <input type="email" placeholder="Your email address" />
          <button type="submit"><i class="fas fa-arrow-right"></i></button>
        </form>
        <div class="footer-badges">
          <div class="footer-badge"><i class="fab fa-apple"></i> App Store</div>
          <div class="footer-badge"><i class="fab fa-google-play"></i> Google Play</div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© 2024 Clickmartx . All rights reserved. Made with <span style="color:#e74c3c">♥</span> in Qatar.</p>
      <div class="footer-bottom-links">
        <a href="<?php echo e(route('terms')); ?>">Privacy</a>
        <a href="<?php echo e(route('terms')); ?>">Terms</a>
        <a href="<?php echo e(route('terms')); ?>">Cookies</a>
       
      </div>
    </div>
  </footer>

  <script src="<?php echo e(asset('js/jquery.min.js')); ?>"></script>
  <script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
  <script src="<?php echo e(asset('js/all.min.js')); ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    <?php if(session('success')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Welcome Back! 🎓',
      text: "<?php echo e(session('success')); ?>",
      confirmButtonColor: '#0e7c86',
      timer: 3000,
      timerProgressBar: true,
      showConfirmButton: false,
    });
    <?php endif; ?>
  </script>
  <script>
    // Navbar scroll effect
    const navbar = document.getElementById('siteNavbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    });

    // Mobile nav toggle
    document.getElementById('navToggle').addEventListener('click', function() {
      document.getElementById('navLinks').classList.toggle('open');
      this.classList.toggle('active');
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
          document.getElementById('navLinks').classList.remove('open');
        }
      });
    });

    // Scroll-reveal animation
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('revealed');
      });
    }, {
      threshold: 0.12
    });

    document.querySelectorAll('.course-card, .about-inner, .contact-inner, .pillar').forEach(el => {
      el.classList.add('reveal');
      observer.observe(el);
    });
  </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\itschool\resources\views/welcome.blade.php ENDPATH**/ ?>