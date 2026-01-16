<?php
    $currentPage = 'offers';
    include "header.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .offer-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
        }
        .offer-card {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
            padding: 15px;
        }
        .offer-card h3 {
            margin-top: 0;
        }
        .offer-card p {
            margin-bottom: 10px;
        }
        .offer-card .btn {
            width: 100%;
        }
    </style>

    <title>Restar-Amusement Park - Offers</title>

    <!-- Fav Icon -->
    <link rel="icon" href="assets/images/amusement-park.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link href="assets/css/font-awesome-all.css" rel="stylesheet">
    <link href="assets/css/flaticon.css" rel="stylesheet">
    <link href="assets/css/owl.css" rel="stylesheet">
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link href="assets/css/color.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">
</head>

<body>
    <div class="boxed_wrapper">
        <!-- preloader -->
        <div class="loader-wrap">
            <div class="preloader">
                <div id="handle-preloader" class="handle-preloader about-page-2">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="r" class="letters-loading">r</span>
                            <span data-text-preloader="e" class="letters-loading">e</span>
                            <span data-text-preloader="s" class="letters-loading">s</span>
                            <span data-text-preloader="t" class="letters-loading">t</span>
                            <span data-text-preloader="a" class="letters-loading">a</span>
                            <span data-text-preloader="r" class="letters-loading">r</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- preloader end -->

        <!-- Page Title -->
        <section class="page-title">
            <div class="img-wrap parallax-demo-1">
                <div class="parallax-inner back-img" style="background-image: url(assets/images/gallery/resort/1.PNG);"></div>
            </div>
            <div class="auto-container">
                <div class="content-box">
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Offers</li>
                    </ul>
                    <div class="title">
                        <h1>Special Offers</h1>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- Offers Section -->
        <section class="offers-section sec-pad">
            <div class="auto-container">
                <div class="sec-title centred">
                    <h2>Exclusive Offers</h2>
                </div>
                <div class="row">
                    <!-- Offer 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="offer-card">
                            <img src="assets/images/gallery/offers/offer-1.jpg" alt="Offer 1" class="offer-image">
                            <h3>Family Fun Package</h3>
                            <p>Enjoy a full day at the park with your family at a discounted rate. Includes entry tickets, meals, and access to all rides.</p>
                            <p><strong>Price:</strong> ₹5000</p>
                            <a href="#booking-section" class="theme-btn btn-one" onclick="scrollToSection()">Book Now</a>
                        </div>
                    </div>
                    <!-- Offer 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="offer-card">
                            <img src="assets/images/gallery/offers/offer-2.jpg" alt="Offer 2" class="offer-image">
                            <h3>Weekend Getaway</h3>
                            <p>Spend your weekend at our resort and enjoy unlimited access to the amusement park. Includes accommodation and meals.</p>
                            <p><strong>Price:</strong> ₹12000</p>
                            <a href="#booking-section" class="theme-btn btn-one" onclick="scrollToSection()">Book Now</a>
                        </div>
                    </div>
                    <!-- Offer 3 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="offer-card">
                            <img src="assets/images/gallery/offers/offer-3.jpg" alt="Offer 3" class="offer-image">
                            <h3>Adventure Lover's Deal</h3>
                            <p>Get access to all adventure rides and activities at a special price.</p>
                            <p><strong>Price:</strong> ₹3000</p>
                            <a href="#booking-section" class="theme-btn btn-one" onclick="scrollToSection()">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Offers Section -->

        <!-- Booking Section -->
        <section class="contact-section centred" id="booking-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-xl-8 col-lg-12 offset-xl-2 big-column">
                        <div class="sec-title centred">
                            <h2>BOOK YOUR OFFER</h2>
                        </div>
                        <div class="form-inner text-left">
                            <form method="post" action="" id="booking-form" class="default-form" novalidate="novalidate" onsubmit="return validateForm()">
                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="text" name="fname" placeholder="First Name" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="text" name="lname" placeholder="Last Name" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="email" name="email" placeholder="Email" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="text" name="phone" placeholder="Phone" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <label for="offer">Offers</label>&nbsp; 
                                        <select name="offer">
                                            <option value="">Select Offer</option>
                                            <option value="Family Fun Package">Family Fun Package</option>
                                            <option value="Weekend Getaway">Weekend Getaway</option>
                                            <option value="Adventure Lover's Deal">Adventure Lover's Deal</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6  col-md-12 col-sm-12 form-group">
                                        <input type="text" class="form-control text-font" name="number" id="phone" maxlength="10" placeholder="Number Of Person" required>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn text-center">
                                        <button type="submit" class="theme-btn btn-one" name="add">Book Now</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Booking Section -->

        <!-- Footer -->
        <?php include "footer.php"; ?>
        <!-- End Footer -->

        <!-- scroll to top -->
        <button class="scroll-top scroll-to-target" data-target="html">
            <i class="fal fa-long-arrow-up"></i>
        </button>
    </div>

    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/parallax.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/ap   pear.js"></script>
    <script src="assets/js/scrollbar.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>
    <script>
        function scrollToSection() {
            var bookingSection = document.getElementById('booking-section');
            if (bookingSection) {
                bookingSection.scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html>