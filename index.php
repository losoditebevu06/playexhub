<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayexHub - Interior Design Solutions | Transform Your Space</title>
    <meta name="description" content="PlayexHub offers professional interior design services to transform your home and office spaces. Our expert team creates beautiful, functional environments tailored to your lifestyle. Click here to continue exploring our comprehensive design solutions and discover how we can enhance your living spaces.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .nav-container-px847 {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-kx923 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-qw456 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ecf0f1;
        }

        .nav-menu-rt789 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-item-zx234 a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-item-zx234 a:hover {
            color: #3498db;
        }

        .hero-section-mn567 {
            background: linear-gradient(rgba(52, 73, 94, 0.8), rgba(44, 62, 80, 0.8)), url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-bg891 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-vf345 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-nh678 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-jk123 {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .cta-button-jk123:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .services-section-lp456 {
            padding: 80px 0;
            background: #ffffff;
        }

        .container-mx789 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title-qr234 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
            position: relative;
        }

        .section-title-qr234::after {
            content: '';
            width: 80px;
            height: 4px;
            background: #3498db;
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .services-grid-wy567 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card-tz890 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border-left: 5px solid #3498db;
        }

        .service-card-tz890:hover {
            transform: translateY(-5px);
        }

        .service-icon-ui123 {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
        }

        .about-section-kl456 {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        }

        .about-content-op789 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-as234 {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }

        .about-image-df567 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .about-image-df567 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .history-section-gh890 {
            padding: 80px 0;
            background: #ffffff;
        }

        .timeline-container-jk123 {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-lm456 {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #e74c3c;
        }

        .timeline-year-no789 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 0.5rem;
        }

        .portfolio-section-pq123 {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .portfolio-grid-rs456 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .portfolio-item-tu789 {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .portfolio-item-tu789:hover {
            transform: scale(1.05);
        }

        .portfolio-item-tu789 img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .portfolio-content-vw123 {
            padding: 1.5rem;
        }

        .team-section-xy456 {
            padding: 80px 0;
            background: #ffffff;
        }

        .team-grid-za789 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .team-member-bc123 {
            text-align: center;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .team-photo-de456 {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            overflow: hidden;
        }

        .team-photo-de456 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .reviews-section-fg789 {
            padding: 80px 0;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
        }

        .reviews-grid-hi123 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-jk456 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }

        .review-stars-lm789 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-no123 {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .review-author-pq456 {
            font-weight: bold;
            color: #2c3e50;
        }

        .process-section-rs789 {
            padding: 80px 0;
            background: #ffffff;
        }

        .process-steps-tu123 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .process-step-vw456 {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            color: white;
            border-radius: 15px;
            position: relative;
        }

        .step-number-xy789 {
            background: rgba(255,255,255,0.2);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .contact-section-za123 {
            padding: 80px 0;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
        }

        .contact-grid-ab456 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 3rem;
        }

        .contact-info-cd789 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
        }

        .contact-item-ef123 {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .contact-icon-gh456 {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: #3498db;
        }

        .footer-section-ij789 {
            background: #1a252f;
            color: #ecf0f1;
            padding: 40px 0 20px;
        }

        .footer-content-kl123 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column-mn456 h3 {
            color: #3498db;
            margin-bottom: 1rem;
        }

        .footer-bottom-op789 {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
            color: #95a5a6;
        }

        .modal-overlay-qr123 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-st456 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-uv789 {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .highlight-box-wx123 {
            background: linear-gradient(135deg, #ff9a9e, #fecfef);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
        }

        .stats-section-yz456 {
            padding: 60px 0;
            background: #34495e;
            color: white;
        }

        .stats-grid-ab789 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item-cd123 {
            padding: 1rem;
        }

        .stat-number-ef456 {
            font-size: 3rem;
            font-weight: bold;
            color: #3498db;
            display: block;
        }

        @media (max-width: 768px) {
            .nav-menu-rt789 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-vf345 {
                font-size: 2.5rem;
            }
            
            .about-content-op789,
            .contact-grid-ab456 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-px847">
        <div class="nav-wrapper-kx923">
            <div class="logo-section-qw456">PlayexHub</div>
            <ul class="nav-menu-rt789">
                <li class="nav-item-zx234"><a href="#services">Services</a></li>
                <li class="nav-item-zx234"><a href="#about">About</a></li>
                <li class="nav-item-zx234"><a href="#history">History</a></li>
                <li class="nav-item-zx234"><a href="#portfolio">Portfolio</a></li>
                <li class="nav-item-zx234"><a href="#team">Team</a></li>
                <li class="nav-item-zx234"><a href="#reviews">Reviews</a></li>
                <li class="nav-item-zx234"><a href="#process">Process</a></li>
                <li class="nav-item-zx234"><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero-section-mn567">
        <div class="hero-content-bg891">
            <h1 class="hero-title-vf345">Transform Your Space</h1>
            <p class="hero-subtitle-nh678">Creating beautiful, functional interiors that reflect your unique style and enhance your daily life</p>
            <a href="#services" class="cta-button-jk123">Click Here to Continue</a>
            <a href="#contact" class="cta-button-jk123">Get Started Today</a>
        </div>
    </section>

    <section id="services" class="services-section-lp456">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Our Services</h2>
            <div class="services-grid-wy567">
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🏠</div>
                    <h3>Residential Design</h3>
                    <p>Transform your home into a personalized sanctuary with our comprehensive residential design services. We work closely with homeowners to create spaces that perfectly balance aesthetics and functionality.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🏢</div>
                    <h3>Commercial Spaces</h3>
                    <p>Enhance your business environment with professional commercial interior design. From offices to retail spaces, we create environments that boost productivity and impress clients.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🎨</div>
                    <h3>Color Consultation</h3>
                    <p>Discover the perfect color palette for your space with our expert color consultation services. We help you choose colors that enhance mood, lighting, and overall ambiance.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🪑</div>
                    <h3>Furniture Selection</h3>
                    <p>Find the perfect furniture pieces that complement your design vision. Our team assists in selecting furniture that combines style, comfort, and durability for lasting satisfaction.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">💡</div>
                    <h3>Lighting Design</h3>
                    <p>Illuminate your space with expertly planned lighting solutions. We create layered lighting schemes that enhance functionality while creating the perfect atmosphere for any room.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">📐</div>
                    <h3>Space Planning</h3>
                    <p>Maximize your space's potential with strategic space planning. We analyze traffic flow, functionality, and aesthetics to create layouts that work beautifully for your lifestyle.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section-kl456">
        <div class="container-mx789">
            <h2 class="section-title-qr234">About PlayexHub</h2>
            <div class="about-content-op789">
                <div class="about-text-as234">
                    <p>At PlayexHub, we believe that great interior design has the power to transform not just spaces, but lives. Founded with a passion for creating beautiful, functional environments, our team brings together creativity, expertise, and attention to detail in every project we undertake.</p>
                    
                    <p>Our approach combines contemporary design principles with timeless aesthetics, ensuring that your space remains both current and enduring. We understand that every client has unique needs, preferences, and lifestyle requirements, which is why we take the time to listen, understand, and translate your vision into reality.</p>
                    
                    <p>From initial consultation to final installation, we guide you through every step of the design process. Our comprehensive services ensure that no detail is overlooked, and every element works harmoniously to create spaces that truly reflect who you are.</p>
                    
                    <div class="highlight-box-wx123">
                        <h3>Ready to Start Your Design Journey?</h3>
                        <p>Discover how our expert team can transform your space into something extraordinary.</p>
                        <a href="#contact" class="cta-button-jk123">Click Here to Continue</a>
                    </div>
                </div>
                <div class="about-image-df567">
                    <img src="https://images.pexels.com/photos/1571468/pexels-photo-1571468.jpeg" alt="Interior Design Studio">
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section-yz456">
        <div class="container-mx789">
            <div class="stats-grid-ab789">
                <div class="stat-item-cd123">
                    <span class="stat-number-ef456">500+</span>
                    <p>Projects Completed</p>
                </div>
                <div class="stat-item-cd123">
                    <span class="stat-number-ef456">15+</span>
                    <p>Years Experience</p>
                </div>
                <div class="stat-item-cd123">
                    <span class="stat-number-ef456">98%</span>
                    <p>Client Satisfaction</p>
                </div>
                <div class="stat-item-cd123">
                    <span class="stat-number-ef456">50+</span>
                    <p>Awards Won</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-section-gh890">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Our Journey</h2>
            <div class="timeline-container-jk123">
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2008</div>
                    <h3>The Beginning</h3>
                    <p>PlayexHub was founded by Sarah Mitchell and David Chen, two passionate designers who met while working at a renowned architecture firm. They shared a vision of creating personalized, accessible interior design services that would make beautiful spaces available to everyone, not just the elite.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2012</div>
                    <h3>Expansion and Growth</h3>
                    <p>After four successful years of residential projects, PlayexHub expanded into commercial design. Our first major commercial project was the renovation of the downtown Meridian Business Center, which won the Regional Design Excellence Award and established our reputation in the commercial sector.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2016</div>
                    <h3>Innovation and Technology</h3>
                    <p>We embraced cutting-edge design technology, becoming one of the first firms in our region to offer virtual reality design previews. This innovation allowed clients to experience their spaces before construction began, revolutionizing our design process and client satisfaction rates.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2020</div>
                    <h3>Sustainable Design Focus</h3>
                    <p>Recognizing the growing importance of environmental responsibility, PlayexHub pivoted to focus heavily on sustainable design practices. We became certified in green building standards and began specializing in eco-friendly materials and energy-efficient design solutions.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2023</div>
                    <h3>Digital Transformation</h3>
                    <p>We launched our comprehensive digital platform, allowing clients to collaborate with our designers remotely, access project updates in real-time, and visualize their spaces through advanced 3D modeling. This digital transformation has made our services more accessible than ever before.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio-section-pq123">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Featured Projects</h2>
            <div class="portfolio-grid-rs456">
                <div class="portfolio-item-tu789">
                    <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg" alt="Modern Living Room">
                    <div class="portfolio-content-vw123">
                        <h3>Contemporary Living Space</h3>
                        <p>A stunning transformation of a traditional living room into a contemporary masterpiece featuring clean lines and natural materials.</p>
                    </div>
                </div>
                <div class="portfolio-item-tu789">
                    <img src="https://images.pexels.com/photos/1571463/pexels-photo-1571463.jpeg" alt="Kitchen Design">
                    <div class="portfolio-content-vw123">
                        <h3>Gourmet Kitchen Renovation</h3>
                        <p>Complete kitchen overhaul combining functionality with style, featuring custom cabinetry and state-of-the-art appliances.</p>
                    </div>
                </div>
                <div class="portfolio-item-tu789">
                    <img src="https://images.pexels.com/photos/1571467/pexels-photo-1571467.jpeg" alt="Bedroom Design">
                    <div class="portfolio-content-vw123">
                        <h3>Serene Master Bedroom</h3>
                        <p>A peaceful retreat designed with calming colors, natural textures, and carefully curated lighting for ultimate relaxation.</p>
                    </div>
                </div>
                <div class="portfolio-item-tu789">
                    <img src="https://images.pexels.com/photos/1571472/pexels-photo-1571472.jpeg" alt="Office Space">
                    <div class="portfolio-content-vw123">
                        <h3>Executive Office Suite</h3>
                        <p>Professional workspace design that balances productivity with comfort, featuring ergonomic furniture and inspiring decor.</p>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="#contact" class="cta-button-jk123">Click Here to Continue Exploring</a>
            </div>
        </div>
    </section>

    <section id="team" class="team-section-xy456">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Meet Our Team</h2>
            <div class="team-grid-za789">
                <div class="team-member-bc123">
                    <div class="team-photo-de456">
                        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg" alt="Sarah Mitchell">
                    </div>
                    <h3>Sarah Mitchell</h3>
                    <p><strong>Creative Director</strong></p>
                    <p>With over 15 years of experience in interior design, Sarah leads our creative vision and ensures every project reflects our commitment to excellence and innovation.</p>
                </div>
                <div class="team-member-bc123">
                    <div class="team-photo-de456">
                        <img src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg" alt="David Chen">
                    </div>
                    <h3>David Chen</h3>
                    <p><strong>Design Strategist</strong></p>
                    <p>David specializes in space planning and sustainable design solutions. His analytical approach ensures that every design is both beautiful and highly functional.</p>
                </div>
                <div class="team-member-bc123">
                    <div class="team-photo-de456">
                        <img src="https://images.pexels.com/photos/1181695/pexels-photo-1181695.jpeg" alt="Maria Rodriguez">
                    </div>
                    <h3>Maria Rodriguez</h3>
                    <p><strong>Color Specialist</strong></p>
                    <p>Maria's expertise in color theory and psychology helps create spaces that not only look amazing but also positively impact the mood and well-being of occupants.</p>
                </div>
                <div class="team-member-bc123">
                    <div class="team-photo-de456">
                        <img src="https://images.pexels.com/photos/1181697/pexels-photo-1181697.jpeg" alt="James Thompson">
                    </div>
                    <h3>James Thompson</h3>
                    <p><strong>Project Manager</strong></p>
                    <p>James ensures that every project runs smoothly from conception to completion, coordinating with contractors, suppliers, and clients to deliver exceptional results on time.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-fg789">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Client Reviews</h2>
            <div class="reviews-grid-hi123">
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                    <p class="review-text-no123">"PlayexHub completely transformed our home. Their attention to detail and ability to understand our vision was remarkable. Every room now feels like it was designed specifically for our family's lifestyle."</p>
                    <p class="review-author-pq456">- Jennifer Walsh, Homeowner</p>
                </div>
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                    <p class="review-text-no123">"Working with the PlayexHub team was an absolute pleasure. They managed our office renovation project flawlessly, staying within budget and timeline while creating a space that our employees love."</p>
                    <p class="review-author-pq456">- Michael Chen, CEO TechStart Inc.</p>
                </div>
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                    <p class="review-text-no123">"I was hesitant about hiring an interior designer, but PlayexHub made the process so easy and enjoyable. They listened to my ideas and created something even better than I had imagined."</p>
                    <p class="review-author-pq456">- Amanda Foster, Restaurant Owner</p>
                </div>
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                                        <p class="review-text-no123">"The sustainable design approach that PlayexHub brought to our project was exactly what we were looking for. They helped us create a beautiful space while staying true to our environmental values."</p>
                    <p class="review-author-pq456">- Robert Martinez, Green Living Advocate</p>
                </div>
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                    <p class="review-text-no123">"From the initial consultation to the final reveal, PlayexHub exceeded our expectations. Their use of technology to show us the design before implementation was incredible."</p>
                    <p class="review-author-pq456">- Lisa Thompson, Boutique Owner</p>
                </div>
                <div class="review-card-jk456">
                    <div class="review-stars-lm789">★★★★★</div>
                    <p class="review-text-no123">"PlayexHub transformed our cramped apartment into a spacious, functional home. Their space planning expertise is unmatched. We couldn't be happier with the results."</p>
                    <p class="review-author-pq456">- Kevin and Sarah Johnson, Young Professionals</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-rs789">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Our Design Process</h2>
            <div class="process-steps-tu123">
                <div class="process-step-vw456">
                    <div class="step-number-xy789">1</div>
                    <h3>Initial Consultation</h3>
                    <p>We begin with a comprehensive consultation to understand your vision, lifestyle, budget, and timeline. This foundation ensures every design decision aligns with your goals.</p>
                </div>
                <div class="process-step-vw456">
                    <div class="step-number-xy789">2</div>
                    <h3>Space Analysis</h3>
                    <p>Our team conducts a thorough analysis of your space, taking measurements, assessing lighting, and identifying opportunities for improvement and optimization.</p>
                </div>
                <div class="process-step-vw456">
                    <div class="step-number-xy789">3</div>
                    <h3>Design Development</h3>
                    <p>We create detailed design concepts, including floor plans, color schemes, furniture selections, and 3D visualizations to help you envision the final result.</p>
                </div>
                <div class="process-step-vw456">
                    <div class="step-number-xy789">4</div>
                    <h3>Implementation</h3>
                    <p>Our project management team coordinates all aspects of implementation, from contractor scheduling to material delivery, ensuring a smooth transformation process.</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 3rem;">
                <a href="#contact" class="cta-button-jk123">Click Here to Continue Your Journey</a>
            </div>
        </div>
    </section>

    <section class="services-section-lp456" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Specialized Solutions</h2>
            <div class="services-grid-wy567">
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🌱</div>
                    <h3>Eco-Friendly Design</h3>
                    <p>Sustainable interior design solutions that minimize environmental impact while maximizing beauty and functionality. We source eco-friendly materials and implement energy-efficient design strategies.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🏡</div>
                    <h3>Small Space Solutions</h3>
                    <p>Maximize the potential of compact living spaces with clever storage solutions, multi-functional furniture, and design techniques that create the illusion of spaciousness.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">♿</div>
                    <h3>Accessible Design</h3>
                    <p>Creating beautiful spaces that are accessible to everyone, incorporating universal design principles that ensure comfort and functionality for people of all abilities.</p>
                </div>
                <div class="service-card-tz890">
                    <div class="service-icon-ui123">🎭</div>
                    <h3>Themed Environments</h3>
                    <p>Specialized in creating immersive themed spaces for entertainment venues, children's rooms, and unique commercial environments that tell a story through design.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section-kl456" style="background: #ffffff;">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Design Philosophy</h2>
            <div class="about-content-op789">
                <div class="about-text-as234">
                    <h3>Form Meets Function</h3>
                    <p>At PlayexHub, we believe that truly great design seamlessly blends aesthetic appeal with practical functionality. Every element we incorporate serves a purpose while contributing to the overall visual harmony of the space.</p>
                    
                    <h3>Personalized Approach</h3>
                    <p>No two clients are alike, and neither should their spaces be. We take pride in creating designs that are uniquely tailored to each client's personality, lifestyle, and specific needs. Your space should tell your story.</p>
                    
                    <h3>Timeless Elegance</h3>
                    <p>While we stay current with design trends, we focus on creating spaces with timeless appeal. Our designs age gracefully, remaining relevant and beautiful for years to come while allowing for easy updates as tastes evolve.</p>
                    
                    <h3>Quality Craftsmanship</h3>
                    <p>We partner with skilled craftspeople and trusted suppliers to ensure that every element of your design is executed to the highest standards. Quality is never compromised in pursuit of our design vision.</p>
                </div>
                <div class="about-image-df567">
                    <img src="https://images.pexels.com/photos/1571471/pexels-photo-1571471.jpeg" alt="Design Philosophy">
                </div>
            </div>
        </div>
    </section>

    <section class="history-section-gh890" style="background: linear-gradient(135deg, #ffeaa7, #fab1a0);">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Awards and Recognition</h2>
            <div class="timeline-container-jk123">
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2019</div>
                    <h3>Regional Design Excellence Award</h3>
                    <p>Recognized for outstanding achievement in residential interior design for the Riverside Penthouse project, which showcased innovative use of natural light and sustainable materials.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2020</div>
                    <h3>Green Building Council Certification</h3>
                    <p>Achieved certification as a Green Building Professional, recognizing our commitment to sustainable design practices and environmental responsibility in all our projects.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2021</div>
                    <h3>Innovation in Design Technology</h3>
                    <p>Awarded for pioneering the use of virtual reality in interior design consultation, making us leaders in design technology integration within our region.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2022</div>
                    <h3>Best Commercial Space Design</h3>
                    <p>Won the prestigious Commercial Design Award for the transformation of the Metropolitan Business Center, which increased tenant satisfaction by 40% and became a model for modern workplace design.</p>
                </div>
                <div class="timeline-item-lm456">
                    <div class="timeline-year-no789">2023</div>
                    <h3>Client Choice Award</h3>
                    <p>Received the Client Choice Award based on outstanding customer satisfaction ratings and testimonials, reflecting our commitment to exceeding client expectations in every project.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section-za123">
        <div class="container-mx789">
            <h2 class="section-title-qr234">Get In Touch</h2>
            <div class="contact-grid-ab456">
                <div class="contact-info-cd789">
                    <h3>Contact Information</h3>
                    <div class="contact-item-ef123">
                        <span class="contact-icon-gh456">📍</span>
                        <div>
                            <strong>Address:</strong><br>
                            1247 Design Boulevard<br>
                            Creative District, CD 90210
                        </div>
                    </div>
                    <div class="contact-item-ef123">
                        <span class="contact-icon-gh456">📞</span>
                        <div>
                            <strong>Phone:</strong><br>
                            <a href="tel:+15551234567" style="color: #3498db; text-decoration: none;">+1 (555) 123-4567</a>
                        </div>
                    </div>
                    <div class="contact-item-ef123">
                        <span class="contact-icon-gh456">✉️</span>
                        <div>
                            <strong>Email:</strong><br>
                            info@playexhub.com
                        </div>
                    </div>
                    <div class="contact-item-ef123">
                        <span class="contact-icon-gh456">🕒</span>
                        <div>
                            <strong>Business Hours:</strong><br>
                            Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: By Appointment
                        </div>
                    </div>
                </div>
                <div class="contact-info-cd789">
                    <h3>Ready to Transform Your Space?</h3>
                    <p>Contact us today to schedule your consultation and take the first step toward creating the space of your dreams. Our team is ready to bring your vision to life with creativity, expertise, and attention to detail.</p>
                    
                    <div style="margin: 2rem 0;">
                        <h4>What to Expect:</h4>
                        <ul style="margin-left: 1.5rem; margin-top: 1rem;">
                            <li>Comprehensive consultation within 48 hours</li>
                            <li>Detailed project proposal and timeline</li>
                            <li>3D visualization of your space</li>
                            <li>Transparent pricing with no hidden fees</li>
                            <li>Dedicated project manager throughout the process</li>
                        </ul>
                    </div>
                    
                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="tel:+15551234567" class="cta-button-jk123">Call Now for Free Consultation</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-ij789">
        <div class="container-mx789">
            <div class="footer-content-kl123">
                <div class="footer-column-mn456">
                    <h3>PlayexHub</h3>
                    <p>Transforming spaces, enhancing lives. We create beautiful, functional interiors that reflect your unique style and meet your specific needs.</p>
                    <p style="margin-top: 1rem;"><strong>Emergency Contact:</strong><br>
                    <a href="tel:+15559876543" style="color: #3498db; text-decoration: none;">+1 (555) 987-6543</a></p>
                </div>
                <div class="footer-column-mn456">
                    <h3>Quick Links</h3>
                    <ul style="list-style: none;">
                        <li><a href="#services" style="color: #ecf0f1; text-decoration: none;">Services</a></li>
                        <li><a href="#about" style="color: #ecf0f1; text-decoration: none;">About Us</a></li>
                        <li><a href="#portfolio" style="color: #ecf0f1; text-decoration: none;">Portfolio</a></li>
                        <li><a href="#contact" style="color: #ecf0f1; text-decoration: none;">Contact</a></li>
                        <li><a href="#" onclick="showModal('privacy')" style="color: #ecf0f1; text-decoration: none; cursor: pointer;">Privacy Policy</a></li>
                        <li><a href="#" onclick="showModal('terms')" style="color: #ecf0f1; text-decoration: none; cursor: pointer;">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-column-mn456">
                    <h3>Office Locations</h3>
                    <p><strong>Main Office:</strong><br>
                    1247 Design Boulevard<br>
                    Creative District, CD 90210<br>
                    <a href="tel:+15551234567" style="color: #3498db; text-decoration: none;">+1 (555) 123-4567</a></p>
                    
                    <p style="margin-top: 1rem;"><strong>Satellite Office:</strong><br>
                    892 Innovation Street<br>
                    Modern Plaza, MP 90211<br>
                    <a href="tel:+15555551234" style="color: #3498db; text-decoration: none;">+1 (555) 555-1234</a></p>
                </div>
                <div class="footer-column-mn456">
                    <h3>Connect With Us</h3>
                    <p>Follow our design journey and get inspired by our latest projects and design tips.</p>
                    <p style="margin-top: 1rem;"><strong>Customer Service:</strong><br>
                    <a href="tel:+15554567890" style="color: #3498db; text-decoration: none;">+1 (555) 456-7890</a><br>
                    Available 24/7 for existing clients</p>
                    <p style="margin-top: 1rem;"><strong>Project Inquiries:</strong><br>
                    projects@playexhub.com</p>
                </div>
            </div>
            <div class="footer-bottom-op789">
                <p>© 2024 PlayexHub Interior Design. All rights reserved. | Transforming spaces since 2008</p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-qr123">
        <div class="modal-content-st456">
            <span class="modal-close-uv789" onclick="hideModal('privacy')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>PlayexHub collects information you provide directly to us, such as when you create an account, request a consultation, or communicate with us. This may include your name, email address, phone number, address, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, process transactions, send you technical notices and support messages, and communicate with you about products, services, and events.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share your information with trusted partners who assist us in operating our website and conducting our business.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at privacy@playexhub.com or call <a href="tel:+15551234567" style="color: #3498db;">+1 (555) 123-4567</a>.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-qr123">
        <div class="modal-content-st456">
            <span class="modal-close-uv789" onclick="hideModal('terms')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using PlayexHub's services, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>
            
            <h3>Service Description</h3>
            <p>PlayexHub provides interior design consultation, space planning, furniture selection, color consultation, lighting design, and related services. All services are subject to availability and our professional standards.</p>
            
            <h3>Client Responsibilities</h3>
            <p>Clients are responsible for providing accurate information about their space, budget, and requirements. Clients must also ensure access to the property and obtain necessary permits for any structural changes.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment terms will be specified in individual project agreements. Generally, a deposit is required to begin work, with progress payments due at specified milestones. Final payment is due upon project completion.</p>
            
            <h3>Limitation of Liability</h3>
            <p>PlayexHub's liability is limited to the amount paid for our services. We are not responsible for delays caused by factors beyond our control, including but not limited to contractor availability, material delivery, or permit approval.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, contact us at legal@playexhub.com or <a href="tel:+15551234567" style="color: #3498db;">+1 (555) 123-4567</a>.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
        }

        function hideModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay-qr123')) {
                event.target.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to service cards
            const serviceCards = document.querySelectorAll('.service-card-tz890');
            serviceCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-5px)';
                });
            });

            // Add click tracking for CTA buttons
            const ctaButtons = document.querySelectorAll('.cta-button-jk123');
            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Analytics tracking would go here
                    console.log('CTA clicked:', this.textContent);
                });
            });
        });
    </script>
</body>
</html>

