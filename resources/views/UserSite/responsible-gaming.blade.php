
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
        .responsible-hero {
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
        
        .penalty-box {
            background: rgba(255,215,0,0.1);
            border-left: 3px solid var(--accent);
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
    <section class="responsible-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4 mt-5">Responsible <span class="text-primary">Gaming</span></h1>
                    <p class="lead">Fair Play Policy & Community Guidelines</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="policy-card">
                        <h2 class="section-title">1. Fair Play Policy</h2>
                        <p>BattleZone is committed to maintaining a fair and competitive environment for all players. We strictly prohibit:</p>
                        
                        <div class="warning-box">
                            <i class="fas fa-ban me-2"></i>
                            <strong>Zero Tolerance:</strong> Any form of cheating will result in permanent ban and forfeiture of all winnings.
                        </div>
                        
                        <h4 class="mt-4">Prohibited Activities:</h4>
                        <ul class="policy-list">
                            <li><strong>Hacking/Cheating:</strong> Using unauthorized third-party software, mods, or exploits</li>
                            <li><strong>Account Sharing:</strong> Playing on someone else's account (including boosted accounts)</li>
                            <li><strong>Match Fixing:</strong> Pre-arranging match outcomes with other players</li>
                            <li><strong>Pawning:</strong> Intentionally losing matches to gain unfair advantages</li>
                            <li><strong>Smurfing:</strong> Creating alternate accounts to play against lower-skilled opponents</li>
                        </ul>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">2. Cheating Consequences</h2>
                        <h4 class="mt-3">First Offense:</h4>
                        <ul class="policy-list">
                            <li>Immediate tournament disqualification</li>
                            <li>30-day account suspension</li>
                            <li>Forfeiture of any pending winnings</li>
                        </ul>
                        
                        <h4 class="mt-4">Repeat Offense:</h4>
                        <ul class="policy-list">
                            <li>Permanent ban from BattleZone</li>
                            <li>Device hardware ban (MAC address blocking)</li>
                            <li>Possible legal action for prize fraud</li>
                        </ul>
                        
                        <div class="penalty-box mt-4">
                            <i class="fas fa-gavel text-accent me-2"></i>
                            <strong>Note:</strong> We cooperate with Garena to report cheating accounts for in-game bans as well.
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">3. Healthy Gaming Habits</h2>
                        <p>We encourage players to maintain healthy gaming habits:</p>
                        <ul class="policy-list">
                            <li>Take regular breaks during extended gaming sessions</li>
                            <li>Set time limits for daily/weekly gameplay</li>
                            <li>Balance gaming with physical activity and social interactions</li>
                            <li>Never sacrifice sleep, school, or work for gaming</li>
                        </ul>
                        
                        <div class="note-box mt-4">
                            <i class="fas fa-heart text-primary me-2"></i>
                            <strong>Self-Exclusion:</strong> Players can request temporary account deactivation by emailing wellness@battlezone.com
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">4. Age Restrictions</h2>
                        <ul class="policy-list">
                            <li><strong>Under 13:</strong> Not permitted to use our platform</li>
                            <li><strong>Ages 13-17:</strong> Parental consent required for cash tournaments</li>
                            <li><strong>18+:</strong> Full access to all platform features</li>
                        </ul>
                        
                        <div class="warning-box mt-4">
                            <i class="fas fa-child me-2"></i>
                            <strong>Verification:</strong> We may request ID proof for age verification in cash prize tournaments.
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">5. Reporting Violations</h2>
                        <p>Help us maintain fair play by reporting suspicious activity:</p>
                        <ol class="policy-list">
                            <li>Take screenshot/video evidence</li>
                            <li>Note match ID and timestamp</li>
                            <li>Submit report via in-app system or email reports@battlezone.com</li>
                        </ol>
                        
                        <div class="note-box mt-4">
                            <i class="fas fa-shield-alt text-primary me-2"></i>
                            <strong>Whistleblower Protection:</strong> All reports are confidential. False reports may lead to sanctions.
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">6. Sportsmanship</h2>
                        <p>All players must demonstrate good sportsmanship:</p>
                        <ul class="policy-list">
                            <li>No toxic behavior or harassment</li>
                            <li>No racial/ethnic/gender slurs</li>
                            <li>Respect all players regardless of skill level</li>
                            <li>Accept both victory and defeat gracefully</li>
                        </ul>
                        
                        <div class="penalty-box mt-4">
                            <i class="fas fa-exclamation-triangle text-accent me-2"></i>
                            <strong>Penalties:</strong> Toxic behavior may result in temporary chat bans or tournament suspensions.
                        </div>
                    </div>
                    
                    <div class="policy-card">
                        <h2 class="section-title">7. Contact Us</h2>
                        <p>For responsible gaming concerns:</p>
                        <ul class="policy-list">
                            <li><strong>Fair Play Reports:</strong> anticheat@battlezone.com</li>
                            <li><strong>Wellness Support:</strong> wellness@battlezone.com</li>
                            <li><strong>24/7 Hotline:</strong> +92 300 1234567 (10AM-10PM PKT)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
      @endsection