/* resources/app.js */

document.addEventListener('DOMContentLoaded', () => {
    // --- Smooth Scrolling for Navigation --- 
    document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - (document.querySelector('header').offsetHeight || 0), // Adjust for fixed header
                    behavior: 'smooth'
                });
            }
        });
    });

    // --- Industries Section (Slider) Logic --- 
    const slider = document.getElementById('portfolio-slider');
    if (slider) {
        const slides = slider.querySelectorAll('.slide-item');
        const prevArrow = slider.querySelector('.slider-prev');
        const nextArrow = slider.querySelector('.slider-next');
        const indicatorDotsContainer = slider.querySelector('.slider-indicators');
        let currentSlide = 0;
        let autoSlideInterval;

        // Create indicator dots dynamically if not already present
        if (indicatorDotsContainer && indicatorDotsContainer.children.length === 0) {
            slides.forEach((_, index) => {
                const dot = document.createElement('button');
                dot.classList.add('indicator-dot', 'w-3', 'h-3', 'bg-gray-400', 'rounded-full', 'hover:bg-white', 'transition-colors', 'duration-300');
                dot.addEventListener('click', () => goToSlide(index));
                indicatorDotsContainer.appendChild(dot);
            });
        }
        const indicatorDots = slider.querySelectorAll('.indicator-dot');

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                slide.style.opacity = '0';
                slide.style.visibility = 'hidden';
                if (indicatorDots[i]) {
                    indicatorDots[i].classList.remove('active', 'bg-white');
                    indicatorDots[i].classList.add('bg-gray-400');
                }
            });

            if (slides[index]) {
                slides[index].classList.add('active');
                slides[index].style.opacity = '1';
                slides[index].style.visibility = 'visible';
            }
            if (indicatorDots[index]) {
                indicatorDots[index].classList.add('active', 'bg-white');
                indicatorDots[index].classList.remove('bg-gray-400');
            }
            currentSlide = index;
        }

        function goToSlide(index) {
            if (index < 0) {
                index = slides.length - 1;
            } else if (index >= slides.length) {
                index = 0;
            }
            showSlide(index);
            resetAutoSlide();
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, 4000); // Auto-scroll every 4 seconds (4000ms)
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        if (slides.length > 0) {
            showSlide(0);
            startAutoSlide();
        }

        if (prevArrow) {
            prevArrow.addEventListener('click', prevSlide);
        }
        if (nextArrow) {
            nextArrow.addEventListener('click', nextSlide);
        }
    }

    // --- FAQ Section (Accordion) Logic --- 
    document.querySelectorAll('.faq-item').forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        if (question && answer) {
            question.addEventListener('click', () => {
                const isActive = question.classList.contains('active');

                // Close all other open answers
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    const otherQuestion = otherItem.querySelector('.faq-question');
                    const otherAnswer = otherItem.querySelector('.faq-answer');
                    if (otherQuestion && otherAnswer && otherQuestion !== question && otherQuestion.classList.contains('active')) {
                        otherQuestion.classList.remove('active');
                        otherAnswer.style.maxHeight = null; // Collapse
                        otherAnswer.classList.add('hidden');
                    }
                });

                // Toggle current answer
                if (isActive) {
                    question.classList.remove('active');
                    answer.style.maxHeight = null; // Collapse
                    answer.classList.add('hidden');
                } else {
                    question.classList.add('active');
                    answer.classList.remove('hidden');
                    answer.style.maxHeight = answer.scrollHeight + 'px'; // Expand to content height
                }
            });

            // Initial state: hide answers
            answer.style.maxHeight = null;
            answer.classList.add('hidden');
        }
    });

    // --- Contact Form Validation and Hidden Input Logic --- 
    const counselingForm = document.getElementById('counseling-form');
    if (counselingForm) {
        const nameInput = document.getElementById('counseling-name');
        const emailInput = document.getElementById('counseling-email');
        const phoneInput = document.getElementById('counseling-phone');
        const serviceSelect = document.getElementById('counseling-service');
        const messageTextarea = document.getElementById('counseling-message');
        const hiddenServiceInput = document.getElementById('hidden-selected-service');

        const nameError = document.getElementById('name-error');
        const emailError = document.getElementById('email-error');
        const phoneError = document.getElementById('phone-error');
        const serviceError = document.getElementById('service-error');
        const messageError = document.getElementById('message-error');

        function showError(element, errorElement, message) {
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
            element.classList.add('border-red-500');
        }

        function hideError(element, errorElement) {
            if (errorElement) {
                errorElement.classList.add('hidden');
            }
            element.classList.remove('border-red-500');
        }

        function validateField(inputElement, errorElement, validationFn, errorMessage) {
            if (!inputElement || !errorElement || !validationFn) return true; // Ensure elements exist

            if (!validationFn(inputElement.value)) {
                showError(inputElement, errorElement, errorMessage);
                return false;
            } else {
                hideError(inputElement, errorElement);
                return true;
            }
        }

        const validateName = (name) => name.trim() !== '';
        const validateEmail = (email) => /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
        const validatePhone = (phone) => phone.trim() === '' || /^\d{2,3}-\d{3,4}-\d{4}$/.test(phone); // Optional, but if entered, must be valid Korean format
        const validateService = (service) => service.trim() !== '';
        const validateMessage = (message) => message.trim() !== '';

        // Real-time validation (optional, but good UX)
        if (nameInput) nameInput.addEventListener('input', () => validateField(nameInput, nameError, validateName, '이름을 입력해주세요.'));
        if (emailInput) emailInput.addEventListener('input', () => validateField(emailInput, emailError, validateEmail, '유효한 이메일 주소를 입력해주세요.'));
        if (phoneInput) phoneInput.addEventListener('input', () => validateField(phoneInput, phoneError, validatePhone, '유효한 전화번호를 입력해주세요. (예: 010-1234-5678)'));
        if (serviceSelect) {
            serviceSelect.addEventListener('change', () => {
                validateField(serviceSelect, serviceError, validateService, '서비스를 선택해주세요.');
                if (hiddenServiceInput) {
                    hiddenServiceInput.value = serviceSelect.value;
                }
            });
            // Set hidden input value on initial load if a default is selected or on change
            if (hiddenServiceInput) {
                hiddenServiceInput.value = serviceSelect.value;
            }
        }
        if (messageTextarea) messageTextarea.addEventListener('input', () => validateField(messageTextarea, messageError, validateMessage, '메시지를 입력해주세요.'));


        counselingForm.addEventListener('submit', function (e) {
            let isValid = true;

            isValid = validateField(nameInput, nameError, validateName, '이름을 입력해주세요.') && isValid;
            isValid = validateField(emailInput, emailError, validateEmail, '유효한 이메일 주소를 입력해주세요.') && isValid;
            isValid = validateField(phoneInput, phoneError, validatePhone, '유효한 전화번호를 입력해주세요. (예: 010-1234-5678)') && isValid;
            isValid = validateField(serviceSelect, serviceError, validateService, '서비스를 선택해주세요.') && isValid;
            isValid = validateField(messageTextarea, messageError, validateMessage, '메시지를 입력해주세요.') && isValid;

            if (!isValid) {
                e.preventDefault(); // Prevent form submission if validation fails
            }
            // If valid, form will submit to action="{{counseling-thx-page}}"
        });
    }

    // --- Cookie Banner Logic --- 
    const cookieBanner = document.getElementById('cookie-banner');
    const acceptAllBtn = document.getElementById('accept-all-cookies');
    const customizeBtn = document.getElementById('customize-cookies');
    const cookieSettingsModal = document.getElementById('cookie-settings-modal');
    const savePreferencesBtn = document.getElementById('save-cookie-preferences');
    const essentialCookiesCheckbox = document.getElementById('essential-cookies');
    const analyticsCookiesCheckbox = document.getElementById('analytics-cookies');
    const marketingCookiesCheckbox = document.getElementById('marketing-cookies');

    const COOKIE_CONSENT_KEY = 'cookie_consent';

    function getCookieConsent() {
        try {
            const consent = localStorage.getItem(COOKIE_CONSENT_KEY);
            return consent ? JSON.parse(consent) : null;
        } catch (e) {
            console.error("Error reading cookie consent from localStorage", e);
            return null;
        }
    }

    function saveCookieConsent(consent) {
        try {
            localStorage.setItem(COOKIE_CONSENT_KEY, JSON.stringify(consent));
        } catch (e) {
            console.error("Error saving cookie consent to localStorage", e);
        }
    }

    function showCookieBanner() {
        if (cookieBanner && !getCookieConsent()) {
            cookieBanner.classList.remove('hidden');
        }
    }

    function hideCookieBanner() {
        if (cookieBanner) {
            cookieBanner.classList.add('hidden');
        }
    }

    function openCookieSettingsModal() {
        if (cookieSettingsModal && analyticsCookiesCheckbox && marketingCookiesCheckbox) {
            const consent = getCookieConsent();
            if (consent) {
                analyticsCookiesCheckbox.checked = consent.analytics;
                marketingCookiesCheckbox.checked = consent.marketing;
            } else {
                // Default to unchecked if no consent yet
                analyticsCookiesCheckbox.checked = false;
                marketingCookiesCheckbox.checked = false;
            }
            cookieSettingsModal.classList.remove('hidden');
        }
    }

    function closeCookieSettingsModal() {
        if (cookieSettingsModal) {
            cookieSettingsModal.classList.add('hidden');
        }
    }

    if (acceptAllBtn) {
        acceptAllBtn.addEventListener('click', () => {
            saveCookieConsent({
                essential: true,
                analytics: true,
                marketing: true
            });
            hideCookieBanner();
            closeCookieSettingsModal();
            // Potentially initialize analytics/marketing scripts here
            console.log('All cookies accepted.');
        });
    }

    if (customizeBtn) {
        customizeBtn.addEventListener('click', () => {
            openCookieSettingsModal();
        });
    }

    if (savePreferencesBtn && analyticsCookiesCheckbox && marketingCookiesCheckbox) {
        savePreferencesBtn.addEventListener('click', () => {
            saveCookieConsent({
                essential: true,
                analytics: analyticsCookiesCheckbox.checked,
                marketing: marketingCookiesCheckbox.checked
            });
            hideCookieBanner();
            closeCookieSettingsModal();
            // Potentially initialize analytics/marketing scripts based on choices
            console.log('Cookie preferences saved:', { analytics: analyticsCookiesCheckbox.checked, marketing: marketingCookiesCheckbox.checked });
        });
    }

    // Close modal if clicking outside (optional, but good UX)
    if (cookieSettingsModal) {
        cookieSettingsModal.addEventListener('click', (e) => {
            if (e.target === cookieSettingsModal) {
                closeCookieSettingsModal();
            }
        });
    }

    // Show banner if no consent is found on page load
    showCookieBanner();
});
