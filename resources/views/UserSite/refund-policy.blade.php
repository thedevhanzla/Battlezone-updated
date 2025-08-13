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
        .refund-hero {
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
    <section class="refund-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4 mt-5">Refund <span class="text-primary">Policy</span></h1>
                    <p class="lead">Clear guidelines for tournament entry refunds</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Refund Policy Content -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="policy-card">
                        <h2 class="section-title">1. General Refund Policy</h2>
                        <p>BattleZone offers refunds for tournament entry fees under specific circumstances. Please review the following conditions carefully:</p>
                        
                        <div class="note-box">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            <strong>Note:</strong> All refund requests must be submitted at least 1 hour before the tournament start time.
                        </div>
                        
                        <h4 class="mt-4">Eligible for Refund:</h4>
                        <ul class="policy-list">
                            <li>If a tournament is canceled by BattleZone</li>
                            <li>If you accidentally registered for the wrong tournament</li>
                            <li>If you're unable to join due to technical issues on our platform</li>
                            <li>If the tournament doesn't start within 30 minutes of scheduled time</li>
                        </ul>
                        
                        <h4 class="mt-4">Not Eligible for Refund:</h4>
                        <ul class="policy-list">
                            <li>If you voluntarily choose not to participate</li>
                            <li>If you're banned for violating our terms of service</li>
                            <li>If you fail to meet tournament requirements (wrong rank, level, etc.)</li>
                            <li>If the tournament has already started</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">2. Refund Process</h2>
                        <p>To request a refund, please follow these steps:</p>
                        <ol class="policy-list">
                            <li>Go to "My Tournaments" in your account dashboard</li>
                            <li>Find the tournament you want to cancel</li>
                            <li>Click "Request Refund" button</li>
                            <li>Select a reason from the dropdown menu</li>
                            <li>Submit your request</li>
                        </ol>
                        <p class="mt-3">Refunds are typically processed within 3-5 business days and will be credited to your original payment method.</p>
                        
                        <div class="note-box">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <strong>Processing Time:</strong> JazzCash/Easypaisa refunds may take up to 24 hours to reflect in your account.
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">3. Special Cases</h2>
                        <h4 class="mt-3">Room Not Available (Squad Tournaments)</h4>
                        <p>If your squad paid for a tournament but couldn't join because the room was full:</p>
                        <ul class="policy-list">
                            <li>Full refund will be issued if the room fills before your scheduled entry time</li>
                            <li>50% refund if you joined late and missed the start</li>
                            <li>No refund if your squad failed to join due to your own technical issues</li>
                        </ul>
                        
                        <h4 class="mt-4">Disconnection During Tournament</h4>
                        <p>If you get disconnected during a tournament:</p>
                        <ul class="policy-list">
                            <li>No refund for solo tournaments</li>
                            <li>Partial refund (25%) for squad tournaments if your team continues without you</li>
                            <li>Full refund if tournament servers crash affecting all players</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">4. Non-Refundable Items</h2>
                        <p>The following purchases are final and cannot be refunded:</p>
                        <ul class="policy-list">
                            <li>Account upgrades or VIP memberships</li>
                            <li>Purchased in-game items or diamonds</li>
                            <li>Donations or tips to other players</li>
                            <li>Entry fees for tournaments you participated in (even if you lost)</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">5. Chargebacks</h2>
                        <p>Unauthorized chargebacks will result in:</p>
                        <ul class="policy-list">
                            <li>Immediate account suspension</li>
                            <li>Loss of all tournament winnings</li>
                            <li>₨500 processing fee for reinstating your account</li>
                        </ul>
                        <p class="mt-3">If you believe a charge was made in error, please contact our support team before initiating a chargeback.</p>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">6. Contact Us</h2>
                        <p>For refund-related inquiries, please contact:</p>
                        <ul class="policy-list">
                            <li><strong>Email:</strong> refunds@battlezone.com</li>
                            <li><strong>WhatsApp:</strong> +92 300 1234567</li>
                            <li><strong>In-App Support:</strong> Available 24/7 in your account dashboard</li>
                        </ul>
                        <p class="mt-3">Please include your BattleZone ID and tournament details in all communications.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
      @endsection