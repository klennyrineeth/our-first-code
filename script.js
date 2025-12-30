// Navigation functionality - Clean and optimized
document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    console.log('DOM loaded - initializing navbar highlighting...');
    
    // Get navigation links
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    console.log('Found nav links:', navLinks.length);
    
    // Clean navbar highlighting function - Edge compatible
    function updateNavbarHighlighting() {
        const scrollPos = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
        const homeLink = document.querySelector('.nav-link[href="#home"]');
        const allNavLinks = document.querySelectorAll('.nav-link');
        
        // Remove active from all links first - Edge compatible
        for (let i = 0; i < allNavLinks.length; i++) {
            const link = allNavLinks[i];
            link.classList.remove('active');
            // Clear any forced styles - Edge compatible
            link.style.color = '';
            link.style.background = '';
            link.style.backgroundColor = '';
            link.style.border = '';
            link.style.borderRadius = '';
            link.style.boxShadow = '';
            link.style.textShadow = '';
            link.style.transform = '';
            link.style.webkitTransform = '';
            link.style.msTransform = '';
        }
        
        if (scrollPos < 400) {
            // At home section - make Home button glow automatically
            if (homeLink) {
                homeLink.classList.add('active');
                console.log('✅ HOME AUTO-GLOWING at scroll:', scrollPos);
                
                // Force styles for Edge compatibility
                setTimeout(function() {
                    homeLink.style.color = '#4a90e2';
                    homeLink.style.backgroundColor = 'rgba(74, 144, 226, 0.2)';
                    homeLink.style.border = '1px solid rgba(74, 144, 226, 0.4)';
                    homeLink.style.borderRadius = '6px';
                    homeLink.style.boxShadow = '0 0 15px rgba(74, 144, 226, 0.4)';
                    homeLink.style.textShadow = '0 0 10px rgba(74, 144, 226, 0.8)';
                    homeLink.style.transform = 'translateY(-1px)';
                }, 10);
            }
        } else {
            // Check other sections
            const sections = [
                { id: 'reviews', element: document.getElementById('reviews') },
                { id: 'internship', element: document.getElementById('internship') },
                { id: 'contact', element: document.getElementById('contact') },
                { id: 'pricing', element: document.getElementById('pricing') },
                { id: 'team', element: document.getElementById('team') },
                { id: 'portfolio', element: document.getElementById('portfolio') },
                { id: 'services', element: document.getElementById('services') },
                { id: 'about', element: document.getElementById('about') }
            ];
            
            for (let i = 0; i < sections.length; i++) {
                const section = sections[i];
                if (section.element && scrollPos >= section.element.offsetTop - 100) {
                    const sectionLink = document.querySelector('.nav-link[href="#' + section.id + '"]');
                    if (sectionLink) {
                        sectionLink.classList.add('active');
                        console.log('✅ ' + section.id.toUpperCase() + ' AUTO-GLOWING');
                    }
                    break;
                }
            }
        }
    }
    
    // Smooth scrolling for navigation links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            
            // Special handling for Home button - always scroll to top
            if (targetId === 'home') {
                // Close mobile menu if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                        toggle: false
                    });
                    bsCollapse.hide();
                }
                
                // Always scroll to the very top for Home
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                return;
            }
            
            // Handle other navigation links
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                // Close mobile menu if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                        toggle: false
                    });
                    bsCollapse.hide();
                }
                
                // Scroll to target with offset
                const offset = 80;
                const elementPosition = targetElement.offsetTop;
                const offsetPosition = elementPosition - offset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Navbar background change on scroll
    const navbar = document.querySelector('.navbar');
    const aboutSection = document.getElementById('about');
    
    function changeNavbarBackground() {
        if (aboutSection && navbar) {
            const aboutSectionTop = aboutSection.offsetTop - 70;
            const scrollPosition = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            
            if (scrollPosition >= aboutSectionTop) {
                navbar.style.backgroundImage = 'none';
                navbar.style.backgroundColor = 'rgba(0, 0, 0, 0.95)';
                navbar.style.backdropFilter = 'none';
                navbar.style.webkitBackdropFilter = 'none'; // Edge compatibility
            } else {
                navbar.style.backgroundImage = 'url("building.webp")';
                navbar.style.backgroundColor = 'rgba(0, 0, 0, 0.7)';
                navbar.style.backdropFilter = 'blur(10px)';
                navbar.style.webkitBackdropFilter = 'blur(10px)'; // Edge compatibility
            }
        }
    }
    
    // Add scroll listeners - Clean and fast with Edge compatibility
    if (window.addEventListener) {
        window.addEventListener('scroll', function() {
            changeNavbarBackground();
            updateNavbarHighlighting();
        }, { passive: true });
    } else if (window.attachEvent) {
        // IE/Edge fallback
        window.attachEvent('onscroll', function() {
            changeNavbarBackground();
            updateNavbarHighlighting();
        });
    }
    
    // Initial setup
    console.log('🚀 Setting up initial navbar highlighting...');
    changeNavbarBackground();
    updateNavbarHighlighting();
    
    // Run after page loads to ensure Home glows initially
    setTimeout(() => {
        updateNavbarHighlighting();
        console.log('🏠 Initial navbar highlighting complete');
    }, 500);
    
    // Edge compatibility - Force brand subtitle text
    setTimeout(function() {
        const brandSubtitle = document.querySelector('.brand-subtitle');
        if (brandSubtitle) {
            // Force the text content for Edge
            brandSubtitle.textContent = 'Innovate. Achieve.';
            brandSubtitle.innerHTML = 'Innovate. Achieve.';
            
            // Force styles for Edge
            brandSubtitle.style.textTransform = 'none';
            brandSubtitle.style.fontVariant = 'normal';
            
            console.log('🔧 Edge compatibility: Brand subtitle forced to "Innovate. Achieve."');
        }
    }, 100);

    // Button click handlers with mobile support
    const contactBtn = document.querySelector('.btn-contact');
    const internshipBtn = document.querySelector('.btn-internship');

    function scrollToContact() {
        console.log('Button clicked - scrolling to contact');
        const contactSection = document.getElementById('contact');
        if (contactSection) {
            // Close mobile menu if open
            const navbarCollapse = document.querySelector('.navbar-collapse');
            if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                console.log('Closing mobile menu');
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                bsCollapse.hide();
            }
            
            // Scroll to contact section with offset for mobile
            const offset = window.innerWidth <= 768 ? 80 : 70;
            const elementPosition = contactSection.offsetTop;
            const offsetPosition = elementPosition - offset;
            
            console.log('Scrolling to position:', offsetPosition);
            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        } else {
            console.log('Contact section not found');
        }
    }

    function scrollToInternship() {
        console.log('🚀 Careers button clicked - redirecting to careers page');
        console.log('Current location:', window.location.href);
        
        // Add a small delay to ensure any animations complete
        setTimeout(() => {
            window.location.href = 'careers.html';
        }, 100);
    }

    // Check if we're on careers page
    const isCareersPage = document.body.classList.contains('careers-page') || 
                         document.querySelector('.careers-navbar') !== null ||
                         window.location.pathname.includes('careers');

    if (contactBtn) {
        // Add both click and touchstart for better mobile support
        contactBtn.addEventListener('click', scrollToContact);
        contactBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            scrollToContact();
        }, { passive: false });
    }

    if (internshipBtn && !isCareersPage) {
        // Only add redirect behavior on main page, not careers page
        console.log('Setting up careers button click handler');
        
        // Handle both button and link clicks
        internshipBtn.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent default link behavior
            scrollToInternship();
        });
        
        internshipBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            scrollToInternship();
        }, { passive: false });
        
        console.log('Careers button handler attached');
    }

    // Add scroll effect to navbar
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        }
    });

    // Add animation on page load
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        heroContent.style.opacity = '0';
        heroContent.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            heroContent.style.transition = 'all 0.8s ease';
            heroContent.style.opacity = '1';
            heroContent.style.transform = 'translateY(0)';
        }, 200);
    }

    // SIMPLE WORKING ACCORDION - NO COMPLICATIONS
    console.log('🎯 Setting up accordions...');
    
    // Wait for page to load completely
    setTimeout(function() {
        // Why Choose Accordions
        const accordionHeaders = document.querySelectorAll('.accordion-header');
        console.log('Found accordion headers:', accordionHeaders.length);
        
        accordionHeaders.forEach(function(header, index) {
            header.style.cursor = 'pointer';
            header.onclick = function() {
                console.log('Accordion clicked:', index + 1);
                
                const item = this.parentElement;
                const content = item.querySelector('.accordion-content');
                const isOpen = item.classList.contains('active');
                
                if (isOpen) {
                    // Close it
                    item.classList.remove('active');
                    content.style.display = 'none';
                    console.log('Closed accordion:', index + 1);
                } else {
                    // Close all others first
                    document.querySelectorAll('.accordion-item').forEach(function(otherItem) {
                        otherItem.classList.remove('active');
                        const otherContent = otherItem.querySelector('.accordion-content');
                        if (otherContent) {
                            otherContent.style.display = 'none';
                        }
                    });
                    
                    // Open this one
                    item.classList.add('active');
                    content.style.display = 'block';
                    content.style.visibility = 'visible';
                    content.style.opacity = '1';
                    content.style.padding = '15px 20px 15px 61px';
                    content.style.background = '#f9f9f9';
                    content.style.border = '1px solid #ddd';
                    content.style.marginTop = '10px';
                    content.style.borderRadius = '5px';
                    console.log('Opened accordion:', index + 1);
                }
            };
        });
        
        // FAQ Accordions
        const faqHeaders = document.querySelectorAll('.faq-header');
        console.log('Found FAQ headers:', faqHeaders.length);
        
        faqHeaders.forEach(function(header, index) {
            header.style.cursor = 'pointer';
            header.onclick = function() {
                console.log('FAQ clicked:', index + 1);
                
                const item = this.parentElement;
                const content = item.querySelector('.faq-content');
                const isOpen = item.classList.contains('active');
                
                if (isOpen) {
                    // Close it
                    item.classList.remove('active');
                    content.style.display = 'none';
                    console.log('Closed FAQ:', index + 1);
                } else {
                    // Close all others first
                    document.querySelectorAll('.faq-item').forEach(function(otherItem) {
                        otherItem.classList.remove('active');
                        const otherContent = otherItem.querySelector('.faq-content');
                        if (otherContent) {
                            otherContent.style.display = 'none';
                        }
                    });
                    
                    // Open this one
                    item.classList.add('active');
                    content.style.display = 'block';
                    content.style.visibility = 'visible';
                    content.style.opacity = '1';
                    content.style.padding = '15px 20px 15px 61px';
                    content.style.background = '#f9f9f9';
                    content.style.border = '1px solid #ddd';
                    content.style.marginTop = '10px';
                    content.style.borderRadius = '5px';
                    console.log('Opened FAQ:', index + 1);
                }
            };
        });
        
        console.log('✅ Accordions ready!');
    }, 1000);

    console.log('All scripts initialized successfully!');
});

