<?php include 'header.php'; ?>

<style>
/* Contact Page Styles */
.contact-hero-section {
    padding-top: 3rem;
    margin-top: 0;
    padding-bottom: 1rem;
}

.connect-with-us {
    margin-bottom: 1rem;
}

.get-in-touch {
    margin-bottom: 1rem;
}

.get-in-touch-title {
    color: #8B0000;
}

.contact-description {
    margin-bottom: 1rem;
}

.contact-cards-wrapper {
    display: flex;
    flex-direction: row;
    gap: 2rem;
    flex-wrap: wrap;
}

.contact-info-card {
    background-color: #8B0000;
    flex: 1;
    min-width: 40%;
}

.contact-info-title {
    color: white;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 28px;
}

.contact-info-divider {
    background-color: rgba(255, 255, 255, 0.3);
}

.contact-icon {
    background-color: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
    color: white;
}

.contact-label {
    color: rgba(255, 255, 255, 0.6);
}

.contact-text {
    color: white;
    font-size: 14px;
}

.contact-form-card {
    flex: 1;
    min-width: 45%;
}

.contact-form-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 28px;
    color: #8B0000;
}

.contact-form-subtitle {
    margin-bottom: 0.5rem;
}

.form-fields {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-input {
    border: 2px solid #ddd;
    border-radius: 10px;
    padding: 1rem;
    font-family: 'Inter', sans-serif;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.form-input:focus {
    border-color: #d52424;
}

.form-textarea {
    border: 2px solid #ddd;
    border-radius: 10px;
    padding: 1rem;
    font-family: 'Inter', sans-serif;
    font-size: 16px;
    resize: vertical;
    min-height: 150px;
    transition: border-color 0.3s ease;
}

.form-textarea:focus {
    border-color: #d52424;
}

.required-star {
    color: #d52424;
}

/* Submit button styles - override global.css to keep red color */
.submit-button {
    background-color: #8B0000 !important;
    color: white !important;
    padding: 1rem 2rem !important;
    border: none !important;
    border-radius: 25px !important;
    font-family: 'Inter', sans-serif !important;
    font-weight: 600 !important;
    font-size: 16px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 10px rgba(139, 0, 0, 0.3) !important;
    margin-top: 1rem !important;
    width: auto !important;
}

.submit-button:hover {
    background-color: #a00000 !important;
    box-shadow: 0 6px 15px rgba(139, 0, 0, 0.4) !important;
    transform: translateY(-2px) !important;
}

.submit-button:active {
    background-color: #6b0000 !important;
    box-shadow: 0 2px 8px rgba(139, 0, 0, 0.3) !important;
    transform: translateY(0) !important;
}
</style>

<!-- Main Content Section -->
<main class="main-content">
    <!-- Contact Hero Section -->
    <section class="contact-hero-section">
        <div class="contact-hero-container">
            <div class="contact-hero-content">
                <!-- Connect With Us Text -->
                <div class="connect-with-us">
                    <span class="connect-text">CONNECT WITH US</span>
                </div>

                <!-- Get in Touch Title -->
                <div class="get-in-touch">
                    <h1 class="get-in-touch-title">Get in Touch</h1>
                </div>

                <!-- Description Text -->
                <div class="contact-description">
                    <p class="description-text">We are here to provide safe, confidential guidance and support whenever you need it.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Cards Section -->
    <section class="contact-cards-section">
        <div class="contact-container">
            <div class="contact-cards-wrapper">
                <!-- Contact Info Card - Changed to darker red color -->
                <div class="contact-info-card">
                    <div class="contact-info-content">
                        <div class="contact-info-header">
                            <h3 class="contact-info-title">Contact Info</h3>
                            <div class="contact-info-divider"></div>
                        </div>
                        <div class="contact-details">
                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                </div>
                                <div class="contact-text-content">
                                    <span class="contact-label">Visit Us</span>
                            <p class="contact-text">National STD/AIDS Control Programme (NSACP)<br>No. 29, De Saram Place, Colombo 10, Sri Lanka</p>
                                </div>
                            </div>
                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path>
                                    </svg>
                                </div>
                                <div class="contact-text-content">
                                    <span class="contact-label">Call Us</span>
                            <p class="contact-text">Hotline: +94 70 3 733 933</p>
                                </div>
                            </div>
                            <div class="contact-detail-item">
                                <div class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    </svg>
                                </div>
                                <div class="contact-text-content">
                                    <span class="contact-label">Email Us</span>
                            <p class="contact-text">infonsacpsim@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact Form Card -->
                <div class="contact-form-card">
                    <div class="contact-form-content">
                        <div class="contact-form-header">
                            <h3 class="contact-form-title">Send us a Message</h3>
                            <p class="contact-form-subtitle">Fill out the form below and we'll get back to you shortly.</p>
                        </div>
                        <form class="contact-form">
                            <div class="form-fields">
                                <div class="form-group">
                                    <label class="form-label">FULL NAME (OPTIONAL) </label>
                                    <input class="form-input" placeholder="Enter your name" type="text" value="" name="name">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">EMAIL ADDRESS <span class="required-star">*</span></label>
                                    <input required class="form-input" placeholder="Enter your email" type="email" value="" name="email">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">PHONE NUMBER</label>
                                    <input class="form-input" placeholder="Enter phone number" type="tel" value="" name="phone">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">SUBJECT <span class="required-star">*</span></label>
                                    <input required class="form-input" placeholder="Enter subject" type="text" value="" name="subject">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">MESSAGE <span class="required-star">*</span></label>
                                    <textarea name="message" required rows="5" class="form-textarea" placeholder="How can we help you?"></textarea>
                                </div>
                            </div>
                            <button type="submit" class="submit-button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                                    <path d="m21.854 2.147-10.94 10.939"></path>
                                </svg> SEND MESSAGE
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
