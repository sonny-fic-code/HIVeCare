<?php include 'header.php'; ?>

<!-- Main Content Section -->
<main class="main-content">
    <!-- Preventive Medication Section -->
    <section class="our-services-section" style="background-color: #fef2f2;">
        <div class="our-services-container">
            <!-- Back Button -->
            <div style="text-align: left; margin-bottom: 2rem;">
                <a href="services.php" class="auth-button" style="text-decoration: none; display: inline-block;">← Back to Services</a>
            </div>

            <h1 class="slogan-title">Preventive Medication</h1>
            <p class="who-we-are-description" style="text-align: justify;">Preventive medication plays a critical role in reducing the risk of HIV infection and managing health proactively. Our platform provides access to two key types of preventive treatments: PrEP (pre-exposure prophylaxis) for individuals at higher risk of HIV exposure, and PEP (post-exposure prophylaxis) for emergency situations after potential exposure. Both are proven, effective methods that, when taken correctly, significantly reduce the chance of HIV infection.</p>
            <div class="services-divider"></div>

            <!-- Medication Cards Container -->
            <div style="background-color: white; border-radius: 20px; padding: 3rem; margin-top: 3rem; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
                <div style="text-align: center;">
                    <h2 class="slogan-title" style="margin-bottom: 2rem;">Available Preventive Medications</h2>

                    <div class="services-grid" style="display: grid; grid-template-columns: 350px 350px; gap: 2rem; justify-content: center;">
                        <!-- PrEP Card -->
                        <a href="prep_medication.php" style="text-decoration: none;">
                            <div class="service-card" style="height: 250px;">
                                <div class="service-card-image">
                                    <img src="../assets/img/prep.jpg" alt="PrEP Medication" class="service-image">
                                    <div class="service-overlay"></div>
                                </div>
                                <div class="service-card-content">
                                    <h4 class="service-card-title">PrEP</h4>
                                    <p class="service-card-subtitle">Pre-Exposure Prophylaxis</p>
                                    <div class="service-arrow">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 7h10v10"></path>
                                            <path d="M7 17 17 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <!-- PEP Card -->
                        <a href="pep_medication.php" style="text-decoration: none;">
                            <div class="service-card" style="height: 250px;">
                                <div class="service-card-image">
                                    <img src="../assets/img/pep.jpg" alt="PEP Medication" class="service-image">
                                    <div class="service-overlay"></div>
                                </div>
                                <div class="service-card-content">
                                    <h4 class="service-card-title">PEP</h4>
                                    <p class="service-card-subtitle">Post-Exposure Prophylaxis</p>
                                    <div class="service-arrow">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 7h10v10"></path>
                                            <path d="M7 17 17 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
