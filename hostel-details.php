<?php
include 'data.php';
include 'header.php';

$hostelId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$hostel = null;

foreach ($hostels as $item) {
    if ((int)$item['id'] === $hostelId) {
        $hostel = $item;
        break;
    }
}
?>

<?php if (!$hostel): ?>
<section class="inner-page-banner">
    <div class="container">
        <h1>Hostel Not Found</h1>
        <p>The hostel you are looking for does not exist.</p>
    </div>
</section>
<?php include 'footer.php'; exit; ?>
<?php endif; ?>

<section class="hostel-detail-hero" style="background-image: url('<?= htmlspecialchars($hostel['image']); ?>');">
    <div class="hostel-detail-overlay"></div>
    <div class="container hostel-detail-hero-content">
        <span class="detail-badge"><?= htmlspecialchars($hostel['tag']); ?></span>
        <h1><?= htmlspecialchars($hostel['name']); ?></h1>
        <p><?= htmlspecialchars($hostel['location']); ?></p>
    </div>
</section>

<section class="hostel-detail-section">
    <div class="container hostel-detail-layout">

        <div class="hostel-detail-main">

            <div class="detail-box">
                <h2>About This Hostel</h2>
                <p><?= htmlspecialchars($hostel['desc']); ?></p>
            </div>

            <div class="detail-box">
                <h2>Amenities</h2>
                <div class="amenities-list">
                    <div class="amenity-card">🛏️ <span><?= htmlspecialchars($hostel['room_type']); ?></span></div>
                    <div class="amenity-card">🍽️ <span><?= htmlspecialchars($hostel['food']); ?></span></div>
                    <div class="amenity-card">📶 <span><?= htmlspecialchars($hostel['wifi']); ?></span></div>
                    <div class="amenity-card">🔒 <span><?= htmlspecialchars($hostel['security']); ?></span></div>
                </div>
            </div>

            <div class="detail-box">
                <h2>Why Students Like It</h2>
                <div class="feature-points">
                    <div class="feature-point">✔ Verified and student-friendly property</div>
                    <div class="feature-point">✔ Budget-friendly monthly pricing</div>
                    <div class="feature-point">✔ Good location near study areas</div>
                    <div class="feature-point">✔ Suitable for long-term student stay</div>
                </div>
            </div>

            <div class="detail-box">
                <h2>Quick Comparison</h2>
                <div class="detail-table-wrap">
                    <table class="detail-table">
                        <tr>
                            <th>Feature</th>
                            <th>Details</th>
                        </tr>
                        <tr>
                            <td>Room Type</td>
                            <td><?= htmlspecialchars($hostel['room_type']); ?></td>
                        </tr>
                        <tr>
                            <td>Food</td>
                            <td><?= htmlspecialchars($hostel['food']); ?></td>
                        </tr>
                        <tr>
                            <td>WiFi</td>
                            <td><?= htmlspecialchars($hostel['wifi']); ?></td>
                        </tr>
                        <tr>
                            <td>Security</td>
                            <td><?= htmlspecialchars($hostel['security']); ?></td>
                        </tr>
                        <tr>
                            <td>Location</td>
                            <td><?= htmlspecialchars($hostel['location']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>

        <aside class="hostel-detail-side">
            <div class="price-card">

                <div class="price-top">
                    <h3><?= htmlspecialchars($hostel['price']); ?></h3>
                    <p>Starting monthly rent</p>
                </div>

                <div class="coupon-box">
                    <label for="coupon">Apply Coupon Code</label>
                    <div class="coupon-row">
                        <input type="text" id="coupon" placeholder="Enter coupon code">
                        <button type="button" class="coupon-btn">Apply</button>
                    </div>
                    <small>Try code: <strong>NEST1000</strong></small>
                </div>

                <div class="price-breakdown">
                    <div class="price-line">
                        <span>Monthly Rent</span>
                        <span><?= htmlspecialchars($hostel['price']); ?></span>
                    </div>
                    <div class="price-line">
                        <span>Security Deposit</span>
                        <span>₹2,000</span>
                    </div>
                    <div class="price-line">
                        <span>Booking Fee</span>
                        <span>₹499</span>
                    </div>
                    <div class="price-line discount-line">
                        <span>Discount</span>
                        <span>- ₹1,000</span>
                    </div>
                    <div class="price-line total-line">
                        <span>Total to Pay</span>
                        <span>₹7,699</span>
                    </div>
                </div>

                <a href="register.php?hostel=<?= urlencode($hostel['name']); ?>" class="btn btn-gold full-btn">Book Now</a>
                <a href="hostels.php" class="btn btn-outline-dark full-btn">Back to Hostels</a>

                <div class="trust-list">
                    <div>✔ Verified Property</div>
                    <div>✔ No Hidden Charges</div>
                    <div>✔ Quick Response</div>
                    <div>✔ Student Friendly Support</div>
                </div>

            </div>
        </aside>

    </div>
</section>

<section class="section-light">
    <div class="container">
        <h2 class="section-title center">SIMILAR HOSTELS</h2>

        <div class="card-grid three-col">
            <?php foreach ($hostels as $item): ?>
                <?php if ((int)$item['id'] !== (int)$hostel['id']): ?>
                    <div class="image-card">
                        <div class="image-card-banner" style="background-image:url('<?= htmlspecialchars($item['image']); ?>')">
                            <span class="overlay-badge"><?= htmlspecialchars($item['tag']); ?></span>
                            <div class="image-overlay-text">
                                <h4><?= htmlspecialchars($item['name']); ?></h4>
                                <p><?= htmlspecialchars($item['location']); ?></p>
                            </div>
                        </div>
                        <div class="image-card-body">
                            <p class="price"><?= htmlspecialchars($item['price']); ?></p>
                            <a href="hostel-details.php?id=<?= urlencode($item['id']); ?>" class="btn btn-outline-dark">View Details</a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const applyBtn = document.querySelector(".coupon-btn");
    const couponInput = document.querySelector("#coupon");

    if (applyBtn && couponInput) {
        applyBtn.addEventListener("click", function () {
            const code = couponInput.value.trim().toUpperCase();

            if (code === "NEST1000") {
                alert("Coupon applied successfully: ₹1000 discount");
            } else if (code === "") {
                alert("Please enter a coupon code");
            } else {
                alert("Invalid coupon code");
            }
        });
    }
});
</script>

<?php include 'footer.php'; ?>