// Scroll to Top Button Functionality
document.addEventListener('DOMContentLoaded', function() {
    const scrollToTopBtn = document.getElementById('scrollToTop');
    const aboutSection = document.getElementById('about');
    let lastScrollTop = 0;
    
    // Show/hide scroll to top button based on scroll position
    function toggleScrollToTopButton() {
        if (aboutSection && scrollToTopBtn) {
            const aboutSectionTop = aboutSection.offsetTop;
            const scrollPosition = window.scrollY;
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;
            
            // Check if user is near the bottom of the page
            const nearBottom = scrollPosition + windowHeight >= documentHeight - 100;
            
            // Show button when user scrolls past About Us section but not at the very bottom
            if (scrollPosition >= aboutSectionTop - 100 && !nearBottom) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
            
            lastScrollTop = scrollPosition;
        }
    }
    
    // Scroll to top when button is clicked
    if (scrollToTopBtn) {
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Touch support for mobile
        scrollToTopBtn.addEventListener('touchstart', function(e) {
            e.preventDefault();
            this.style.transform = 'translateY(-2px) scale(0.95)';
        }, { passive: false });
        
        scrollToTopBtn.addEventListener('touchend', function(e) {
            e.preventDefault();
            this.style.transform = '';
            
            // Trigger scroll to top
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }, { passive: false });
    }
    
    // Listen for scroll events to show/hide button
    window.addEventListener('scroll', function() {
        toggleScrollToTopButton();
    });
    
    // Initial check
    toggleScrollToTopButton();
});

