<?php include 'data.php'; ?>
<?php include 'header.php'; ?>

<style>
/* =========================
   HERO ANIMATION
========================= */
.hero-reveal,
.hero-animate {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUp 1s ease forwards;
}

.delay-1 { animation-delay: 1.9s; }
.delay-2 { animation-delay: 2.3s; }
.delay-3 { animation-delay: 2.7s; }
.delay-4 { animation-delay: 3.0s; }

@keyframes fadeUp {
    0% {
        opacity: 0;
        transform: translateY(40px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================
   SCROLL ANIMATION
========================= */
.scroll-reveal .reveal-item,
.scroll-reveal > .container > h2,
.scroll-reveal > .container > p,
.scroll-reveal .cta-box {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease;
}

.scroll-reveal.active > .container > h2,
.scroll-reveal.active > .container > p,
.scroll-reveal .reveal-item.active,
.scroll-reveal.active .cta-box {
    opacity: 1;
    transform: translateY(0);
}

/* =========================
   PREMIUM EXTRA STYLING
========================= */
.stat-card {
    text-align: center;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.12);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-6px);
}

.testimonial-card {
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.63);
    transition: 0.3s;
}

.testimonial-card:hover {
    transform: translateY(-6px);
}

.cta-box {
    background: linear-gradient(135deg,#163055,#274874);
    color: black;
    padding: 50px;
    border-radius: 25px;
    text-align: center;
}

.cta-buttons {
    margin-top: 20px;
}
</style>

<section class="hero-modern" id="home">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-subtitle hero-reveal delay-1">SMART STUDENT LIVING STARTS HERE</p>

        <h1 class="hero-reveal delay-2">
            Find Safe Hostels, Reliable PGs<br>and Affordable Tiffin in One Place
        </h1>

        <p class="hero-animate delay-3">
            Nestify helps students discover trusted accommodation and food services when moving to a new city — faster, safer, and with more confidence.
        </p>

        <div class="hero-buttons hero-reveal delay-4">
            <a href="hostels.php" class="btn btn-gold">Explore Hostels</a>
            <a href="tiffin.php" class="btn btn-gold">View Tiffin</a>
        </div>
    </div>
</section>

<!-- REST CODE SAME (no change needed) -->

<script>
document.addEventListener("DOMContentLoaded", function () {
    const reveals = document.querySelectorAll(".scroll-reveal");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");

                const items = entry.target.querySelectorAll(".reveal-item");
                items.forEach((item, index) => {
                    item.style.transitionDelay = `${index * 0.12}s`;
                    item.classList.add("active");
                });
            }
        });
    }, { threshold: 0.18 });

    reveals.forEach((section) => observer.observe(section));
});
</script>



    <button class="hero-arrow hero-arrow-left">&#8596;</button>
    <button class="hero-arrow hero-arrow-right">&#8594;</button>
</section>

<section class="problem-section">
    <div class="container">
        <h2 class="problem-title">THE PROBLEM WE SOLVE</h2>
        <p class="problem-subtitle">Challenges students face when moving to a new city</p>

        <div class="problem-grid">
            <div class="problem-card">
                <div class="problem-icon">🏠</div>
                <h3>Difficulty Finding Safe Hostels</h3>
                <p>Students often struggle to find secure and verified hostels near their college or campus.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🏢</div>
                <h3>Reliable PG Accommodations</h3>
                <p>Finding trustworthy PG stays with proper facilities and honest pricing can be overwhelming.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🍽️</div>
                <h3>Affordable Home-Style Food</h3>
                <p>Students need simple, affordable, and healthy tiffin options near their stay.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🔍</div>
                <h3>Scattered Information</h3>
                <p>Accommodation and food details are usually scattered across different platforms and contacts.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🛡️</div>
                <h3>Trustworthy Decisions</h3>
                <p>Verified listings and genuine reviews help students make better and faster decisions.</p>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>500+</h3>
                <p>Students Helped</p>
            </div>
            <div class="stat-card">
                <h3>120+</h3>
                <p>Verified Hostels & PGs</p>
            </div>
            <div class="stat-card">
                <h3>80+</h3>
                <p>Tiffin Partners</p>
            </div>
            <div class="stat-card">
                <h3>20+</h3>
                <p>Student Locations</p>
            </div>
        </div>
    </div>
</section>

<section class="section-light" id="featured">
    <div class="container">
        <h2 class="section-title">FEATURED HOSTELS</h2>

        <div class="card-grid three-col">
            <?php foreach ($hostels as $item): ?>
                <div class="image-card">
                    <div class="image-card-banner hostel-bg">
                        <span class="overlay-badge"><?= htmlspecialchars($item['tag']); ?></span>
                        <div class="image-overlay-text">
                            <h4><?= htmlspecialchars($item['name']); ?></h4>
                            <p><?= htmlspecialchars($item['location']); ?></p>
                        </div>
                    </div>

                    <div class="image-card-body">
                        <h3><?= htmlspecialchars($item['name']); ?></h3>
                        <p><?= htmlspecialchars($item['location']); ?></p>
                        <p class="price"><?= htmlspecialchars($item['price']); ?></p>
                        <a href="hostels.php" class="btn btn-outline-dark">Explore More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <h2 class="section-title">TIFFIN SERVICES</h2>

        <div class="card-grid three-col">
            <div class="image-card service-style">
                <div class="image-card-banner service-banner">
                    <div class="service-icon-large">🍱</div>
                </div>
                <div class="image-card-body">
                    <h3>Basic Meal Plan</h3>
                    <p>Simple and affordable daily meals designed for students living away from home.</p>
                    <a href="tiffin.php" class="btn btn-outline-dark">Explore More</a>
                </div>
            </div>

            <div class="image-card service-style">
                <div class="image-card-banner service-banner">
                    <div class="service-icon-large">🥗</div>
                </div>
                <div class="image-card-body">
                    <h3>Healthy Food Options</h3>
                    <p>Nutritious home-style meals with balanced options for better health and energy.</p>
                    <a href="tiffin.php" class="btn btn-outline-dark">Explore More</a>
                </div>
            </div>

            <div class="image-card service-style">
                <div class="image-card-banner service-banner">
                    <div class="service-icon-large">🚚</div>
                </div>
                <div class="image-card-body">
                    <h3>Fast Delivery</h3>
                    <p>Timely tiffin delivery to hostels, PGs, and flats so students never miss a meal.</p>
                    <a href="tiffin.php" class="btn btn-outline-dark">Explore More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-light">
    <div class="container">
        <h2 class="section-title center">WHAT STUDENTS SAY</h2>

        <div class="card-grid three-col">
            <div class="testimonial-card">
                <p>"Nestify made it very easy to find a safe hostel near my college. The process felt simple and trustworthy."</p>
                <h4>Rahul Sharma</h4>
                <span>Engineering Student</span>
            </div>

            <div class="testimonial-card">
                <p>"I also found a tiffin service through Nestify. It saved me a lot of time in my first month in the city."</p>
                <h4>Priya Verma</h4>
                <span>BCA Student</span>
            </div>

            <div class="testimonial-card">
                <p>"The site looks clean, modern, and gives useful details. Much better than searching random listings."</p>
                <h4>Aman Khan</h4>
                <span>MBA Student</span>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <h2>Ready to Find Your Student Stay?</h2>
            <p>Explore verified hostels, trusted PGs, and affordable tiffin plans with Nestify.</p>
            <div class="cta-buttons">
                <a href="hostels.php" class="btn btn-gold">Find Hostel</a>
                <a href="register.php" class="btn btn-outline-dark">Create Account</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>