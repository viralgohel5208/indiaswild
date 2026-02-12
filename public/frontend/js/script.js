// Mobile menu toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const headerRight = document.querySelector('.header-right');
    
    if (mobileMenuToggle && headerRight) {
        mobileMenuToggle.addEventListener('click', function() {
            headerRight.classList.toggle('active');
            
            // Toggle icon between hamburger and close
            const icon = this.querySelector('i');
            if (headerRight.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenuToggle.contains(event.target) && !headerRight.contains(event.target)) {
                headerRight.classList.remove('active');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Close menu when clicking on a nav link
        const navLinks = headerRight.querySelectorAll('.nav-links a');
        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                headerRight.classList.remove('active');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
    }


    // Initialize Fancybox for gallery (v6.1.7)
    if (typeof Fancybox !== 'undefined') {
        Fancybox.bind("[data-fancybox='gallery']", {
            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: [],
                    right: ["toggleZoom", "close"],
                },
            },
            Image: {
                zoom: true,
            },
        });
    }
});


