/**
 * Portal e-Stunting Pemerintah Kabupaten Sleman
 * Client Script: landing.js
 *
 * Architecture: Clean, modular, decoupled lifecycle-managed IIFE.
 * Features:
 *  1. Smooth anchor scrolling with dynamic sticky-header offset
 *  2. Search & filter across Berita, Regulasi, Inovasi with live feedback
 *  3. Scrollspy observer with navbar active state tracking
 *  4. Mobile navbar auto-collapse upon navigation
 */

(function (window, document) {
  'use strict';

  /**
   * Constants & Configuration
   */
  const CONFIG = Object.freeze({
    selectors: {
      stickyNav: '.navbar-public',
      navCollapse: '#navbarPublicNav',
      navLinks: '.navbar-nav .nav-link[href^="#"]',
      anchorLinks: 'a[href^="#"]',
      searchInput: '#landingSearchInput',
      searchButton: '#btnLandingSearch',
      sections: 'section[id]',
      targets: {
        berita: '.berita-item-col',
        regulasi: '.regulasi-item-col',
        inovasi: '.inovasi-item-col'
      },
      containers: {
        berita: '.berita-cards-container',
        regulasi: '.regulasi-items-grid',
        inovasi: '.inovasi-items-grid'
      }
    },
    offsets: {
      defaultNavOffset: 85,
      scrollspyMargin: 120
    },
    timing: {
      debounceMs: 250
    }
  });

  /**
   * Utility Helpers
   */
  const Utils = {
    /**
     * Debounce helper for high-frequency input events
     * @param {Function} fn
     * @param {number} delay
     * @returns {Function}
     */
    debounce(fn, delay) {
      let timer = null;
      return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
      };
    },

    /**
     * Calculate current sticky navbar offset dynamically
     * @returns {number}
     */
    getNavOffset() {
      const navEl = document.querySelector(CONFIG.selectors.stickyNav);
      return (navEl && navEl.offsetHeight) ? navEl.offsetHeight + 15 : CONFIG.offsets.defaultNavOffset;
    },

    /**
     * Normalize text for insensitive substring matching
     * @param {string} str
     * @returns {string}
     */
    normalize(str) {
      return (str || '').toLowerCase().trim();
    }
  };

  /**
   * Module: Navigation & Smooth Scroll
   */
  const NavigationModule = {
    init() {
      this.bindAnchorClicks();
      this.initScrollSpy();
    },

    bindAnchorClicks() {
      const links = document.querySelectorAll(CONFIG.selectors.anchorLinks);
      if (!links.length) return;

      links.forEach((link) => {
        link.addEventListener('click', (event) => {
          const targetId = link.getAttribute('href');
          if (!targetId || targetId === '#' || targetId === 'javascript:void(0)') {
            return;
          }

          const targetEl = document.querySelector(targetId);
          if (!targetEl) return;

          event.preventDefault();

          const offset = Utils.getNavOffset();
          const targetPos = targetEl.getBoundingClientRect().top + window.pageYOffset - offset;

          window.scrollTo({
            top: targetPos,
            behavior: 'smooth'
          });

          this.closeMobileMenu();
        });
      });
    },

    closeMobileMenu() {
      const collapseEl = document.querySelector(CONFIG.selectors.navCollapse);
      if (!collapseEl || !collapseEl.classList.contains('show')) return;

      if (window.bootstrap && window.bootstrap.Collapse) {
        const instance = window.bootstrap.Collapse.getInstance(collapseEl) || new window.bootstrap.Collapse(collapseEl, { toggle: false });
        if (instance) instance.hide();
      } else {
        collapseEl.classList.remove('show');
      }
    },

    initScrollSpy() {
      const sections = document.querySelectorAll(CONFIG.selectors.sections);
      const navLinks = document.querySelectorAll(CONFIG.selectors.navLinks);

      if (!sections.length || !navLinks.length) return;

      const onScroll = () => {
        const scrollY = window.pageYOffset;
        const navOffset = Utils.getNavOffset() + 30;

        sections.forEach((section) => {
          const sectionTop = section.offsetTop - navOffset;
          const sectionHeight = section.offsetHeight;
          const sectionId = section.getAttribute('id');

          if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
            navLinks.forEach((navLink) => {
              const href = navLink.getAttribute('href');
              if (href === `#${sectionId}`) {
                navLink.classList.add('active');
              } else {
                navLink.classList.remove('active');
              }
            });
          }
        });
      };

      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }
  };

  /**
   * Module: Live Search & Filtering
   */
  const SearchModule = {
    init() {
      this.inputEl = document.querySelector(CONFIG.selectors.searchInput);
      this.btnEl = document.querySelector(CONFIG.selectors.searchButton);

      if (!this.inputEl) return;

      this.cacheDataset();
      this.bindEvents();
    },

    cacheDataset() {
      this.groups = [
        {
          key: 'berita',
          elements: Array.from(document.querySelectorAll(CONFIG.selectors.targets.berita)),
          container: document.querySelector(CONFIG.selectors.containers.berita)
        },
        {
          key: 'regulasi',
          elements: Array.from(document.querySelectorAll(CONFIG.selectors.targets.regulasi)),
          container: document.querySelector(CONFIG.selectors.containers.regulasi)
        },
        {
          key: 'inovasi',
          elements: Array.from(document.querySelectorAll(CONFIG.selectors.targets.inovasi)),
          container: document.querySelector(CONFIG.selectors.containers.inovasi)
        }
      ];
    },

    bindEvents() {
      const debouncedSearch = Utils.debounce(() => this.executeSearch(false), CONFIG.timing.debounceMs);

      this.inputEl.addEventListener('input', debouncedSearch);
      this.inputEl.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
          event.preventDefault();
          this.executeSearch(true);
        }
      });

      if (this.btnEl) {
        this.btnEl.addEventListener('click', (event) => {
          event.preventDefault();
          this.executeSearch(true);
        });
      }
    },

    executeSearch(shouldScrollOnMatch = false) {
      const query = Utils.normalize(this.inputEl.value);
      let totalMatches = 0;
      let firstMatchEl = null;

      this.groups.forEach((group) => {
        let groupMatches = 0;

        group.elements.forEach((colEl) => {
          const title = colEl.getAttribute('data-title') || colEl.textContent;
          const isMatch = !query || Utils.normalize(title).includes(query);

          if (isMatch) {
            colEl.style.display = '';
            groupMatches++;
            totalMatches++;
            if (!firstMatchEl) {
              firstMatchEl = colEl;
            }
          } else {
            colEl.style.display = 'none';
          }
        });

        this.renderEmptyStateNotice(group, groupMatches, query);
      });

      if (shouldScrollOnMatch && query && firstMatchEl) {
        const offset = Utils.getNavOffset();
        const top = firstMatchEl.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    },

    renderEmptyStateNotice(group, matchCount, query) {
      if (!group.container) return;

      const existingNotice = group.container.querySelector(`.search-no-match-${group.key}`);

      if (query && matchCount === 0) {
        if (!existingNotice) {
          const noticeEl = document.createElement('div');
          noticeEl.className = `col-12 text-center py-4 text-muted search-no-match-${group.key}`;
          noticeEl.innerHTML = `
            <div class="py-3 px-2 border rounded-3 bg-white shadow-sm">
              <i class="fas fa-search me-2 opacity-50"></i>
              Tidak ada data yang cocok dengan kata kunci "<strong>${this.escapeHtml(query)}</strong>".
            </div>
          `;
          group.container.appendChild(noticeEl);
        }
      } else if (existingNotice) {
        existingNotice.remove();
      }
    },

    escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }
  };

  /**
   * Application Bootstrap
   */
  function bootstrapApp() {
    NavigationModule.init();
    SearchModule.init();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootstrapApp);
  } else {
    bootstrapApp();
  }

})(window, document);
