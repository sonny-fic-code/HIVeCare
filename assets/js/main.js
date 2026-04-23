// Counter Animation for Statistics Section
document.addEventListener('DOMContentLoaded', function() {
    // Function to check if element is in viewport
    function isElementInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    // Function to animate counters
    function animateCounters() {
        const statNumbers = document.querySelectorAll('.stat-number');

        statNumbers.forEach(statNumber => {
            const target = parseInt(statNumber.getAttribute('data-target'));
            const suffix = statNumber.textContent.includes('%') ? '%' : '+';
            let current = 0;
            const increment = target / 50; // Adjust for speed

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                statNumber.textContent = Math.floor(current) + suffix;
            }, 20); // Adjust interval for speed
        });
    }

    // Function to handle scroll events
    function handleScroll() {
        const statsSection = document.querySelector('.stats-section');
        if (statsSection && isElementInViewport(statsSection)) {
            animateCounters();
            // Remove event listener after animation to prevent multiple triggers
            window.removeEventListener('scroll', handleScroll);
        }
    }

    // Add scroll event listener
    window.addEventListener('scroll', handleScroll);

    // Also check on initial load in case section is already visible
    handleScroll();
});

// Add scroll event listener for header transparency effect
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Contact Form Validation
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form fields
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');

            // Validate fields
            let isValid = true;

            if (!name.value.trim()) {
                showError(name, 'Name is required');
                isValid = false;
            } else {
                clearError(name);
            }

            if (!email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email.value.trim())) {
                showError(email, 'Please enter a valid email');
                isValid = false;
            } else {
                clearError(email);
            }

            if (!subject.value.trim()) {
                showError(subject, 'Subject is required');
                isValid = false;
            } else {
                clearError(subject);
            }

            if (!message.value.trim()) {
                showError(message, 'Message is required');
                isValid = false;
            } else {
                clearError(message);
            }

            // If form is valid, submit it
            if (isValid) {
                // In a real application, you would send the form data to a server here
                alert('Thank you for your message! We will get back to you soon.');
                contactForm.reset();
            }
        });

        // Helper function to validate email
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Helper function to show error
        function showError(input, message) {
            const formGroup = input.closest('.form-group');
            let errorElement = formGroup.querySelector('.error-message');

            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.className = 'error-message';
                formGroup.appendChild(errorElement);
            }

            errorElement.textContent = message;
            input.style.borderColor = '#d52424';
        }

        // Helper function to clear error
        function clearError(input) {
            const formGroup = input.closest('.form-group');
            const errorElement = formGroup.querySelector('.error-message');

            if (errorElement) {
                formGroup.removeChild(errorElement);
            }

            input.style.borderColor = '#ddd';
        }
    }
});
// Password Toggle Functionality
document.addEventListener('DOMContentLoaded', function () {
    console.log('Password toggle script loaded');

    const passwordInput = document.getElementById('password');
    const eyeToggle = document.getElementById('eyeToggle');

    console.log('Elements found:', {
        passwordInput: !!passwordInput,
        eyeToggle: !!eyeToggle
    });

    if (passwordInput && eyeToggle) {
        // SVGs as strings
        const eyeOpenSVG = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="h-5 w-5 text-gray-400">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        `;

        const eyeSlashSVG = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="h-5 w-5 text-gray-400">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
                <line x1="2" y1="2" x2="22" y2="22"></line>
            </svg>
        `;

        // Initially show eye slash (password hidden)
        eyeToggle.innerHTML = eyeSlashSVG;
        console.log('Initial state set: password hidden, eye slash shown');

        eyeToggle.addEventListener('click', function () {
            console.log('Eye toggle clicked');
            const isPasswordHidden = passwordInput.type === 'password';

            console.log('Current state:', {
                isPasswordHidden: isPasswordHidden,
                currentType: passwordInput.type
            });

            if (isPasswordHidden) {
                // Show password - open eye (no slash)
                passwordInput.type = 'text';
                eyeToggle.innerHTML = eyeOpenSVG;
                console.log('Password shown, open eye displayed');
            } else {
                // Hide password - slashed eye
                passwordInput.type = 'password';
                eyeToggle.innerHTML = eyeSlashSVG;
                console.log('Password hidden, slashed eye displayed');
            }
        });
    } else {
        console.log('Password toggle elements not found');
    }
});
