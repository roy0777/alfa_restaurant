<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
    <title>Document</title>

<style>
.login-section{
    min-height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:50px 20px;
    background:#f8f9fa;
}

.login-container{
    width:100%;
    max-width:400px;
    background:#ffffff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.login-container h2{
    text-align:center;
    margin-bottom:10px;
    color:#333;
}

.login-container p{
    text-align:center;
    color:#666;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    color:#444;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:15px;
    transition:0.3s;
}

.form-group input:focus{
    outline:none;
    border-color:#ff6b35;
}

.login-btn{
    width:100%;
    padding:12px;
    background:#ff6b35;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.login-btn:hover{
    background:#e85d2d;
}

.form-footer{
    text-align:center;
    margin-top:15px;
}

.form-footer a{
    color:#ff6b35;
    text-decoration:none;
}

.error{
    color:#d32f2f;
    text-align:center;
    margin-top:12px;
    font-size:14px;
}

.success{
    color:#2e7d32;
    text-align:center;
    margin-top:12px;
    font-size:14px;
}
</style>

</head>
<body>
    <header class="site-header">
        <div class="container nav-wrapper">
            <a href="index.php" class="brand" title="restaurant ordering system">
                <span class="brand-icon">AR</span>
                <span class="brand-text">Alfa Restaurant</span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="product.php" class="nav-link">Menu</a>
                <a href="contact.php" class="nav-link">Contact</a>
                <a href="product.php" class="nav-link">Product Count :<span id="orderCount">0</span></a>
                <a href="login.php" class="btn btn-small login-link">Login</a>
            </nav>

        </div>
    </header>
<main>
    <section class="login-section">
        <div class="login-container">
            <h2>Welcome back</h2>
            <p>To keep connected with us please login with your personal info</p>

            <form id="loginform">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Enter your password">
                </div>

                <button type="submit" class="login-btn">Login</button>

                <div id="message"></div>

                <div class="form-footer">
                    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                </div>
            </form>
        </div>
    </section>
</main>

<footer class="site-footer">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="index.php" class="brand-logo">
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="product.php">Our Menu</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="login.php">Login / Sign Up</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="product.php">🍔 Burgers</a></li>
                    <li><a href="product.php">🍕 Pizzas</a></li>
                    <li><a href="product.php">🥗 Salads</a></li>
                    <li><a href="product.php">🍰 Desserts</a></li>
                    <li><a href="product.php">🥤 Drinks</a></li>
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

<script>
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const message = document.getElementById("message");

    message.innerHTML = "";
    message.className = "";

    const emailPattern = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;

    if(email === "" || password === ""){
        message.textContent = "Please fill in all fields.";
        message.className = "error";
        return;
    }

    // if(!emailPattern.test(email)){
    //     message.textContent = "Please enter a valid email address.";
    //     message.className = "error";
    //     return;
    // }

    if(password.length < 6){
        message.textContent = "Password must be at least 6 characters long.";
        message.className = "error";
        return;
    }

    message.textContent = "Validation successful. Ready to submit!";
    message.className = "success";
});
</script>
</body>
</html>