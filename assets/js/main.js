/**
 * Main theme JS functionality
 * Extracted from index.html and organized for WordPress
 */

document.addEventListener('DOMContentLoaded', () => {

  /* ========== NAVBAR SCROLL BEHAVIOR ========== */
  (() => {
    let lastScroll = 0;
    const navbar = document.getElementById('navbar');
    if (navbar) {
      window.addEventListener('scroll', () => {
        const cur = window.pageYOffset || document.documentElement.scrollTop;
        if (cur >= 100) {
          navbar.classList.add('has-blur');
        } else {
          navbar.classList.remove('has-blur');
        }
        
        if (cur > lastScroll && cur > 80) {
          navbar.classList.add('is-hidden');
        } else {
          navbar.classList.remove('is-hidden');
        }
        
        if (cur <= 1) {
          navbar.classList.remove('is-hidden');
        }
        lastScroll = cur;
      }, { passive: true });
    }
  })();

  /* ========== MOBILE MENU ========== */
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      mobileMenu.classList.toggle('open');
    });

    // Close menu when clicking links
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });
  }

  /* ========== SMOOTH SCROLL ========== */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const href = a.getAttribute('href');
      if (href === '#') return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ========== CASE SLIDER ========== */
  (() => {
    const slides = document.querySelectorAll('.case-slide');
    const prevBtn = document.getElementById('casePrev');
    const nextBtn = document.getElementById('caseNext');
    let current = 0;

    if (slides.length > 0 && prevBtn && nextBtn) {
      function showSlide(i) {
        slides.forEach(s => s.classList.remove('active'));
        slides[i].classList.add('active');
      }

      nextBtn.addEventListener('click', () => {
        current = (current + 1) % slides.length;
        showSlide(current);
      });

      prevBtn.addEventListener('click', () => {
        current = (current - 1 + slides.length) % slides.length;
        showSlide(current);
      });
    }
  })();

  /* ========== FAQ ACCORDION ========== */
  const faqQuestions = document.querySelectorAll('.faq-question');
  if (faqQuestions.length > 0) {
    faqQuestions.forEach(q => {
      q.addEventListener('click', () => {
        const item = q.parentElement;
        const answer = item.querySelector('.faq-answer');
        const isOpen = item.classList.contains('open');
        
        // Close all
        document.querySelectorAll('.faq-item').forEach(fi => {
          fi.classList.remove('open');
          const fa = fi.querySelector('.faq-answer');
          if (fa) fa.style.maxHeight = null;
        });

        if (!isOpen && item && answer) {
          item.classList.add('open');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        }
      });
    });
  }

  /* ========== SCROLL REVEAL ========== */
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          observer.unobserve(e.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  } else {
    // Fallback for browsers that don't support IntersectionObserver
    document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
  }
});