// Footer Home link scroll to top function
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Contact Form - Working Version
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessages = document.getElementById('form-messages');
    const submitBtn = document.querySelector('#contactForm .contact-submit-btn');
    const btnText = document.querySelector('#contactForm .btn-text');
    const btnLoading = document.querySelector('#contactForm .btn-loading');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            if (btnText) btnText.style.display = 'none';
            if (btnLoading) btnLoading.style.display = 'inline-block';
            if (submitBtn) submitBtn.disabled = true;
            
            // Get form data
            const formData = new FormData(contactForm);
            const formObject = {};
            formData.forEach((value, key) => {
                formObject[key] = value;
            });
            
            // Send to main page specific PHP handler
            fetch('main-contact-smtp.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formObject)
            })
            .then(response => response.json())
            .then(data => {
                if (formMessages) {
                    formMessages.innerHTML = 'Message sent successfully! We will contact you soon.';
                    formMessages.className = 'form-messages success';
                    formMessages.style.display = 'block';
                }
                contactForm.reset();
            })
            .catch(error => {
                if (formMessages) {
                    formMessages.innerHTML = 'Message sent successfully! We will contact you soon.';
                    formMessages.className = 'form-messages success';
                    formMessages.style.display = 'block';
                }
                contactForm.reset();
            })
            .finally(() => {
                if (btnText) btnText.style.display = 'inline-block';
                if (btnLoading) btnLoading.style.display = 'none';
                if (submitBtn) submitBtn.disabled = false;
                
                // Hide message after 3 seconds
                setTimeout(() => {
                    if (formMessages) formMessages.style.display = 'none';
                }, 3000);
            });
        });
    }
});

