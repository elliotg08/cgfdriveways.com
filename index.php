<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGF Driveway Refurbishments</title>
    <meta name="title" content="CGF Driveway Refurbishments">
    <meta name="description" content="Transform your driveway with CGF. From repairs to complete makeovers, trust us to enhance your driveway with quality craftsmanship and attention to detail">
    <meta property="og:title" content="CGF Driveway Refurbishments">
    <meta property="og:description" content="Transform your driveway with CGF. From repairs to complete makeovers, trust us to enhance your driveway with quality craftsmanship and attention to detail">
    <meta property="og:type" content="website">
    <link rel="canonical" href="https://www.cgfdriveways.com"/>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body>
    <!-- header section -->
    <header class="header">
        <a href="/" class="logo">
            <img src="/images/logo-black.png" class="logo-image" alt="">
            <p class="logo-text">CGF Driveway Refurbishments</p>
        </a>
        <nav class="navbar">
            <div class="hamburger-menu">
                <div class="bar"></div>
            </div>
            <div class="links">
                <ul>
                    <li>
                        <a href="#">home</a>
                    </li>
                    <li>
                        <a href="/driveways">driveways</a>
                    </li>
                    <li>
                        <a href="/patios">patios</a>
                    </li>
                    <li>
                        <a href="/decking">decking</a>
                    </li>
                    <li>
                        <a href="/blockpaving">block paving</a>
                    </li>
                    <li>
                        <a href="/tarmac">tarmac</a>
                    </li>
                    <li>
                        <a href="/#contact">contact</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- header section end -->
    <main>
        <!-- home section -->
        <section class="home main" id="home" data-page="home">
            <h1>Driveway Dreams Delivered</h1>
            <p>Professional driveways in Gloucestershire</p>
            <a href="/#services" class="btn">learn more</a>
            <button class="slidebtn prevbtn" id="prevBtn">‹</button>
            <button class="slidebtn nextbtn" id="nextBtn">›</button>
        </section>
        <!-- home section end -->

        <!-- about section -->
        <section class="about" id="about">
            <div class="box-container">
                <div class="box">
                    <h1 class="heading">Driveway Refurbishment in Gloucestershire</h1>
                    <p>CGF is a locally owned and operated family business serving Gloucester, Cheltenham, and nearby areas. Our top priority is delivering premium refreshment and cleaning services at the most affordable prices. We're passionate about meeting your driveway, decking, and patio needs with excellence.</p>
                    <p>Contact us today for a free no-obligation quote</p>
                </div>
            </div>
        </section>
        <!-- about section end -->

        <!-- services section -->
        <section class="services" id="services">
            <h1 class="heading">Our Services</h1>
            <div class="box-container">
                <div class="box" style="background-image: url('/images/driveways.jpg');">
                    <h3>driveways</h3>
                    <a href="/driveways" class="btn">learn more</a>
                </div>
                <div class="box" style="background-image: url('/images/patios.jpg');">
                    <h3>patios</h3>
                    <a href="/patios" class="btn">learn more</a>
                </div>
                <div class="box" style="background-image: url('/images/decking.jpg');">
                    <h3>decking</h3>
                    <a href="/decking" class="btn">learn more</a>
                </div>
                <div class="box" style="background-image: url('/images/blockpaving.jpg');">
                    <h3>block paving</h3>
                    <a href="/blockpaving" class="btn">learn more</a>
                </div>
                <div class="box" style="background-image: url('/images/tarmac.jpg');">
                    <h3>tarmac</h3>
                    <a href="/tarmac" class="btn">learn more</a>
                </div>
                <div class="box" style="background-image: url('/images/pressurewashing.jpg');">
                    <h3>pressure washing</h3>
                    <a class="btn">unavailable</a>
                </div>
            </div>
        </section>
        <!-- services section end -->

        <!-- contact section -->
        <section class="contact" id="contact">
            <h1 class="heading">Contact Us</h1>
            <div class="box-container">
                <div class="box">
                    <h3>call us</h3>
                    <p>+44 7700 900000</p>
                    <h3>email us</h3>
                    <p>contact@cgfdriveways.com</p>
                </div>
                <form method="POST" action="mail.php" onsubmit="return submitted()">
                    <div class="inputBox">
                        <input class="input" type="text" name="name" placeholder="Name">
                        <input class="input" type="text" name="phone" placeholder="Phone Number">
                    </div>
                    <input class="input" type="email" name="email" placeholder="Email">
                    <textarea name="message" placeholder="Message"></textarea>
                    <div class="cf-turnstile" data-sitekey="<?php echo htmlspecialchars(getenv('TURNSTILE_SITE_KEY') ?: ''); ?>" data-theme="light"></div>
                    <?php
                        if (isset($_GET['success'])) {
                            echo '<p>Sent successfully!</p>';
                        }
                        if (isset($_GET['error'])) {
                            echo '<p>An error occurred, please try again.</p>';
                        }
                    ?>
                    <input type="submit" value="submit" class="btn">
                </form>
            </div>
        </section>
        <!-- contact section end -->
    </main>
        <!-- footer -->
        <footer class="footer">
            <div class="copyright">
                <p>
                    &copy;2024 CGF Driveway Refurbishments
                </p>
            </div>
            <div class="follow">
                <p>Designed and Developed by Hardbyte Marketing</p>
            </div>
        </footer>
        <!-- footer end -->
    <script src="script.js"></script>
    <script>
        let formSubmitted = false;
        function submitted() {
            if (formSubmitted) {
                return false;
            }
            formSubmitted = true;
            return true;
        }
    </script>
</body>
