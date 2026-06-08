<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <title>Alfa Restaurant</title>
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrapper">
            <a href="index.html" class="brand" title="restaurant ordering system">
                <span class="brand-icon">AR</span>
                <span class="brand-text">Alfa Restaurant</span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="index.html" class="nav-link">Home</a>
                <a href="about.html" class="nav-link">About</a>
                <a href="product.html" class="nav-link">Menu</a>
                <a href="contact.html" class="nav-link">Contact</a>
                <a href="product.html" class="nav-link">Product Count :<span id="orderCount">0</span></a>
                <a href="login.html" class="btn btn-small login-link">Login</a>
            </nav>

        </div>
    </header>
<hr>
    <main>
        <section class="here-section">
            <div class="container hero-grid">
                <div class="hero-content">
                    <span class="eyebrow">Nagamaki ordering system</span>
                    <h1>Order your meals faster and prepare them at home</h1>
                    <p>Experience the convenience of ordering your favorite meals online and enjoy them in the comfort of your home. With our user-friendly platform, you can easily browse our menu, customize your orders, and have them delivered right to your doorstep.</p>
                    <div class="hero-actions">
                        <a href="about.html" class="btn ">Learn More</a>
                        <a href="product.html" class="btn btn-outline">View Products</a>
                    </div>
                </div>
                <div class="hero-card">
                    <img src="data:image/jpeg;base64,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" alt="An image of our restaurant office view">
                    <div class="floating-note">
                        <strong>You are welcome</strong>
                        <span>We are 24/7 ready to serve you!</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- End of hero section-->
        <!-- Start of Why us -->
        <section class = "section two-column">
            <div class="Container split-layout">
            <div>
                <span class= "eyebrow">Why Choose us</span>
                <h2>We are the best in the market</h2>
                <p>
                    We have been in the industry for over 10 years and have a proven track record of providing excellent service to our customers. Our team of experts is dedicated to ensuring that you receive the best possible experience when you choose us. We offer a wide range of services and products that are designed to meet your needs and exceed your expectations. Whether you are looking for a new product or need help with an existing one, we are here to help you every step of the way.
                </p>
                <h4>When you choose us, you choose excellence.</h4>
                <ul class = "check-list">
                    <li>Experience and expertise in the industry</li>
                    <li>Commitment to providing excellent service</li>
                    <li>Wide range of services and products</li>
                    <li>Dedicated team of experts</li>
                </ul>
            </div></div>

            <div class="info-panel">
                <h3>Core principles</h3>
                <p>
                    Our core principles are the foundation of our business and guide everything we do. We believe in honesty, integrity, and transparency in all of our interactions with customers, employees, and partners. We are committed to providing high-quality products and services that meet the needs of our customers while also being environmentally responsible. We value diversity and inclusivity and strive to create a welcoming and supportive environment for everyone who interacts with our company.
                </p>
                
            </div>

        </section>
        <!-- End of Why us -->
        <!-- Start of products section -->
         <section class = "section">
            <div class="container section-title">
                <span class="eyebrow">Our Products</span>
                <h2>We offer a wide range of products to meet your needs</h2>
                <p>
                    We offer a wide range of products that are designed to meet the needs of our customers. Our products are made from high-quality materials and are built to last. We have something for everyone, whether you are looking for a new gadget, a piece of furniture, or a household item. Our products are competitively priced and come with a satisfaction guarantee, so you can shop with confidence knowing that you are getting the best value for your money.
                </p>

            </div>
            <div class="container category-grid">
                <article class="category-card">
                    <span>🍔</span>
                    <h3>Burgers</h3>
                    <p>
                        Our burgers are made with 100% pure beef and are cooked to perfection. We offer a variety of toppings and sauces to customize your burger to your liking. Whether you prefer a classic cheeseburger or something more adventurous, we have something for everyone.
                    </p>
                </article>
                <article class="category-card">
                    <span>🍕</span>
                    <h3>Pizza</h3>
                    <p>
                        Our pizzas are made with fresh ingredients and are cooked in a traditional wood-fired oven. We offer a variety of toppings and crust options to create the perfect pizza for you. Whether you prefer a classic Margherita or something more unique, we have something for everyone.
                    </p>
                </article>
                <article class="category-card">
                    <span>🥗</span>
                    <h3>Salads</h3>
                    <p>
                        Our salads are made with fresh, locally sourced ingredients and are packed with flavor. We offer a variety of salad options, from classic Caesar to more unique combinations. Whether you are looking for a light lunch or a healthy dinner option, we have something for everyone.
                    </p>
            </div>

         </section>

    </main>
    <!-- End of main section -->
    <footer class="site-footer">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="index.html" class="brand-logo">
                    <span class="brand-icon">AR</span>
                    <span class="brand-name">Alfa Restaurant</span>
                </a>
                <p>Bringing the warmth of home-cooked flavors to your table since 2014. Order fresh, eat well, live better.</p>
                <div class="footer-hours-badge">
                    <span class="hours-dot"></span>
                    Open 24/7 — We never close
                </div>
                <div class="footer-social">
                    <a href="#" class="social-btn" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Twitter / X">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="YouTube">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"></path><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon></svg>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="product.html">Our Menu</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login / Sign Up</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="product.html">🍔 Burgers</a></li>
                    <li><a href="product.html">🍕 Pizzas</a></li>
                    <li><a href="product.html">🥗 Salads</a></li>
                    <li><a href="product.html">🍰 Desserts</a></li>
                    <li><a href="product.html">🥤 Drinks</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact Us</h4>
                <div class="footer-contact-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span>123 Flavor Street, Food City, FC 00100</span>
                </div>
                <div class="footer-contact-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    <span>+254 700 123 456</span>
                </div>
                <div class="footer-contact-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <span>hello@alfarestaurant.com</span>
                </div>

                <div class="footer-newsletter" style="margin-top: 1.25rem;">
                    <h4 style="margin-bottom: 0.5rem;">Newsletter</h4>
                    <p>Get weekly specials and new menu drops.</p>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Your email address" aria-label="Email for newsletter">
                        <button type="button">Subscribe</button>
                    </div>
                </div>
            </div>

        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <p>&copy; 2024 Alfa Restaurant. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </footer>
</body>
</html>