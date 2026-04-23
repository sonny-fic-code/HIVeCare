<!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-columns">
                <!-- Column 1: Logo and Description -->
                <div class="footer-column">
                    <div class="footer-logo-container">
                        <?php 
                        // Determine correct path based on current file location
                        $current_file = $_SERVER['PHP_SELF'] ?? '';
                        $footer_logo_path = '../assets/img/footer-logo.jpg'; // Default path

                        // If we're in patient directory, adjust path
                        if (strpos($current_file, 'patient') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }
                        // If we're in doctor directory, adjust path
                        elseif (strpos($current_file, 'doctor') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }
                        // If we're in cousellor directory, adjust path
                        elseif (strpos($current_file, 'cousellor') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }
                        // If we're in labtech directory, adjust path
                        elseif (strpos($current_file, 'labtech') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }
                        // If we're in ngoadmin directory, adjust path
                        elseif (strpos($current_file, 'ngoadmin') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }
                        // If we're in hospitaladmin directory, adjust path
                        elseif (strpos($current_file, 'hospitaladmin') !== false) {
                            $footer_logo_path = '../../assets/img/footer-logo.jpg';
                        }

                        ?>

                        <?php
                        // Determine correct nav path based on current file location
                        $nav_path = ''; // Default path

                        // If we're in patient directory, adjust path
                        if (strpos($current_file, 'patient') !== false) {
                            $nav_path = '../../index/';
                        }
                        // If we're in doctor directory, adjust path
                        elseif (strpos($current_file, 'doctor') !== false) {
                            $nav_path = '../../index/';
                        }
                        // If we're in cousellor directory, adjust path
                        elseif (strpos($current_file, 'cousellor') !== false) {
                            $nav_path = '../../index/';
                        }
                        // If we're in labtech directory, adjust path
                        elseif (strpos($current_file, 'labtech') !== false) {
                            $nav_path = '../../index/';
                        }
                        // If we're in ngoadmin directory, adjust path
                        elseif (strpos($current_file, 'ngoadmin') !== false) {
                            $nav_path = '../../index/';
                        }
                        // If we're in hospitaladmin directory, adjust path
                        elseif (strpos($current_file, 'hospitaladmin') !== false) {
                            $nav_path = '../../index/';
                        }

                        ?>
                        <img src="<?php echo $footer_logo_path; ?>" alt="Footer Logo" class="footer-logo">
                    </div>
                    <p class="footer-description">Confidential HIV guidance and health services delivered digitally with care and integrity.</p>
                </div>

                <!-- Column 2: Explore Links -->
                <div class="footer-column">
                    <h4 class="footer-title">Explore</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo $nav_path; ?>index.php" class="footer-link">Home</a></li>
                        <li><a href="<?php echo $nav_path; ?>about.php" class="footer-link">About Us</a></li>
                        <li><a href="<?php echo $nav_path; ?>events_blogs.php" class="footer-link">Events & Blogs</a></li>
                        <li><a href="<?php echo $nav_path; ?>services.php" class="footer-link">Services</a></li>
                        <li><a href="<?php echo $nav_path; ?>contact.php" class="footer-link">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Services Links -->
                <div class="footer-column">
                    <h4 class="footer-title">Services</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">HIV Self-Testing Services</a></li>
                        <li><a href="<?php echo $nav_path; ?>medical_consultation_scheduling.php" class="footer-link">Medical Consultation Scheduling</a></li>
                        <li><a href="<?php echo $nav_path; ?>private_counselling_support.php" class="footer-link">Private Counseling Support</a></li>
                        <li><a href="<?php echo $nav_path; ?>preventive_medication.php" class="footer-link">Preventive Medication Access</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Information -->
                <div class="footer-column">
                    <h4 class="footer-title">Head Office</h4>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <span class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                </svg>
                            </span>
                            <span class="contact-text">National STD/AIDS Control Programme (NSACP)<br>No. 29, De Saram Place, Colombo 10, Sri Lanka</span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white">
                                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                </svg>
                            </span>
                            <span class="contact-text">Hotline: +94 70 3 733 933</span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white">
                                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                </svg>
                            </span>
                            <span class="contact-text">infonsacpsim@gmail.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
