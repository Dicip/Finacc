// FinAcc Consulting - Main Interactive Features (WordPress Version)
// No Vite imports - styles are loaded via wp_enqueue_style in functions.php

document.addEventListener('DOMContentLoaded', () => {
  // Setup Reading Progress Bar
  const progressBar = document.getElementById('progress-bar');
  window.addEventListener('scroll', () => {
    const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
    progressBar.style.width = scrolled + '%';
  });

  // Setup Header styling change on Scroll
  const header = document.getElementById('header');
  const logoImg = document.getElementById('logo-img');
  const scrollThreshold = 50;

  const checkHeaderScroll = () => {
    if (window.scrollY > scrollThreshold) {
      header.classList.add('scrolled');
      if (logoImg) {
        logoImg.src = logoImg.getAttribute('data-logo-color');
      }
    } else {
      header.classList.remove('scrolled');
      if (logoImg) {
        logoImg.src = logoImg.getAttribute('data-logo-white');
      }
    }
  };
  
  window.addEventListener('scroll', checkHeaderScroll);
  checkHeaderScroll();

  // Mobile Menu Logic
  const menuToggle = document.getElementById('menu-toggle');
  const navMenu = document.getElementById('nav-menu');
  
  if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', () => {
      const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', !isExpanded);
      navMenu.classList.toggle('active');
      
      // Transform hamburger menu to "X"
      const bars = menuToggle.querySelectorAll('.bar');
      if (bars.length === 3) {
        if (!isExpanded) {
          bars[0].style.transform = 'translateY(8px) rotate(45deg)';
          bars[1].style.opacity = '0';
          bars[2].style.transform = 'translateY(-8px) rotate(-45deg)';
        } else {
          bars[0].style.transform = 'none';
          bars[1].style.opacity = '1';
          bars[2].style.transform = 'none';
        }
      }
    });

    // Close menu when a link is clicked
    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        menuToggle.setAttribute('aria-expanded', 'false');
        navMenu.classList.remove('active');
        const bars = menuToggle.querySelectorAll('.bar');
        if (bars.length === 3) {
          bars[0].style.transform = 'none';
          bars[1].style.opacity = '1';
          bars[2].style.transform = 'none';
        }
      });
    });
  }

  // Scroll Spy for Navigation Active Class
  const sections = document.querySelectorAll('section, footer');
  const spyLinks = document.querySelectorAll('.nav-link');

  const getAbsoluteTop = (element) => {
    let top = 0;
    while (element) {
      top += element.offsetTop;
      element = element.offsetParent;
    }
    return top;
  };

  const scrollSpy = () => {
    let current = '';
    const scrollPos = window.scrollY + 150; // Offset for header height

    sections.forEach(section => {
      const sectionTop = getAbsoluteTop(section);
      const sectionHeight = section.clientHeight;
      if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
        current = section.getAttribute('id');
      }
    });

    spyLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${current}`) {
        link.classList.add('active');
      }
    });
  };

  window.addEventListener('scroll', scrollSpy);
  scrollSpy();

  // Scroll-Reveal Logic (Intersection Observer)
  const revealElements = document.querySelectorAll('.reveal-on-scroll');
  
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('reveal-visible');
        // Once revealed, no need to track it anymore
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1, // Element is 10% visible
    rootMargin: '0px 0px -50px 0px' // Trigger slightly before element enters viewport
  });

  revealElements.forEach(el => {
    revealObserver.observe(el);
  });

  // Ensure background videos play automatically
  const bgVideos = document.querySelectorAll('.hero-video-bg, .footer-video-bg');
  const hero = document.getElementById('hero');
  const heroVideo = document.querySelector('.hero-video-bg');

  bgVideos.forEach(v => {
    v.muted = true;
    v.playsInline = true;
    v.play().catch(err => console.log("Autoplay prevented:", err));
  });

  // Parallax Effect on video and other elements
  const parallaxImages = document.querySelectorAll('.img-parallax');

  window.addEventListener('scroll', () => {
    const scrollPos = window.scrollY;

    // Smooth translate3d parallax on hero video
    if (heroVideo && scrollPos < (hero.clientHeight || window.innerHeight)) {
      heroVideo.style.transform = `translate3d(0, ${scrollPos * 0.15}px, 0) scale(1.3)`;
    }

    // Parallax on images
    parallaxImages.forEach(img => {
      const speed = 0.15;
      const parentRect = img.parentElement.getBoundingClientRect();
      const elementInView = parentRect.top < window.innerHeight && parentRect.bottom > 0;
      
      if (elementInView) {
        const offset = parentRect.top * speed;
        img.style.transform = `translateY(${offset}px) scale(1.15)`;
      }
    });
  });

  // Mouse move parallax on cards (3D Tilt effect)
  const cards = document.querySelectorAll('.visual-service-card, .minimal-card');
  cards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      const xc = rect.width / 2;
      const yc = rect.height / 2;
      
      const tiltX = (yc - y) / 15;
      const tiltY = (x - xc) / 15;
      
      card.style.transform = `translateY(-8px) rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = 'translateY(0) rotateX(0) rotateY(0)';
    });
  });

  // Floating Scroll to Top button click & scroll handling
  const scrollTopBtn = document.getElementById('scroll-to-top');
  
  if (scrollTopBtn) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 500) {
        scrollTopBtn.classList.add('visible');
      } else {
        scrollTopBtn.classList.remove('visible');
      }
    });

    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }
});