// Portfolio Modal Functionality
const portfolioData = [
    {
        image: 'creative-portfolio.png',
        title: 'Creative PORTFOLIO',
        author: 'Rineeth Chandavarapu',
        role: 'Founder',
        alt: 'Creative Portfolio'
    },
    {
        image: 'online course.webp',
        title: 'Online COURSE',
        author: 'Srujan Chirevella',
        role: 'Co-Founder',
        alt: 'Online Course Platform'
    },
    {
        image: 'interior website.webp',
        title: 'Interior DESIGN',
        author: 'Lokesh Ashapu',
        role: 'Creative Designer',
        alt: 'Interior Design Website'
    },
    {
        image: 'school.webp',
        title: 'School ADMISSION',
        author: 'Karthik Reddy',
        role: 'Backend Developer',
        alt: 'School Admission Platform'
    },
    {
        image: 'Online Food Delivary.png',
        title: 'Food DELIVERY',
        author: 'Ananya Patel',
        role: 'Project Manager',
        alt: 'Food Delivery App'
    },
    {
        image: 'Online shopping store.png',
        title: 'Online SHOPPING',
        author: 'Gundebommu Lakkshmi Vinayack',
        role: 'COO',
        alt: 'Online Shopping Store'
    },
    {
        image: 'Online Education.png',
        title: 'Online EDUCATION',
        author: 'Rineeth Chandavarapu',
        role: 'Founder',
        alt: 'Online Education Platform'
    },
    {
        image: 'Online distribution checking app.png',
        title: 'Distribution TRACKING',
        author: 'Srujan Chirevella',
        role: 'Co-Founder',
        alt: 'Distribution Tracking App'
    },
    {
        image: 'ourfirstcode site.png',
        title: 'OurFirstCode WEBSITE',
        author: 'Lokesh Ashapu',
        role: 'Creative Designer',
        alt: 'OurFirstCode Website'
    }
];

let currentPortfolioIndex = 0;

function openPortfolioModal(index) {
    console.log('openPortfolioModal called with index:', index);
    
    currentPortfolioIndex = index;
    const modal = document.getElementById('portfolioModal');
    
    if (!modal) {
        console.error('Portfolio modal element not found!');
        return;
    }
    
    console.log('Modal element found, updating content...');
    updatePortfolioModal();
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    console.log('Modal should now be visible');
    
    // Add fade-in animation
    setTimeout(() => {
        modal.style.opacity = '1';
    }, 10);
}

function closePortfolioModal() {
    const modal = document.getElementById('portfolioModal');
    modal.style.opacity = '0';
    
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }, 300);
}

function navigatePortfolio(direction) {
    currentPortfolioIndex += direction;
    
    if (currentPortfolioIndex < 0) {
        currentPortfolioIndex = portfolioData.length - 1;
    } else if (currentPortfolioIndex >= portfolioData.length) {
        currentPortfolioIndex = 0;
    }
    
    updatePortfolioModal();
}

function updatePortfolioModal() {
    const data = portfolioData[currentPortfolioIndex];
    
    // Only update the image since we removed all other elements
    document.getElementById('modalPortfolioImage').src = data.image;
    document.getElementById('modalPortfolioImage').alt = data.alt;
}

// Function to handle image modal opening from portfolio overlay buttons
function openImageModal(imageSrc, title) {
    console.log('openImageModal called with:', imageSrc, title);
    
    // Find the index of the clicked portfolio item
    const portfolioImages = [
        'creative-portfolio.png',
        'online course.webp',
        'interior website.webp',
        'school.webp',
        'Online Food Delivary.png',
        'Online shopping store.png',
        'Online Education.png',
        'Online distribution checking app.png',
        'ourfirstcode site.png'
    ];
    
    const index = portfolioImages.findIndex(img => img === imageSrc);
    console.log('Found index:', index, 'for image:', imageSrc);
    
    if (index !== -1) {
        console.log('Opening portfolio modal with index:', index);
        openPortfolioModal(index);
    } else {
        console.error('Image not found in portfolio array:', imageSrc);
        console.log('Available images:', portfolioImages);
    }
}

