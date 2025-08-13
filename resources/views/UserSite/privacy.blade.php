@extends('UserSite.layouts.app')
@section('content')

<style>
        :root {
            --primary: #FF6B00; /* Orange accent */
            --secondary: #0F1923; /* Dark blue */
            --accent: #FFD700; /* Gold */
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
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
            padding: 12px 30px;
        }
        
        .btn-primary:hover {
            background-color: #E05A00;
            border-color: #E05A00;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .privacy-hero {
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
            width: 100%;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 0;
        }
        
        
        .policy-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .policy-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .policy-list li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 15px;
        }
        
        .policy-list li:before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .footer-links a {
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary);
            padding-left: 5px;
        }
        
    </style>

    <!-- Hero Section -->
    <section class="privacy-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4 mt-5">Privacy <span class="text-primary">Policy</span></h1>
                    <p class="lead">Last Updated: July 2025</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Privacy Policy Content -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="policy-card">
                        <h2 class="section-title">1. Introduction</h2>
                        <p>Welcome to BattleZone ("we," "our," or "us"). We are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our Free Fire tournament platform.</p>
                        <p>By accessing or using our services, you agree to the terms of this Privacy Policy. If you do not agree with our policies and practices, please do not use our services.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">2. Information We Collect</h2>
                        <p>We collect several types of information from and about users of our platform:</p>
                        
                        <h4 class="mt-4">Personal Information</h4>
                        <ul class="policy-list">
                            <li>Full name and contact details (email)</li>
                            <li>Payment information (for tournament entries and withdrawals)</li>
                            <li>Free Fire player ID and gaming statistics</li>
                        </ul>
                        
                        <h4 class="mt-4">Non-Personal Information</h4>
                        <ul class="policy-list">
                            <li>Device information (IP address, browser type, operating system)</li>
                            <li>Usage data (pages visited, time spent, features used)</li>
                            <li>Cookies and tracking technologies data</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">3. How We Use Your Information</h2>
                        <p>We use the information we collect for various purposes:</p>
                        <ul class="policy-list">
                            <li>To create and manage your account</li>
                            <li>To process tournament entries and prize distributions</li>
                            <li>To verify player identities and prevent fraud</li>
                            <li>To provide customer support and respond to inquiries</li>
                            <li>To improve our platform and develop new features</li>
                            <li>To send important notices and updates</li>
                            <li>To comply with legal obligations and enforce our terms</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">4. Data Sharing and Disclosure</h2>
                        <p>We may share your information in the following circumstances:</p>
                        <ul class="policy-list">
                            <li><strong>Service Providers:</strong> With third-party vendors who help operate our platform (payment processors, hosting providers, etc.)</li>
                            <li><strong>Legal Requirements:</strong> When required by law or to protect our rights and safety</li>
                            <li><strong>Business Transfers:</strong> In connection with any merger or sale of company assets</li>
                            <li><strong>Aggregated Data:</strong> Non-identifiable data may be shared for analytics and marketing</li>
                        </ul>
                        <p class="mt-3">We do not sell your personal information to third parties.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">5. Data Security</h2>
                        <p>We implement appropriate technical and organizational measures to protect your personal information:</p>
                        <ul class="policy-list">
                            <li>Encryption of sensitive data in transit and at rest</li>
                            <li>Regular security audits and vulnerability testing</li>
                            <li>Access controls and authentication protocols</li>
                            <li>Employee training on data protection</li>
                        </ul>
                        <p class="mt-3">While we strive to protect your information, no security system is impenetrable, and we cannot guarantee absolute security.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">6. Your Rights and Choices</h2>
                        <p>Depending on your jurisdiction, you may have certain rights regarding your personal information:</p>
                        <ul class="policy-list">
                            <li><strong>Access:</strong> Request a copy of your personal data</li>
                            <li><strong>Correction:</strong> Update or correct inaccurate information</li>
                            <li><strong>Deletion:</strong> Request deletion of your personal data</li>
                            <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                            <li><strong>Restriction:</strong> Limit how we use your information</li>
                            <li><strong>Portability:</strong> Request transfer of your data to another service</li>
                        </ul>
                        <p class="mt-3">To exercise these rights, please contact us at privacy@battlezone.com.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">7. Cookies and Tracking Technologies</h2>
                        <p>We use cookies and similar tracking technologies to:</p>
                        <ul class="policy-list">
                            <li>Authenticate users and maintain sessions</li>
                            <li>Remember preferences and settings</li>
                            <li>Analyze usage patterns and improve services</li>
                            <li>Deliver targeted advertisements</li>
                        </ul>
                        <p class="mt-3">You can control cookies through your browser settings, but disabling them may affect platform functionality.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">8. International Data Transfers</h2>
                        <p>Your information may be transferred to and processed in countries other than your own, including Pakistan and other locations where our service providers operate. These countries may have different data protection laws.</p>
                        <p>We ensure appropriate safeguards are in place for such transfers, including standard contractual clauses where required.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">9. Children's Privacy</h2>
                        <p>Our services are not intended for children under 13. We do not knowingly collect personal information from children under 13. If we become aware that we have collected such information, we will take steps to delete it.</p>
                        <p>For players aged 13-18, we require parental consent for participation in cash prize tournaments.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">10. Changes to This Policy</h2>
                        <p>We may update this Privacy Policy periodically. We will notify you of significant changes by posting the new policy on our platform and updating the "Last Updated" date.</p>
                        <p>Your continued use of our services after such changes constitutes acceptance of the updated policy.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">11. Contact Us</h2>
                        <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                        <ul class="policy-list">
                            <li><strong>Email:</strong> privacy@battlezone.com</li>
                            <li><strong>Phone:</strong> +92 300 1234567</li>
                            <li><strong>Address:</strong> 123 Gaming Street, Karachi, Pakistan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'rgba(15, 25, 35, 0.95)';
            } else {
                navbar.style.backgroundColor = 'rgba(15, 25, 35, 0.9)';
            }
        });
    </script>
  @endsection