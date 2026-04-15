<?php include 'header.php'; ?>

<section class="inner-page-banner">
    <div class="container">
        <h1>Feedback</h1>
        <p>Share your experience with Nestify.</p>
    </div>
</section>

<section class="section-light">
    <div class="container">
        <div class="feedback-box">

            <form class="feedback-form" method="post">

                <!-- Name -->
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>

                <!-- ⭐ Rating -->
                <div class="form-group">
    <label>Your Rating</label>

    <div class="star-rating">
              <input type="radio" name="rating" id="star5" value="5">
              <label for="star5">★</label>

              <input type="radio" name="rating" id="star4" value="4">
              <label for="star4">★</label>

              <input type="radio" name="rating" id="star3" value="3">
              <label for="star3">★</label>

              <input type="radio" name="rating" id="star2" value="2">
              <label for="star2">★</label>

              <input type="radio" name="rating" id="star1" value="1">
              <label for="star1">★</label>
         </div>

</div>

                <!-- Review Title -->
                <div class="form-group">
                    <label>Review Title</label>
                    <input type="text" name="title" placeholder="Short review title" required>
                </div>

                <!-- Feedback -->
                <div class="form-group">
                    <label>Your Feedback</label>
                    <textarea name="feedback" rows="6" placeholder="Write your feedback" required></textarea>
                </div>

                <button type="submit" class="btn btn-gold">Submit Review</button>

            </form>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>