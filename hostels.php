<?php include 'data.php'; ?>
<?php include 'header.php'; ?>

<!-- HERO -->
<section class="inner-page-banner">
    <div class="container">
        <h1>Premium Hostels</h1>
        <p>Safe, Verified & Comfortable Student Living Spaces</p>
    </div>
</section>

<!-- HOSTEL LIST -->
<section class="section-light">
    <div class="container">

        <h2 class="section-title center">TOP HOSTEL OPTIONS</h2>

        <div class="card-grid three-col">

            <?php foreach ($hostels as $item): ?>
                <div class="image-card">

                    <!-- IMAGE -->
                    <div class="image-card-banner hostel-bg">
                        <span class="overlay-badge"><?= htmlspecialchars($item['tag']); ?></span>

                        <!-- Overlay text -->
                        <div class="image-overlay-text">
                            <h4><?= htmlspecialchars($item['name']); ?></h4>
                            <p><?= htmlspecialchars($item['location']); ?></p>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="image-card-body">

                        <p>
                            Comfortable hostel with modern amenities,
                            clean rooms, and student-friendly environment.
                        </p>

                        <div class="bottom-row">
                            <div>
                                <p class="price"><?= htmlspecialchars($item['price']); ?></p>
                            </div>

                            <a href="hostel-details.php?id=<?= urlencode($item['id']); ?>" class="btn btn-outline-dark">View Details</a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- WHY CHOOSE HOSTELS -->
<section class="section-white">
    <div class="container">

        <h2 class="section-title center">WHY CHOOSE OUR HOSTELS</h2>

        <div class="card-grid four-col">

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">🔒</div>
                </div>
                <div class="image-card-body">
                    <h3>Secure Living</h3>
                    <p>24/7 security and verified hostel listings.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">🛏️</div>
                </div>
                <div class="image-card-body">
                    <h3>Comfort Rooms</h3>
                    <p>Clean, spacious rooms designed for students.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">📶</div>
                </div>
                <div class="image-card-body">
                    <h3>Free WiFi</h3>
                    <p>High-speed internet for study and work.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">🍽️</div>
                </div>
                <div class="image-card-body">
                    <h3>Meal Options</h3>
                    <p>Optional tiffin services available.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-light">
    <div class="container">
        <div class="rewards-banner">

            <div class="rewards-left">
                <span class="mini-label">Nestify Hostels</span>

                <h3>Find Your <span>Perfect Stay</span></h3>
                <h4>Start Your <span>Student Journey</span></h4>

                <p>
                    Explore top-rated hostels near your college.
                    Safe, affordable, and comfortable living options.
                </p>

                <div class="rewards-buttons">
                    <a href="#top" class="btn btn-outline-gold">Explore More</a>
                    <a href="register.php" class="btn btn-gold">Book Now</a>
                </div>
            </div>

            <div class="rewards-right">
                <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1200&q=80" alt="Hostel">
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>