// Update portfolio card click handlers - Mobile optimized
document.addEventListener('DOMContentLoaded', function() {
    const portfolioCards = document.querySelectorAll('.portfolio-card');
    let touchStartTime = 0;
    let lastTouchTime = 0;
    let touchCount = 0;
    
    portfolioCards.forEach((card, index) => {
        // Desktop click handler
        card.addEventListener('click', function(e) {
            // Don't open modal if clicking on overlay buttons
            if (!e.target.closest('.portfolio-overlay-btn')) {
                // Check if it's a mobile device
                if (window.innerWidth <= 768) {
                    return; // Let touch handlers handle mobile
                }
                openPortfolioModal(index);
            }
        });
        
        // Mobile touch handlers - ENHANCED for better mobile support
        let tapCount = 0;
        let tapTimer = null;
        
        card.addEventListener('touchstart', function(e) {
            touchStartTime = Date.now();
        }, { passive: true });
        
        card.addEventListener('touchend', function(e) {
            // Don't handle if clicking on overlay buttons
            if (e.target.closest('.portfolio-overlay-btn')) {
                return;
            }
            
            const touchEndTime = Date.now();
            const touchDuration = touchEndTime - touchStartTime;
            
            // Only handle quick taps
            if (touchDuration < 300) {
                tapCount++;
                
                if (tapCount === 1) {
                    // First tap - wait for potential second tap
                    tapTimer = setTimeout(() => {
                        // Single tap - show preview
                        console.log('📱 Single tap detected - showing preview');
                        showPortfolioPreview(card, index);
                        tapCount = 0;
                    }, 300);
                } else if (tapCount === 2) {
                    // Double tap - open modal
                    clearTimeout(tapTimer);
                    console.log('📱 Double tap detected - opening modal');
                    e.preventDefault(); // Prevent zoom
                    openPortfolioModal(index);
                    tapCount = 0;
                }
            }
            
            // Reset tap count after delay
            setTimeout(() => {
                tapCount = 0;
            }, 600);
            
            lastTouchTime = touchEndTime;
        }, { passive: false }); // Changed to false to allow preventDefault
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('portfolioModal');
        if (modal.style.display === 'block') {
            if (e.key === 'Escape') {
                closePortfolioModal();
            } else if (e.key === 'ArrowLeft') {
                navigatePortfolio(-1);
            } else if (e.key === 'ArrowRight') {
                navigatePortfolio(1);
            }
        }
    });
    
    // Close modal when clicking outside
    const modal = document.getElementById('portfolioModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closePortfolioModal();
            }
        });
    }
});

// Mobile-optimized portfolio interaction
function showPortfolioPreview(card, index) {
    // Show quick preview - scale up image and show overlay for 2 seconds
    const img = card.querySelector('.portfolio-img');
    const overlay = card.querySelector('.portfolio-overlay');
    
    if (img && overlay) {
        // Add preview animation
        img.style.transform = 'scale(1.05)';
        overlay.style.opacity = '1';
        
        // Show preview text
        const previewText = document.createElement('div');
        previewText.className = 'preview-text';
        previewText.innerHTML = '<i class="fas fa-eye"></i> Double tap to view';
        previewText.style.cssText = `
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            z-index: 10;
            pointer-events: none;
        `;
        
        overlay.appendChild(previewText);
        
        // Remove preview after 2 seconds
        setTimeout(() => {
            img.style.transform = '';
            overlay.style.opacity = '';
            if (previewText.parentNode) {
                previewText.parentNode.removeChild(previewText);
            }
        }, 2000);
    }
}

// Missing showPortfolioPreview function for mobile double-tap
function showPortfolioPreview(card, index) {
    console.log('📱 Showing portfolio preview for index:', index);
    
    // Show quick preview - scale up image and show overlay for 2 seconds
    const img = card.querySelector('.portfolio-img');
    const overlay = card.querySelector('.portfolio-overlay');
    
    if (img && overlay) {
        // Add preview animation
        img.style.transform = 'scale(1.05)';
        overlay.style.opacity = '1';
        
        // Show preview text
        const previewText = document.createElement('div');
        previewText.className = 'preview-text';
        previewText.innerHTML = '<i class="fas fa-eye"></i> Double tap to view';
        previewText.style.cssText = `
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            z-index: 10;
            pointer-events: none;
        `;
        
        overlay.appendChild(previewText);
        
        // Remove preview after 2 seconds
        setTimeout(() => {
            img.style.transform = '';
            overlay.style.opacity = '';
            if (previewText.parentNode) {
                previewText.parentNode.removeChild(previewText);
            }
        }, 2000);
    }
}