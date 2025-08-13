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
        .tournaments-hero {
            background: linear-gradient(rgba(15, 25, 35, 0.9), rgba(10, 14, 19, 0.95)), 
                        url('https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 50vh;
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
         /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1A222C 0%, #0F1923 100%);
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,107,0,0.1) 0%, rgba(255,107,0,0) 70%);
            z-index: -1;
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Tournament Cards */
        .tournament-card {
            background: linear-gradient(135deg, #1A222C 0%, #0F1923 100%);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .tournament-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(255, 107, 0, 0.2);
        }
        
        .tournament-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent);
            color: black;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 14px;
        }
        
        .tournament-featured {
            border: 2px solid var(--accent);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }
        
        .tournament-featured .featured-label {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent);
            color: black;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 14px;
        }
        
        /* Filter Section */
        .filter-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Countdown */
        .countdown-box {
            background: rgba(255,255,255,0.05);
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            min-width: 70px;
        }
        
        /* Tournament Types */
        .tournament-type {
            text-align: center;
            padding: 30px 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .tournament-type:hover {
            background: rgba(255,255,255,0.1);
            border-color: var(--primary);
        }
        
        .tournament-type i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        /* Pagination */
        .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .page-link {
            color: var(--primary);
            background-color: transparent;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .page-link:hover {
            color: white;
            background-color: rgba(255,107,0,0.1);
            border-color: rgba(255,255,255,0.1);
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
    <section class="tournaments-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold mb-4">Free Fire <span class="text-primary">Tournaments</span></h1>
                    <p class="lead">Join daily cash battles and compete for real money prizes</p>
                </div>
            </div>
        </div>
    </section>

   

    <!-- Tournament Types -->
    <section class="py-5 bg-dark">
        <div class="container">
            <h2 class="section-title">Tournament <span class="text-primary">Types</span></h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="tournament-type">
                        <i class="fas fa-user"></i>
                        <h4>Solo</h4>
                        <p>1 vs 99 battles where only the strongest survive</p>
                        <a href="#" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="tournament-type">
                        <i class="fas fa-user-friends"></i>
                        <h4>Duo</h4>
                        <p>Team up with one partner for 2 vs 98 action</p>
                        <a href="#" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="tournament-type">
                        <i class="fas fa-users"></i>
                        <h4>Squad</h4>
                        <p>4-player teams battling for squad supremacy</p>
                        <a href="#" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="tournament-type">
                        <i class="fas fa-chess"></i>
                        <h4>Clash Squad</h4>
                        <p>Fast-paced 4 vs 4 ranked matches</p>
                        <a href="#" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <!-- Upcoming Tournaments -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title"><span class="text-primary">Today's</span> Matches</h2>
            <div class="row">
                <!-- Upcoming Tournament 1 -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                
              <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                
               <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                
               <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">

                 <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-6 col-lg-3 mb-3">
                    <div class="tournament-card">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>12:00 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry Fee</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 50</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary w-100 " >Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Featured Tournament -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title"><span class="text-primary">Sunday</span> Special</h2>
            <div class="row">
                <div class="col-lg-12">
                    <div class="tournament-card tournament-featured position-relative">
                    
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="Blue and White Simple Competition Bracket A4 Document.jpg" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 300px;" alt="Featured Tournament">
                            </div>
                            <div class="col-md-7">
                                <div class="p-4">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-primary">SQUAD</span>
                                        <span class="text-primary"><i class="far fa-clock me-2"></i>Starts in: <span id="featured-countdown">02:45:22</span></span>
                                    </div>
                                    <h2 class="mb-3">Mega Squad Showdown</h2>
                                    <p class="mb-4">The biggest squad tournament of the month with massive prizes and elite competition. Gather your best squad and compete for glory!</p>
                                    
                                    <div class="row mb-4">
                                        <div class="col-4">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-rupee-sign text-primary me-2"></i>
                                                <div>
                                                    <small class="text-primary d-block">Entry Fee</small>
                                                    <span class="fw-bold">₨ 499</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-users text-primary me-2"></i>
                                                <div>
                                                    <small class="text-primary d-block">Teams</small>
                                                    <span class="fw-bold">78/100</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-trophy text-primary me-2"></i>
                                                <div>
                                                    <small class="text-primary d-block">Prize Pool</small>
                                                    <span class="fw-bold">₨ 50,000</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="progress mb-4" style="height: 8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 78%;"></div>
                                    </div>
                                    
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="#" class="btn btn-primary btn-lg px-5">Join Now</a>
                                        <a href="#" class="btn btn-outline-light btn-lg px-5">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- All Tournaments -->
    <section class="py-5 bg-dark">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Giveway <span class="text-primary">Rooms</span></h2>
               
            </div>
            
            <div class="row">
                <!-- Tournament 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="tournament-card position-relative">
                    
                        <img src="https://i.imgur.com/9pJZxQj.jpg" class="img-fluid w-100" style="height: 180px; object-fit: cover;" alt="Solo Tournament">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">SOLO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>7:30 PM</span>
                            </div>
                            <h4 class="mb-3">Solo Survival</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                  <small class="text-primary d-block">Entry</small>
                                    <span class="fw-bold text-success">FREE</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Players</small>
                                    <span class="fw-bold">124/200</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 62%;"></div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">Join Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Tournament 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="tournament-card position-relative">
                       
                        <img src="https://i.imgur.com/7WgzQYa.jpg" class="img-fluid w-100" style="height: 180px; object-fit: cover;" alt="CS Tournament">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">CS RANKED</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>8:15 PM</span>
                            </div>
                            <h4 class="mb-3">Clash Squad Rush</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry</small>
                                    <span class="fw-bold text-success">FREE</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Teams</small>
                                    <span class="fw-bold">28/32</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 87%;"></div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">Join Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Tournament 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="tournament-card position-relative">        
                        <img src="https://i.imgur.com/9pJZxQj.jpg" class="img-fluid w-100" style="height: 180px; object-fit: cover;" alt="Duo Tournament">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-primary">DUO</span>
                                <span class="text-primary"><i class="far fa-clock me-2"></i>10:00 PM</span>
                            </div>
                            <h4 class="mb-3">Duo Dominator</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <small class="text-primary d-block">Entry</small>
                                    <span class="fw-bold text-success">FREE</span>
                                </div>
                                <div>
                                    <small class="text-primary d-block">Teams</small>
                                    <span class="fw-bold">45/50</span>
                                </div>
                                <div>
                                   <small class="text-primary d-block">Prize Pool</small>
                                    <span class="fw-bold"><img src="pakistani (1).png" alt="" height="20"> 500</span>
                                </div>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 90%;"></div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">Join Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Add more tournament cards as needed -->
            </div>
            
            <!-- Pagination -->
           
        </div>
    </section>

 <!-- Countdown + CTA -->
    <section class="py-5" id="register">
        <div class="container py-5">
            <div class="cta-section p-4 p-lg-5">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="fw-bold display-5 mb-3">Next Tournament Starts In:</h2>
                        <div class="d-flex gap-3 mb-4">
                            <div class="countdown-box">
                                <div class="fs-2 fw-bold" id="countdown-hours">03</div>
                                <small>Hours</small>
                            </div>
                            <div class="countdown-box">
                                <div class="fs-2 fw-bold" id="countdown-minutes">45</div>
                                <small>Minutes</small>
                            </div>
                            <div class="countdown-box">
                                <div class="fs-2 fw-bold" id="countdown-seconds">22</div>
                                <small>Seconds</small>
                            </div>
                        </div>
                        <p class="mb-4">Register now to secure your spot in the next battle. Limited slots available!</p>
                        <a href="#" class="btn btn-primary btn-lg px-5 rounded-pill">Register Free Account</a>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://i.imgur.com/JqYeYnN.png" class="img-fluid" alt="Free Fire Character">
                    </div>
                </div>
            </div>
        </div>
    </section>

 
    <script>
         // Countdown Timer
        function updateCountdown() {
            const now = new Date();
            const midnight = new Date();
            midnight.setHours(24, 0, 0, 0);
            
            const diff = midnight - now;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('countdown-hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('countdown-minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('countdown-seconds').textContent = seconds.toString().padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Countdown Timer for Featured Tournament
        function updateFeaturedCountdown() {
            const now = new Date();
            const midnight = new Date();
            midnight.setHours(24, 0, 0, 0);
            
            const diff = midnight - now;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('featured-countdown').textContent = 
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        setInterval(updateFeaturedCountdown, 1000);
        updateFeaturedCountdown();
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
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