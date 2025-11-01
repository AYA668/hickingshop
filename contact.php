<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact - Let's Go Hike</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
   
</head>
<body>
<div class="container">

    <!-- HEADER HERO -->
    <section class="hero-section">
        <header>
            <div class="logo">
                <img alt="Logo" src="images/logo.png">
            </div>
            <nav>
                <ul>
                     <li><a href="acceuil.php">HOME</a></li>
                    <li><a href="produit.php">PRODUCT</a></li>
                    
                    <li><a href="about.php">ABOUT</a></li>
                    <li><a href="contact.php">CONTACT</a></li>
                </ul>
            </nav>
        </header>
        <div class="hero-content">
            <div class="hero-left">
                <h1>CONTACT US</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus lacinia odio vitae vestibulum
                    vestibulum.</p>
                <button>ORDER NOW</button>
            </div>
            </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="contact-section">
        
        <div class="contact-bg"></div>
        <div class="contact-container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2>GET IN TOUCH</h2>
                    <p>Ready for your next adventure? We're here to help you plan the perfect hiking experience. Reach out to us for bookings, questions, or just to chat about your next mountain conquest!</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-text">
                                <h3>Visit Us</h3>
                                <p>123 Mountain Trail, Adventure City, AC 12345</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-text">
                                <h3>Call Us</h3>
                                <p>+1 (555) 123-HIKE</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">✉️</div>
                            <div class="contact-text">
                                <h3>Email Us</h3>
                                <p>info@letsgohike.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">⏰</div>
                            <div class="contact-text">
                                <h3>Office Hours</h3>
                                <p>Mon - Fri: 8AM - 6PM<br>Sat - Sun: 9AM - 5PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <h3>Send us a Message</h3>
                    <form onsubmit="return handleFormSubmit(event);">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a topic</option>
                                <option value="booking">Hiking Tour Booking</option>
                                <option value="guide">Tour Guide Services</option>
                                <option value="equipment">Equipment Rental</option>
                                <option value="group">Group Bookings</option>
                                <option value="other">Other Inquiry</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" placeholder="Tell us about your hiking plans, questions, or how we can help you..." required></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

        <section class="subscribe-section">
        <div class="subscribe-bg"></div>
        <h2>SUBSCRIBE</h2>
        <p class="subscribe-desc">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus lacinia odio vitae vestibulum vestibulum.
        </p>
        <form class="subscribe-form" onsubmit="return false;">
            <input placeholder="Your Email" required type="email">
            <button type="submit">SUBSCRIBE</button>
        </form>
    </section>
    <!-- FOOTER -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <div class="footer-title">Let's Go Hike</div>
                <div class="footer-desc">
                    Your adventure starts here. Join us for unforgettable hiking experiences and discover the beauty of nature with expert guides.
                </div>
                <div class="footer-socials">
                    <a href="#"><img alt="Instagram" src="images/icon instq.png"></a>
                    <a href="#"><img alt="Facebook" src="images/Facebook.png"></a>
                    <a href="#"><img alt="Twitter" src="images/Twitter.png"></a>
                    <a href="#"><img alt="WhatsApp" src="images/WhatsApp.png"></a>
                </div>
            </div>
            <div class="footer-col">
                <div class="footer-list-title">About</div>
                <ul>
                    <li><a href="#">History</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Brand Guidelines</a></li>
                    <li><a href="#">Terms &amp; Condition</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <div class="footer-list-title">Services</div>
                <ul>
                    <li><a href="#">Hiking Tours</a></li>
                    <li><a href="#">Equipment Rental</a></li>
                    <li><a href="#">Group Bookings</a></li>
                    <li><a href="#">Tour Guides</a></li>
                    <li><a href="#">Safety Training</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <div class="footer-list-title">Support</div>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Booking Help</a></li>
                </ul>
            </div>
        </div>
    </footer>
</div>

<script>
    function handleFormSubmit(event) {
        event.preventDefault();
        
        // Get form data
        const formData = new FormData(event.target);
        const data = Object.fromEntries(formData);
        
        // Simple validation
        if (!data.firstName || !data.lastName || !data.email || !data.message) {
            alert('Please fill in all required fields.');
            return false;
        }
        
        // Simulate form submission
        const submitBtn = event.target.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        
        submitBtn.textContent = 'SENDING...';
        submitBtn.disabled = true;
        
        setTimeout(() => {
            alert('Thank you for your message! We\'ll get back to you within 24 hours.');
            event.target.reset();
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }, 2000);
        
        return false;
    }
</script>
</body>
</html>