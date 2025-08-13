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
        .terms-hero {
            background: linear-gradient(rgba(15, 25, 35, 0.9), rgba(10, 14, 19, 0.95)), 
                        url('https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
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
        
        .terms-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .terms-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .terms-list li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 15px;
        }
        
        .terms-list li:before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .warning-box {
            background: rgba(255, 0, 0, 0.1);
            border-left: 3px solid #ff0000;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }
        
        .note-box {
            background: rgba(255,107,0,0.1);
            border-left: 3px solid var(--primary);
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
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
    <section class="terms-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4 mt-5">Terms of <span class="text-primary">Service</span></h1>
                    <p class="lead">Last Updated: July 2025</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms of Service Content -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="terms-card">
                        <h2 class="section-title">1. Acceptance of Terms</h2>
                        <p>By accessing or using BattleZone ("the Platform"), you agree to be bound by these Terms of Service. If you do not agree to all terms, please do not use our services.</p>
                        
                        <div class="note-box">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            <strong>Note:</strong> These terms may be updated periodically. Continued use after changes constitutes acceptance.
                        </div>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">2. Eligibility Requirements</h2>
                        <p>To use BattleZone, you must:</p>
                        <ul class="terms-list">
                            <li>Be at least 13 years old (parental consent required for ages 13-17)</li>
                            <li>Have a valid Free Fire account in good standing</li>
                            <li>Reside in a country where our services are legally permitted</li>
                            <li>Not be banned from previous tournaments for violations</li>
                        </ul>
                        
                        <div class="warning-box mt-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Providing false information may result in permanent ban and forfeiture of winnings.
                        </div>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">3. Account Registration</h2>
                        <h4 class="mt-3">3.1 Account Creation</h4>
                        <p>You must provide accurate information during registration including:</p>
                        <ul class="terms-list">
                            <li>Valid email address</li>
                            <li>Correct Free Fire player ID</li>
                            <li>Current mobile number for verification</li>
                        </ul>
                        
                        <h4 class="mt-4">3.2 Account Security</h4>
                        <p>You are responsible for:</p>
                        <ul class="terms-list">
                            <li>Maintaining confidentiality of login credentials</li>
                            <li>All activities under your account</li>
                            <li>Immediately reporting unauthorized access</li>
                        </ul>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">4. Tournament Rules</h2>
                        <h4 class="mt-3">4.1 General Conduct</h4>
                        <p>All participants must:</p>
                        <ul class="terms-list">
                            <li>Not use cheats, hacks, or unauthorized third-party software</li>
                            <li>Not engage in account sharing or boosting</li>
                            <li>Not intentionally lose matches (sandbagging)</li>
                            <li>Not use offensive language or harassment</li>
                        </ul>
                        
                        <h4 class="mt-4">4.2 Prize Distribution</h4>
                        <p>Winnings will be:</p>
                        <ul class="terms-list">
                            <li>Distributed within 12 hours of tournament completion</li>
                            <li>Subject to verification of fair play</li>
                            <li>Forfeited if violations are discovered post-tournament</li>
                        </ul>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">5. Payments and Fees</h2>
                        <h4 class="mt-3">5.1 Entry Fees</h4>
                        <p>All tournament entries:</p>
                        <ul class="terms-list">
                            <li>Are non-transferable between tournaments</li>
                            <li>Must be paid before registration deadline</li>
                            <li>Are subject to our Refund Policy</li>
                        </ul>
                        
                        <h4 class="mt-4">5.2 Withdrawals</h4>
                        <p>Withdrawal requirements:</p>
                        <ul class="terms-list">
                            <li>Minimum ₨200 withdrawal amount</li>
                            <li>JazzCash/Easypaisa accounts must match registered name</li>
                            <li>May require ID verification for large amounts</li>
                        </ul>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">6. Prohibited Activities</h2>
                        <p>Strictly prohibited actions include:</p>
                        <ul class="terms-list">
                            <li>Using VPNs to bypass regional restrictions</li>
                            <li>Colluding with other players to fix matches</li>
                            <li>Creating multiple accounts (smurfing)</li>
                            <li>Exploiting bugs or glitches in our platform</li>
                            <li>Impersonating BattleZone staff</li>
                        </ul>
                        
                        <div class="warning-box mt-4">
                            <i class="fas fa-ban me-2"></i>
                            <strong>Violations:</strong> May result in permanent ban and legal action where applicable.
                        </div>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">7. Intellectual Property</h2>
                        <p>BattleZone owns:</p>
                        <ul class="terms-list">
                            <li>All platform software and website content</li>
                            <li>Tournament formats and scoring systems</li>
                            <li>Branding and logos</li>
                        </ul>
                        <p class="mt-3">You retain rights to your gameplay content but grant us license to use tournament footage for promotional purposes.</p>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">8. Limitation of Liability</h2>
                        <p>BattleZone is not responsible for:</p>
                        <ul class="terms-list">
                            <li>Internet connectivity issues during tournaments</li>
                            <li>Device malfunctions or technical problems</li>
                            <li>Game server outages or maintenance</li>
                            <li>Unauthorized account access due to user negligence</li>
                        </ul>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">9. Termination</h2>
                        <p>We may suspend or terminate accounts for:</p>
                        <ul class="terms-list">
                            <li>Violation of these terms</li>
                            <li>Suspicious or fraudulent activity</li>
                            <li>Chargebacks or payment disputes</li>
                            <li>Any behavior harmful to our community</li>
                        </ul>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">10. Governing Law</h2>
                        <p>These terms are governed by Pakistani law. Any disputes shall be resolved in courts in Karachi, Pakistan.</p>
                        
                        <div class="note-box mt-4">
                            <i class="fas fa-gavel text-primary me-2"></i>
                            <strong>Dispute Resolution:</strong> We encourage users to contact us at legal@battlezone.com before pursuing legal action.
                        </div>
                    </div>
                    
                    <div class="terms-card">
                        <h2 class="section-title">11. Contact Information</h2>
                        <p>For questions about these Terms:</p>
                        <ul class="terms-list">
                            <li><strong>Email:</strong> legal@battlezone.com</li>
                            <li><strong>Address:</strong> 123 Gaming Street, Karachi, Pakistan</li>
                            <li><strong>Business Hours:</strong> 10AM-6PM PKT, Monday-Friday</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

   
      @endsection