/**
 * Indonesia Neuroscience Institute (INI)
 * Main Client-Side JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Language Switcher
    const langLinks = document.querySelectorAll('.lang-switch a');
    langLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const url = new URL(window.location.href);
            url.searchParams.set('lang', link.dataset.lang);
            window.location.href = url.toString();
            e.preventDefault();
        });
    });

    // 2. FAQ Accordion Toggle
    const faqItems = document.querySelectorAll('.faq-accordion-item');
    faqItems.forEach(item => {
        const header = item.querySelector('.faq-question');
        if (header) {
            header.addEventListener('click', () => {
                const isOpen = item.classList.contains('active');
                faqItems.forEach(i => i.classList.remove('active'));
                if (!isOpen) {
                    item.classList.add('active');
                }
            });
        }
    });

    // 3. Category Filter Tabs (Programs / Events / News)
    const filterTabs = document.querySelectorAll('.filter-tab-btn');
    const filterItems = document.querySelectorAll('.filterable-item');

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const category = tab.dataset.category || 'all';
            filterItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = '';
                    item.style.animation = 'fadeIn 0.3s ease';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // 4. Search Modal Functionality
    const searchTrigger = document.querySelector('.search-trigger');
    const searchModal = document.getElementById('searchModal');
    const searchClose = document.getElementById('searchClose');

    if (searchTrigger && searchModal) {
        searchTrigger.addEventListener('click', () => {
            searchModal.classList.add('open');
            const searchInput = searchModal.querySelector('input');
            if (searchInput) searchInput.focus();
        });
    }

    if (searchClose && searchModal) {
        searchClose.addEventListener('click', () => {
            searchModal.classList.remove('open');
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            searchModal.classList.remove('open');
        }
    });

    // 5. Contact Form Submission Handling
    const contactForm = document.getElementById('iniContactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', () => {
            const btn = contactForm.querySelector('button[type="submit"]');
            if (btn) {
                btn.innerHTML = '<span>Sending message...</span>';
            }
        });
    }

    // 6. Newsletter Form Simulation
    const newsletterForms = document.querySelectorAll('.newsletter-form');
    newsletterForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for subscribing to INI updates!');
            form.reset();
        });
    });

    // 7. Mobile Navigation - auto close on nav link clicks
    const navMenu = document.querySelector('.nav-menu');
    if (navMenu) {
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('mobile-open');
            });
        });
    }
});
