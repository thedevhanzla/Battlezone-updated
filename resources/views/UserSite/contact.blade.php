@extends('UserSite.layouts.app')
@section('content')


<style>
        :root {
            --primary: #FF6B00;
            --secondary: #0F1923;
            --accent: #FFD700;
            --light: #F8F9FA;
            --dark: #0A0E13;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: white;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, .nav-brand {
            font-family: 'Oxanium', sans-serif;
            font-weight: 700;
        }
        
        .bg-primary {
            background-color: var(--primary) !important;
        }
        
        .text-primary {
            color: var(--primary) !important;
        }
        
        .text-accent {
            color: var(--accent) !important;
        }
        
        /* Hero Section */
        .contact-hero {
            background: linear-gradient(rgba(15, 25, 35, 0.9), rgba(10, 14, 19, 0.95)), 
                        url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 40vh;
            position: relative;
            display: flex;
            align-items: center;
        }
          .dropdown-menu {
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.4s ease;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #0F1923;
    width: max-content;
    padding: 20px;
    border-radius: 5px;
    border-bottom: 5px solid rgb(162, 0, 0);
    font-family: 'Poppins', sans-serif;
    display: none;
   }

.dropdown:hover .dropdown-menu {
    display: block;
    visibility: visible;
    transform: translateY(0px);
}

.dropdown-menu a {
    color: #aaa;
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
    margin-bottom: 5px;
    background-color: transparent; /* Ensure no background */
}

.dropdown-menu a:hover {
    color: var(--primary);
    background-color: transparent; /* Remove white background on hover */
    padding-left: 5px;
}
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 30px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 70px;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 0;
        }
        
        .contact-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .contact-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .form-control {
            background-color: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 12px 15px;
        }
        
        .form-control:focus {
            background-color: rgba(255,255,255,0.2);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 0, 0.25);
        }
        
        .form-label {
            color: rgba(255,255,255,0.8);
        }
        
        .btn-submit {
            background-color: var(--primary);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-submit:hover {
            background-color: #e05d00;
        }
        
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-link:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
         /* Footer */
        .footer-links a {
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary);
            padding-left: 5px;
        }
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;

   }
    </style>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4 mt-5">Contact <span class="text-primary">Us</span></h1>
                    <p class="lead">We're here to help with any questions or concerns</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-card h-100">
                        <h2 class="section-title">Get In Touch</h2>
                        <p class="mb-5">Have questions about tournaments, payments, or technical issues? Fill out the form and our team will get back to you within 24 hours.</p>
                        
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <select class="form-select bg-dark text-light" id="subject" required>
                                        <option value="" selected disabled>Select a topic</option>
                                        <option value="Tournament Query">Tournament Query</option>
                                        <option value="Payment Issue">Payment Issue</option>
                                        <option value="Technical Support">Technical Support</option>
                                        <option value="Account Help">Account Help</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-submit mt-3">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="contact-card h-100">
                        <h2 class="section-title">Contact Information</h2>
                        <p class="mb-4">Reach out to us through any of these channels:</p>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Office Address</h5>
                                <p class="mb-0" style="color: rgba(255,255,255,0.7);">
                                    Gaming Plaza, 4th Floor<br>
                                    Jinnah Avenue, Islamabad<br>
                                    Pakistan
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Email Us</h5>
                                <p class="mb-0" style="color: rgba(255,255,255,0.7);">
                                    <a href="mailto:support@battlezone.com" style="color: var(--primary);">support@battlezone.com</a><br>
                                    <a href="mailto:partners@battlezone.com" style="color: var(--primary);">partners@battlezone.com</a>
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Call Us</h5>
                                <p class="mb-0" style="color: rgba(255,255,255,0.7);">
                                    <a href="tel:+923001234567" style="color: var(--primary);">+92 300 1234567</a><br>
                                    Mon-Sun, 10AM - 10PM PKT
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-5">
                            <h5 class="mb-3">Follow Us</h5>
                            <div class="d-flex">
                                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12">
                    <div class="contact-card">
                        <h2 class="section-title">Frequently Asked Questions</h2>
                        
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item bg-transparent border-0 mb-3">
                                <h3 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed bg-dark text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        How do I register for tournaments?
                                    </button>
                                </h3>
                                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: rgba(255,255,255,0.7);">
                                        Navigate to the Tournaments page, select your preferred tournament, and click "Register Now". You'll need to complete your profile and make the entry fee payment to secure your spot.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item bg-transparent border-0 mb-3">
                                <h3 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed bg-dark text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        How long does it take to receive tournament winnings?
                                    </button>
                                </h3>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: rgba(255,255,255,0.7);">
                                        Winnings are typically processed within 24-48 hours after tournament completion. JazzCash payments are instant, while Easypaisa may take up to 1 business day.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item bg-transparent border-0 mb-3">
                                <h3 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed bg-dark text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                        What should I do if I suspect cheating?
                                    </button>
                                </h3>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: rgba(255,255,255,0.7);">
                                        Immediately report to anticheat@battlezone.com with match ID, timestamp, and any evidence (screenshots/videos). Our fair play team investigates all reports within 12 hours.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item bg-transparent border-0 mb-3">
                                <h3 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed bg-dark text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                        Can I get a refund for tournament entry?
                                    </button>
                                </h3>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body" style="color: rgba(255,255,255,0.7);">
                                        Refunds are only available if the tournament is canceled by BattleZone. No refunds for no-shows or voluntary withdrawals after registration.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Script -->
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;
            
            // Here you would typically send this data to your server
            // For demo, we'll just show an alert
            alert(`Thank you ${name}! Your message about "${subject}" has been received. We'll respond to ${email} shortly.`);
            
            // Reset form
            this.reset();
        });
    </script>
      @endsection