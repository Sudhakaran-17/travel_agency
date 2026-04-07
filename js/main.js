document.addEventListener('DOMContentLoaded', () => {

    /* --- Navbar Toggle --- */
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('toggle');
        });
    }

    /* --- Active Link Highlighting --- */
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-links a').forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    /* --- Booking Form Fetch API Logic --- */
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault(); // Prevent standard page reload

            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerText;
            const messageDiv = document.getElementById('formMessage');

            // Set loading state
            submitBtn.innerText = 'Processing Outline...';
            submitBtn.disabled = true;

            try {
                // We use FormData to gather all form inputs securely
                const formData = new FormData(bookingForm);

                // Fetch Request to our pristine backend endpoint
                const response = await fetch('php/process_booking.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                // UI feedback
                messageDiv.className = `form-message ${result.status}`;
                messageDiv.innerText = result.message;
                messageDiv.style.display = 'block';

                if (result.status === 'success') {
                    bookingForm.reset();
                    // Scroll mildly to success msg
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

            } catch (error) {
                console.error("Booking Error:", error);
                messageDiv.className = 'form-message error';
                messageDiv.innerText = 'Warning: Could not connect to the database. Ensure XAMPP MySQL and Apache are running.';
                messageDiv.style.display = 'block';
            } finally {
                // Reset button state
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    /* --- Subtle Scroll Animations for Cards --- */
    const cards = document.querySelectorAll('.card');
    const animateOnScroll = () => {
        cards.forEach(card => {
            const cardTop = card.getBoundingClientRect().top;
            if(cardTop < window.innerHeight - 50) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    };
    
    // Initial hide
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease-out';
    });

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // trigger immediately incase already in view
});
