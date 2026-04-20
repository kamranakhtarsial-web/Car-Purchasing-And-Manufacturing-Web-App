<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoHub - Modern Car Purchasing</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --accent: #f59e0b;
            --dark: #1f2937;
            --light: #f3f4f6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            color: var(--dark);
            line-height: 1.6;
        }
        
        header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 10%;
            position: relative;
        }
        
        nav {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 2rem 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
        }
        
        .logo span {
            color: var(--accent);
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            color: var(--accent);
        }
        
        .hero {
            max-width: 600px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-button {
            display: inline-block;
            background-color: var(--accent);
            color: var(--dark);
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .search-bar {
            background-color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .search-bar select, .search-bar input {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            flex: 1;
            min-width: 200px;
        }
        
        section {
            padding: 6rem 10%;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .section-title p {
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background-color: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        
        .feature-card h3 {
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .inventory {
            background-color: var(--light);
        }
        
        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .car-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .car-image {
            height: 200px;
            overflow: hidden;
        }
        
        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .car-card:hover .car-image img {
            transform: scale(1.1);
        }
        
        .car-info {
            padding: 1.5rem;
        }
        
        .car-info h3 {
            margin-bottom: 0.5rem;
        }
        
        .car-price {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0.5rem 0;
        }
        
        .car-specs {
            display: flex;
            gap: 1rem;
            margin: 1rem 0;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .testimonials {
            text-align: center;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .testimonial-card {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .testimonial-text::before {
            content: '"';
            font-size: 3rem;
            color: var(--accent);
            opacity: 0.3;
            position: absolute;
            top: -20px;
            left: -10px;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .author-info h4 {
            margin-bottom: 0.2rem;
        }
        
        .author-info p {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            text-align: center;
            padding: 6rem 10%;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .cta-section p {
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }
        
        .white-button {
            background-color: white;
            color: var(--primary);
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            padding: 4rem 10% 2rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-column h3 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        
        .footer-column ul li a {
            color: #d1d5db;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-column ul li a:hover {
            color: var(--accent);
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
        }
        
        .social-links a {
            color: white;
            background-color: rgba(255,255,255,0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background-color: var(--accent);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #9ca3af;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            nav {
                padding: 1.5rem 5%;
            }
            
            section {
                padding: 4rem 5%;
            }
            
            .cta-section {
                padding: 4rem 5%;
            }
            
            footer {
                padding: 3rem 5% 2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">Auto<span>Hub</span></div>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#inventory">Inventory</a>
                <a href="#testimonials">Testimonials</a>
                <a href="car_maintenance_portal.php">Services Inquiry</a>
                <a href="adms/index.php" class="cta-button">Sign In</a>
            </div>
        </nav>
        
        <div class="hero">
            <h1>Find Your Dream Car With Ease</h1>
            <p>Browse thousands of new and used cars from trusted dealers nationwide. Get the best deals with our price match guarantee.</p>
            <a href="#inventory" class="cta-button">Browse Cars</a>
            
            <div class="search-bar">
                <select>
                    <option>Make</option>
                    <option>Toyota</option>
                    <option>Honda</option>
                    <option>Ford</option>
                    <option>BMW</option>
                </select>
                <select>
                    <option>Model</option>
                    <option>Camry</option>
                    <option>Civic</option>
                    <option>Mustang</option>
                    <option>X5</option>
                </select>
                <select>
                    <option>Price Range</option>
                    <option>Under $10,000</option>
                    <option>$10,000 - $20,000</option>
                    <option>$20,000 - $30,000</option>
                    <option>Over $30,000</option>
                </select>
                <button class="cta-button">Search</button>
            </div>
        </div>
    </header>
    
    <section id="features">
        <div class="section-title">
            <h2>Why Choose AutoHub</h2>
            <p>We've revolutionized the car buying experience with transparent pricing, no-haggle deals, and a seamless online process.</p>
        </div>
        
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-search-dollar"></i>
                </div>
                <h3>Transparent Pricing</h3>
                <p>See the full price upfront with no hidden fees. We show you what others paid for similar vehicles.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-car-side"></i>
                </div>
                <h3>Virtual Test Drives</h3>
                <p>Experience vehicles through immersive 360° tours and augmented reality before visiting a dealer.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Vehicle History Reports</h3>
                <p>Get free comprehensive history reports on every used vehicle including accident history and service records.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3>Financing Made Easy</h3>
                <p>Pre-qualify for financing without impacting your credit score and get competitive rates from our partners.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>Home Delivery</h3>
                <p>Have your purchased vehicle delivered to your doorstep with our contactless delivery option.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h3>7-Day Return Policy</h3>
                <p>Not satisfied? Return your vehicle within 7 days for a full refund, no questions asked.</p>
            </div>
        </div>
    </section>
    
    <section id="inventory" class="inventory">
        <div class="section-title">
            <h2>Featured Inventory</h2>
            <p>Browse our curated selection of quality vehicles from trusted dealers.</p>
        </div>
        
        <div class="car-grid">
            <div class="car-card">
                <div class="car-image">
                    <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Tesla Model 3">
                </div>
                <div class="car-info">
                    <h3>Tesla Model 3</h3>
                    <div class="car-price">$42,990</div>
                    <div class="car-specs">
                        <span><i class="fas fa-tachometer-alt"></i> 12,345 mi</span>
                        <span><i class="fas fa-car"></i> 2022</span>
                        <span><i class="fas fa-bolt"></i> Electric</span>
                    </div>
                    <a href="#" class="cta-button">View Details</a>
                </div>
            </div>
            
            <div class="car-card">
                <div class="car-image">
                    <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1283&q=80" alt="Ford Mustang">
                </div>
                <div class="car-info">
                    <h3>Ford Mustang GT</h3>
                    <div class="car-price">$36,750</div>
                    <div class="car-specs">
                        <span><i class="fas fa-tachometer-alt"></i> 8,900 mi</span>
                        <span><i class="fas fa-car"></i> 2021</span>
                        <span><i class="fas fa-gas-pump"></i> Gasoline</span>
                    </div>
                    <a href="#" class="cta-button">View Details</a>
                </div>
            </div>
            
            <div class="car-card">
                <div class="car-image">
                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Toyota RAV4">
                </div>
                <div class="car-info">
                    <h3>Toyota RAV4 Hybrid</h3>
                    <div class="car-price">$28,500</div>
                    <div class="car-specs">
                        <span><i class="fas fa-tachometer-alt"></i> 24,100 mi</span>
                        <span><i class="fas fa-car"></i> 2020</span>
                        <span><i class="fas fa-gas-pump"></i> Hybrid</span>
                    </div>
                    <a href="#" class="cta-button">View Details</a>
                </div>
            </div>
            
            <div class="car-card">
                <div class="car-image">
                    <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1124&q=80" alt="Mercedes-Benz GLC">
                </div>
                <div class="car-info">
                    <h3>Mercedes-Benz GLC 300</h3>
                    <div class="car-price">$39,800</div>
                    <div class="car-specs">
                        <span><i class="fas fa-tachometer-alt"></i> 18,750 mi</span>
                        <span><i class="fas fa-car"></i> 2021</span>
                        <span><i class="fas fa-gas-pump"></i> Gasoline</span>
                    </div>
                    <a href="#" class="cta-button">View Details</a>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <a href="#" class="cta-button">View All Inventory</a>
        </div>
    </section>
    
    <section id="testimonials" class="testimonials">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Don't just take our word for it. Here's what our satisfied customers have to say about their experience.</p>
        </div>
        
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="testimonial-text">
                    AutoHub made car buying so simple. I found my perfect car, got financing approved, and had it delivered to my home - all without stepping into a dealership!
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Johnson">
                    </div>
                    <div class="author-info">
                        <h4>Sarah Johnson</h4>
                        <p>San Francisco, CA</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    The price transparency was refreshing. No haggling, no surprises. I saved over $3,000 compared to what local dealers were offering for the same model.
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen">
                    </div>
                    <div class="author-info">
                        <h4>Michael Chen</h4>
                        <p>Austin, TX</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-text">
                    As a first-time car buyer, I was nervous about the process. AutoHub's team walked me through everything and found me a great car within my budget.
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Jessica Martinez">
                    </div>
                    <div class="author-info">
                        <h4>Jessica Martinez</h4>
                        <p>Chicago, IL</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="cta-section">
        <h2>Ready to Find Your Perfect Car?</h2>
        <p>Join thousands of happy customers who found their dream car through AutoHub. Start your search today with no obligation.</p>
        <a href="#" class="cta-button white-button">Get Started Now</a>
    </section>
    
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-column">
                <h3>AutoHub</h3>
                <p>Revolutionizing car buying with transparency, convenience, and customer-first service.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#inventory">Inventory</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#">How It Works</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Services</h3>
                <ul>
                    <li><a href="adms/index.php">Buy a Car</a></li>
                    <li><a href="adms/index.php">Sell Your Car</a></li>
                    <li><a href="adms/index.php">Financing</a></li>
                    <li><a href="adms/index.php">Trade-In</a></li>
                    <li><a href="adms/index.php">Car Research</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Auto Drive, Detroit, MI</li>
                    <li><i class="fas fa-phone"></i> (800) 555-AUTO</li>
                    <li><i class="fas fa-envelope"></i> info@autohub.com</li>
                    <li><i class="fas fa-clock"></i> Mon-Fri: 9AM-7PM EST</li>
                </ul>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2025 FYP-GCUF Layyah Campus. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>
</body>
</html>