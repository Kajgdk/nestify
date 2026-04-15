<?php include 'data.php'; ?>
<?php include 'header.php'; ?>

<section class="inner-page-banner">
    <div class="container">
        <h1>Premium Tiffin Services</h1>
        <p>Healthy, Hygienic & Affordable Meals Designed for Students</p>
    </div>
</section>

<section class="section-light">
    <div class="container">
        <h2 class="section-title center">CHOOSE YOUR MEAL PLAN</h2>

        <div class="card-grid three-col">
            <?php foreach ($tiffinPlans as $plan): ?>
                <div class="image-card">
                    <div class="image-card-banner" style="background-image:url('<?= htmlspecialchars($plan['image']); ?>')">
                        <span class="overlay-badge"><?= htmlspecialchars($plan['tag']); ?></span>
                    </div>

                    <div class="image-card-body">
                        <h3><?= htmlspecialchars($plan['name']); ?></h3>
                        <p><?= htmlspecialchars($plan['desc']); ?></p>

                        <div class="bottom-row">
                            <div>
                                <p class="price"><?= htmlspecialchars($plan['price']); ?></p>
                            </div>
                            <a href="login.php" class="btn btn-outline-dark">Choose Plan</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <h2 class="section-title center">DAILY MEAL MENU</h2>

        <div class="meal-toggle">
            <button class="meal-tab active" onclick="showMealPlan('veg')">🥦 Pure Veg</button>
            <button class="meal-tab" onclick="showMealPlan('nonveg')">🍗 Veg + Non-Veg</button>
            <button class="meal-tab" onclick="showMealPlan('custom')">📋 Custom Meal Plan</button>
        </div>

        <!-- Pure Veg -->
        <div class="meal-plan-box active" id="veg-plan">
            <div class="meal-grid">
                <div class="meal-card">
                    <h3>☕ Breakfast</h3>
                    <ul>
                        <li>✔ Idli (4 pcs) + Sambar + Chutney</li>
                        <li>✔ Paneer Paratha (2) + Curd</li>
                        <li>✔ Poha + Sev + Tea</li>
                        <li>✔ Upma + Coconut Chutney</li>
                        <li>✔ Dosa (Masala) + Sambar</li>
                    </ul>
                    <div class="meal-price">₹40/day</div>
                </div>

                <div class="meal-card">
                    <h3>🍴 Lunch</h3>
                    <ul>
                        <li>✔ Rice + Dal + 2 Rotis + Sabzi</li>
                        <li>✔ Jeera Rice + Dal Tadka + Salad</li>
                        <li>✔ Rajma Chawal + Pickle</li>
                        <li>✔ Dal Makhani + Plain Paratha</li>
                        <li>✔ Veg Biryani + Raita</li>
                    </ul>
                    <div class="meal-price">₹60/day</div>
                </div>

                <div class="meal-card">
                    <h3>🌙 Dinner</h3>
                    <ul>
                        <li>✔ 3 Rotis + Dal + Mix Veg</li>
                        <li>✔ Pulao + Curd + Papad</li>
                        <li>✔ Kadhi Chawal + Salad</li>
                        <li>✔ Roti + Paneer + Rice</li>
                        <li>✔ Rice + Dal + Fried Papad</li>
                    </ul>
                    <div class="meal-price">₹55/day</div>
                </div>
            </div>
        </div>

        <!-- Veg + Non-Veg -->
        <div class="meal-plan-box" id="nonveg-plan">
            <div class="meal-grid">
                <div class="meal-card">
                    <h3>☕ Breakfast</h3>
                    <ul>
                        <li>✔ Omelette + Bread + Tea</li>
                        <li>✔ Egg Bhurji + Paratha</li>
                        <li>✔ Veg Sandwich + Boiled Egg</li>
                        <li>✔ Poha + Egg Curry</li>
                        <li>✔ Chicken Sandwich + Juice</li>
                    </ul>
                    <div class="meal-price">₹55/day</div>
                </div>

                <div class="meal-card">
                    <h3>🍴 Lunch</h3>
                    <ul>
                        <li>✔ Rice + Dal + Chicken Curry</li>
                        <li>✔ 2 Rotis + Egg Curry + Salad</li>
                        <li>✔ Chicken Biryani + Raita</li>
                        <li>✔ Jeera Rice + Butter Chicken</li>
                        <li>✔ Rice + Fish Curry + Salad</li>
                    </ul>
                    <div class="meal-price">₹85/day</div>
                </div>

                <div class="meal-card">
                    <h3>🌙 Dinner</h3>
                    <ul>
                        <li>✔ 3 Rotis + Chicken Masala</li>
                        <li>✔ Egg Curry + Rice + Salad</li>
                        <li>✔ Chicken Pulao + Curd</li>
                        <li>✔ Fish Curry + Rice</li>
                        <li>✔ Roti + Paneer + Egg Bhurji</li>
                    </ul>
                    <div class="meal-price">₹80/day</div>
                </div>
            </div>
        </div>

        <!-- Custom Plan -->
        <div class="meal-plan-box" id="custom-plan">
            <div class="meal-grid">
                <div class="meal-card">
                    <h3>☕ Breakfast</h3>
                    <ul>
                        <li>✔ Choose any 2 breakfast items</li>
                        <li>✔ Add tea / coffee / juice</li>
                        <li>✔ Optional fruit bowl available</li>
                        <li>✔ Extra protein add-on</li>
                        <li>✔ Weekly rotating menu</li>
                    </ul>
                    <div class="meal-price">From ₹50/day</div>
                </div>

                <div class="meal-card">
                    <h3>🍴 Lunch</h3>
                    <ul>
                        <li>✔ Select veg or non-veg base</li>
                        <li>✔ Choose rice / roti combo</li>
                        <li>✔ Add salad / curd / dessert</li>
                        <li>✔ Customize spice level</li>
                        <li>✔ Flexible weekly preferences</li>
                    </ul>
                    <div class="meal-price">From ₹90/day</div>
                </div>

                <div class="meal-card">
                    <h3>🌙 Dinner</h3>
                    <ul>
                        <li>✔ Light or full dinner options</li>
                        <li>✔ Protein-rich healthy meals</li>
                        <li>✔ Jain / low-oil options</li>
                        <li>✔ Personal diet-based combinations</li>
                        <li>✔ Monthly subscription available</li>
                    </ul>
                    <div class="meal-price">From ₹85/day</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-white">
    <div class="container">
        <h2 class="section-title center">WHY STUDENTS LOVE US</h2>

        <div class="card-grid four-col">
            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">🍽️</div>
                </div>
                <div class="image-card-body">
                    <h3>Home Taste</h3>
                    <p>Authentic home-style food made fresh daily.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">🧼</div>
                </div>
                <div class="image-card-body">
                    <h3>Hygienic</h3>
                    <p>Prepared in clean kitchens with safety standards.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">⚡</div>
                </div>
                <div class="image-card-body">
                    <h3>Quick Delivery</h3>
                    <p>On-time delivery every day without delay.</p>
                </div>
            </div>

            <div class="service-style image-card">
                <div class="image-card-banner service-style">
                    <div class="service-icon-large">💰</div>
                </div>
                <div class="image-card-body">
                    <h3>Affordable</h3>
                    <p>Best pricing for students without compromising quality.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-light">
    <div class="container">
        <div class="rewards-banner">
            <div class="rewards-left">
                <span class="mini-label">Nestify Meals</span>
                <h3>Enjoy <span>Healthy Living</span></h3>
                <h4>With <span>Affordable Plans</span></h4>
                <p>
                    Join thousands of students enjoying daily fresh meals with
                    flexible monthly plans and discounts.
                </p>
                <div class="rewards-buttons">
                    <a href="#top" class="btn btn-outline-gold">View Plans</a>
                    <a href="register.php" class="btn btn-gold">Subscribe Now</a>
                </div>
            </div>

            <div class="rewards-right">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80" alt="Nestify Meals">
            </div>
        </div>
    </div>
</section>

<script>
function showMealPlan(type) {
    const tabs = document.querySelectorAll('.meal-tab');
    const plans = document.querySelectorAll('.meal-plan-box');

    tabs.forEach(tab => tab.classList.remove('active'));
    plans.forEach(plan => plan.classList.remove('active'));

    if (type === 'veg') {
        document.querySelector('#veg-plan').classList.add('active');
        tabs[0].classList.add('active');
    } else if (type === 'nonveg') {
        document.querySelector('#nonveg-plan').classList.add('active');
        tabs[1].classList.add('active');
    } else if (type === 'custom') {
        document.querySelector('#custom-plan').classList.add('active');
        tabs[2].classList.add('active');
    }
}
</script>

<?php include 'footer.php'; ?>