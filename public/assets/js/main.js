// /**
// * Template Name: Visible
// * Template URL: https://bootstrapmade.com/visible-bootstrap-agency-template/
// * Updated: May 22 2025 with Bootstrap v5.3.6
// * Author: BootstrapMade.com
// * License: https://bootstrapmade.com/license/
// */

// (function() {
//   "use strict";

//   /**
//    * Apply .scrolled class to the body as the page is scrolled down
//    */
//   function toggleScrolled() {
//     const selectBody = document.querySelector('body');
//     const selectHeader = document.querySelector('#header');
//     if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
//     window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
//   }

//   document.addEventListener('scroll', toggleScrolled);
//   window.addEventListener('load', toggleScrolled);

//   /**
//    * Mobile nav toggle
//    */
//   const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

//   function mobileNavToogle() {
//     document.querySelector('body').classList.toggle('mobile-nav-active');
//     mobileNavToggleBtn.classList.toggle('bi-list');
//     mobileNavToggleBtn.classList.toggle('bi-x');
//   }
//   if (mobileNavToggleBtn) {
//     mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
//   }

//   /**
//    * Hide mobile nav on same-page/hash links
//    */
//   document.querySelectorAll('#navmenu a').forEach(navmenu => {
//     navmenu.addEventListener('click', () => {
//       if (document.querySelector('.mobile-nav-active')) {
//         mobileNavToogle();
//       }
//     });

//   });

//   /**
//    * Toggle mobile nav dropdowns
//    */
//   document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
//     navmenu.addEventListener('click', function(e) {
//       e.preventDefault();
//       this.parentNode.classList.toggle('active');
//       this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
//       e.stopImmediatePropagation();
//     });
//   });

//   /**
//    * Preloader
//    */
//   const preloader = document.querySelector('#preloader');
//   if (preloader) {
//     window.addEventListener('load', () => {
//       preloader.remove();
//     });
//   }

//   /**
//    * Scroll top button
//    */
//   let scrollTop = document.querySelector('.scroll-top');

//   function toggleScrollTop() {
//     if (scrollTop) {
//       window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
//     }
//   }
//   scrollTop.addEventListener('click', (e) => {
//     e.preventDefault();
//     window.scrollTo({
//       top: 0,
//       behavior: 'smooth'
//     });
//   });

//   window.addEventListener('load', toggleScrollTop);
//   document.addEventListener('scroll', toggleScrollTop);

//   /**
//    * Animation on scroll function and init
//    */
//   function aosInit() {
//     AOS.init({
//       duration: 600,
//       easing: 'ease-in-out',
//       once: true,
//       mirror: false
//     });
//   }
//   window.addEventListener('load', aosInit);

//   /**
//    * Initiate Pure Counter
//    */
//   new PureCounter();

//   /**
//    * Initiate glightbox
//    */
//   const glightbox = GLightbox({
//     selector: '.glightbox'
//   });

//   /**
//    * Init isotope layout and filters
//    */
//   document.querySelectorAll('.isotope-layout').forEach(function(isotopeItem) {
//     let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
//     let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
//     let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

//     let initIsotope;
//     imagesLoaded(isotopeItem.querySelector('.isotope-container'), function() {
//       initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
//         itemSelector: '.isotope-item',
//         layoutMode: layout,
//         filter: filter,
//         sortBy: sort
//       });
//     });

//     isotopeItem.querySelectorAll('.isotope-filters li').forEach(function(filters) {
//       filters.addEventListener('click', function() {
//         isotopeItem.querySelector('.isotope-filters .filter-active').classList.remove('filter-active');
//         this.classList.add('filter-active');
//         initIsotope.arrange({
//           filter: this.getAttribute('data-filter')
//         });
//         if (typeof aosInit === 'function') {
//           aosInit();
//         }
//       }, false);
//     });

//   });

//   /**
//    * Frequently Asked Questions Toggle
//    */
//   document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header').forEach((faqItem) => {
//     faqItem.addEventListener('click', () => {
//       faqItem.parentNode.classList.toggle('faq-active');
//     });
//   });

//   /**
//    * Init swiper sliders
//    */
//   function initSwiper() {
//     document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
//       let config = JSON.parse(
//         swiperElement.querySelector(".swiper-config").innerHTML.trim()
//       );

//       if (swiperElement.classList.contains("swiper-tab")) {
//         initSwiperWithCustomPagination(swiperElement, config);
//       } else {
//         new Swiper(swiperElement, config);
//       }
//     });
//   }

//   window.addEventListener("load", initSwiper);

//   /**
//    * Correct scrolling position upon page load for URLs containing hash links.
//    */
//   window.addEventListener('load', function(e) {
//     if (window.location.hash) {
//       if (document.querySelector(window.location.hash)) {
//         setTimeout(() => {
//           let section = document.querySelector(window.location.hash);
//           let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
//           window.scrollTo({
//             top: section.offsetTop - parseInt(scrollMarginTop),
//             behavior: 'smooth'
//           });
//         }, 100);
//       }
//     }
//   });

//   /**
//    * Navmenu Scrollspy
//    */
//   let navmenulinks = document.querySelectorAll('.navmenu a');

