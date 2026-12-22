<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarmac</title>
    <meta name="title" content="Hardbyte Marketing - Digital Marketing Agency">
    <meta name="description" content="Boost your online presence with Hardbyte Marketing - a leading digital marketing agency offering website development, SEO, social media marketing and more">
    <meta property="og:title" content="Hardbyte Marketing - Digital Marketing Agency">
    <meta property="og:description" content="Boost your online presence with Hardbyte Marketing - a leading digital marketing agency offering website development, SEO, social media marketing and more">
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
                        <a href="/">home</a>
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
        <!-- head section -->
        <section class="home" id="home" data-page="tarmac">
            <h1 class="heading">Tarmac</h1>
            <button class="slidebtn prevbtn" id="prevBtn">‹</button>
            <button class="slidebtn nextbtn" id="nextBtn">›</button>
        </section>
        <!-- head section end -->

        <!-- about section -->
        <section class="about" id="about">
            <div class="box-container">
                <div class="box">
                    <h1 class="heading">Tarmac Driveway Specialists in Gloucestershire</h1>
                    <p>CGF is your trusted partner for creating impeccable tarmac driveways that enhance the allure of your property. With our expertise and attention to detail, we bring your vision to fruition, crafting bespoke designs that exude sophistication and durability.</p>
                    <p>Our cost-effective solutions promise both quality and affordability, ensuring that you get a stunning driveway without exceeding your budget. From precise tarmac application to seamless finishing touches, our skilled team delivers superior results.</p>
                    <p>Contact us today for a free no-obligation quote</p>
                </div>
            </div>
        </section>
        <!-- about section end -->

        <!-- info section -->
        <section class="info" id="info" style="background: url('/images/tarmacinfo.jpg'); background-size: cover; background-position: center;">
            <div class="box-container">
                <div class="box">
                    <h1>our tarmac driveways</h1>
                    <p>At CGF, we're proud to offer top-tier tarmac driveway installations throughout Gloucester, Cheltenham, and nearby regions.</p>
                    <p>Committed to excellence, CGF meticulously executes every tarmac project with premium materials, ensuring unparalleled quality and durability for your driveway.</p>
                    <p>With CGF, rest assured that your tarmac driveway will not only enhance the aesthetics of your property but also withstand the test of time with unmatched resilience.</p>
                </div>
            </div>
        </section>
        <!-- info section end -->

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
    <script src="/script.js"></script>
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
