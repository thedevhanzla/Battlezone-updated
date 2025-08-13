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
        .about-hero {
            background: linear-gradient(rgba(15, 25, 35, 0.9), rgba(10, 14, 19, 0.95)), 
                        url('https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 60vh;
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
        
        .about-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 30px;
        }
        
        .about-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.1);
            border-color: var(--primary);
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .team-member img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--primary);
            margin-bottom: 15px;
        }
        
        .stats-item {
            text-align: center;
            padding: 30px 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .stats-item i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .stats-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .timeline {
            position: relative;
            padding-left: 50px;
        }
        
        .timeline:before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-item:before {
            content: '';
            position: absolute;
            left: -50px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--dark);
        }
        
        .timeline-date {
            display: inline-block;
            padding: 3px 10px;
            background: var(--primary);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 10px;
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
    </style>

  

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mt-5">
                    <h1 class="display-3 fw-bold mb-4 ">About <span class="text-primary">BattleZone</span></h1>
                    <p class="lead">Pakistan's premier Free Fire tournament platform where gamers become champions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title">Our Story</h2>
                    <p class="mb-4">Founded in 2025, BattleZone emerged from a shared passion for competitive gaming and the desire to create a platform where Free Fire players could showcase their skills and earn real rewards.</p>
                    <p class="mb-4">What started as a small community tournament organizer has grown into Pakistan's most trusted Free Fire gaming platform, hosting daily competitions with thousands of participants.</p>
                    <p>We believe in fair play, transparent transactions, and creating opportunities for gamers to monetize their skills. Our mission is to build the ultimate competitive ecosystem for Free Fire in Pakistan.</p>
                </div>
                <div class="col-lg-6">
                    <div class="about-card">
                        <div class="row">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-trophy fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Daily Tournaments</h4>
                                </div>
                                <p>Multiple competitions every day with varying entry fees and prize pools to suit all skill levels.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-bolt fs-4"></i>
                                    </div>
                                    <h4 class="mb-0">Quick Withdrawals</h4>
                                </div>
                                <p>Get your winnings within 12 hours through JazzCash, Easypaisa, or bank transfer.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-dark">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="stats-item">
                        <i class=""><img src="swords (1).png" alt="" height="40"></i>
                        <h3>24+</h3>
                        <p>BR Matches/Day</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-item">
                        <i class="fas fa-trophy"></i>
                        <h3>1,200+</h3>
                        <p>Tournaments Hosted</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-item">
                        <i class="fas fa-rupee-sign"></i>
                        <h3>₨ 500+</h3>
                        <p>In Prizes Awarded</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-item">
                        <i class="fas fa-clock"></i>
                        <h3>12h</h3>
                        <p>Average Withdrawal Time</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container py-5 text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4">Ready to Join the Battle?</h2>
                    <p class="lead mb-5">Create your free account today and start competing in Pakistan's most exciting Free Fire tournaments.</p>
                    <a href="register.html" class="btn btn-primary btn-lg px-5 rounded-pill me-3">Register Now</a>
                    <a href="tournaments.html" class="btn btn-outline-light btn-lg px-5 rounded-pill">View Tournaments</a>
                </div>
            </div>
        </div>
    </section>




      @endsection