//   function navmenuScrollspy() {
//     navmenulinks.forEach(navmenulink => {
//       if (!navmenulink.hash) return;
//       let section = document.querySelector(navmenulink.hash);
//       if (!section) return;
//       let position = window.scrollY + 200;
//       if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
//         document.querySelectorAll('.navmenu a.active').forEach(link => link.classList.remove('active'));
//         navmenulink.classList.add('active');
//       } else {
//         navmenulink.classList.remove('active');
//       }
//     })
//   }
//   window.addEventListener('load', navmenuScrollspy);
//   document.addEventListener('scroll', navmenuScrollspy);

// })();
/**
* Template Name: Visible
* Updated: SAFE VERSION (Laravel friendly)
*/

(function () {
  "use strict";

  /* ===============================
   Apply .scrolled class on body
  =============================== */
  function toggleScrolled() {
    const body = document.body;
    const header = document.querySelector('#header');
    if (!header) return;

    if (
      !header.classList.contains('scroll-up-sticky') &&
      !header.classList.contains('sticky-top') &&
      !header.classList.contains('fixed-top')
    ) return;

    window.scrollY > 100
      ? body.classList.add('scrolled')
      : body.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /* ===============================
   Mobile nav toggle
  =============================== */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToggle() {
    document.body.classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }

  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToggle);
  }

  /* ===============================
   Hide mobile nav on link click
  =============================== */
  document.querySelectorAll('#navmenu a').forEach(link => {
    link.addEventListener('click', () => {
      if (document.body.classList.contains('mobile-nav-active')) {
        mobileNavToggle();
      }
    });
  });

  /* ===============================
   Mobile dropdowns
  =============================== */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(el => {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      if (this.parentNode.nextElementSibling) {
        this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      }
      e.stopImmediatePropagation();
    });
  });

  /* ===============================
   Preloader
  =============================== */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => preloader.remove());
  }

  /* ===============================
   Scroll top button (FIXED)
  =============================== */
  const scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (!scrollTop) return;
    window.scrollY > 100
      ? scrollTop.classList.add('active')
      : scrollTop.classList.remove('active');
  }

  if (scrollTop) {
    scrollTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    window.addEventListener('load', toggleScrollTop);
    document.addEventListener('scroll', toggleScrollTop);
  }

  /* ===============================
   AOS
  =============================== */
  function aosInit() {
    if (typeof AOS === 'undefined') return;
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /* ===============================
   PureCounter
  =============================== */
  if (typeof PureCounter !== 'undefined') {
    new PureCounter();
  }

  /* ===============================
   GLightbox
  =============================== */
  if (typeof GLightbox !== 'undefined') {
    GLightbox({ selector: '.glightbox' });
  }

  /* ===============================
   Isotope (SAFE)
  =============================== */
  document.querySelectorAll('.isotope-layout').forEach(isotopeItem => {
    const container = isotopeItem.querySelector('.isotope-container');
    if (!container || typeof Isotope === 'undefined') return;

    let layout = isotopeItem.dataset.layout || 'masonry';
    let filter = isotopeItem.dataset.defaultFilter || '*';
    let sort = isotopeItem.dataset.sort || 'original-order';

    let initIsotope;

    imagesLoaded(container, () => {
      initIsotope = new Isotope(container, {
        itemSelector: '.isotope-item',
        layoutMode: layout,
        filter: filter,
        sortBy: sort
      });
    });

    const filters = isotopeItem.querySelector('.isotope-filters');
    if (!filters) return;

    filters.querySelectorAll('li').forEach(li => {
      li.addEventListener('click', function () {
        const active = filters.querySelector('.filter-active');
        if (active) active.classList.remove('filter-active');

        this.classList.add('filter-active');
        if (initIsotope) {
          initIsotope.arrange({ filter: this.dataset.filter });
        }
        aosInit();
      });
    });
  });

  /* ===============================
   FAQ Toggle
  =============================== */
  document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header')
    .forEach(el => {
      el.addEventListener('click', () => {
        el.parentNode.classList.toggle('faq-active');
      });
    });

  /* ===============================
   Swiper
  =============================== */
  function initSwiper() {
    if (typeof Swiper === 'undefined') return;

    document.querySelectorAll('.init-swiper').forEach(swiperEl => {
      const configEl = swiperEl.querySelector('.swiper-config');
      if (!configEl) return;

      const config = JSON.parse(configEl.innerHTML.trim());
      new Swiper(swiperEl, config);
    });
  }
  window.addEventListener('load', initSwiper);

  /* ===============================
   Scrollspy
  =============================== */
  const navLinks = document.querySelectorAll('.navmenu a');

  function navmenuScrollspy() {
    navLinks.forEach(link => {
      if (!link.hash) return;
      const section = document.querySelector(link.hash);
      if (!section) return;

      const position = window.scrollY + 200;
      if (
        position >= section.offsetTop &&
        position <= section.offsetTop + section.offsetHeight
      ) {
        document.querySelectorAll('.navmenu a.active')
          .forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  }

  window.addEventListener('load', navmenuScrollspy);
  document.addEventListener('scroll', navmenuScrollspy);

})();
