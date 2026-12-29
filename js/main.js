/**
 * Atelier Textile Premium - Main JavaScript
 * Vanilla JS, no dependencies
 */

(function () {
  'use strict';
  
  // ---------- Mobile Navigation ----------
  const navToggle = document.querySelector('.nav-toggle');
  const navMenu = document.querySelector('.nav-menu');
  
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', function () {
      const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', !isExpanded);
      navToggle.setAttribute('aria-label', isExpanded ? 'Ouvrir le menu' : 'Fermer le menu');
      navToggle.classList.toggle('active');
      navMenu.classList.toggle('active');
    });
    
    // Close menu when clicking a link
    navMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Ouvrir le menu');
        navToggle.classList.remove('active');
        navMenu.classList.remove('active');
      });
    });
    
    // Close menu on escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navMenu.classList.contains('active')) {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Ouvrir le menu');
        navToggle.classList.remove('active');
        navMenu.classList.remove('active');
      }
    });
  }
  
  // ---------- Header Scroll Effect ----------
  const header = document.querySelector('.site-header');
  
  if (header) {
    let lastScroll = 0;
    
    window.addEventListener('scroll', function () {
      const currentScroll = window.pageYOffset;
      
      if (currentScroll > 50) {
        header.style.boxShadow = '0 4px 24px rgba(26, 26, 26, 0.08)';
      } else {
        header.style.boxShadow = 'none';
      }
      
      lastScroll = currentScroll;
    }, { passive: true });
  }
  
  // ---------- Scroll Reveal Animations ----------
  const revealElements = document.querySelectorAll(
    '.value-card, .service-card, .process-step, .gallery-item, .testimonial-card'
  );
  
  if ('IntersectionObserver' in window && revealElements.length > 0) {
    const revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          revealObserver.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });
    
    revealElements.forEach(function (el, index) {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      el.style.transitionDelay = (index % 4) * 100 + 'ms';
      revealObserver.observe(el);
    });
  }
  
  // ---------- Smooth Scroll for Anchor Links ----------
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const targetElement = document.querySelector(targetId);
      if (targetElement) {
        e.preventDefault();
        targetElement.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
  
  // ---------- Form Handling ----------
  const ctaForm = document.querySelector('.cta-form');
  
  if (ctaForm) {
    ctaForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const emailInput = this.querySelector('#email');
      const email = emailInput.value;
      
      if (email) {
        // Show success message (replace with actual form submission)
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.textContent = '✓ Devis envoyé !';
        button.disabled = true;
        button.style.background = '#4a7c59';
        
        setTimeout(function () {
          button.textContent = originalText;
          button.disabled = false;
          button.style.background = '';
          emailInput.value = '';
        }, 3000);
      }
    });
  }
  
  // ---------- Lazy Loading Images (Fallback) ----------
  if ('loading' in HTMLImageElement.prototype) {
    // Native lazy loading supported
  } else {
    // Fallback for older browsers
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
      const imageObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src || img.src;
            imageObserver.unobserve(img);
          }
        });
      });
      
      lazyImages.forEach(function (img) {
        imageObserver.observe(img);
      });
    }
  }
  
  // ---------- Current Year in Footer ----------
  const copyright = document.querySelector('.footer-copyright');
  if (copyright) {
    const year = new Date().getFullYear();
    copyright.innerHTML = copyright.innerHTML.replace('2024', year);
  }
  
})();
