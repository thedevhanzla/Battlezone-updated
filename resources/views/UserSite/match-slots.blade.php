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
        .hero {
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
        
        
        /* Rules Card */
        .feature-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Slots Styling */
        .slots-container {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 30px;
            margin-top: 30px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .slot-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            margin-bottom: 10px;
            background: rgba(255,255,255,0.03);
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .slot-item:hover {
            background: rgba(255,107,0,0.1);
        }
        
        .slot-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid var(--primary);
            border-radius: 4px;
            appearance: none;
            cursor: pointer;
            position: relative;
            margin-right: 15px;
        }
        
        .slot-checkbox:checked {
            background-color: var(--primary);
        }
        
        .slot-checkbox:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 12px;
        }
        
        .slot-number {
            font-weight: 600;
            color: var(--accent);
        }
        
        .slot-status {
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-available {
            color: #00FF00;
        }
        
        .status-booked {
            color: #FF0000;
        }
        
        /* Countdown Timer */
        .countdown-box {
            background: rgba(255,255,255,0.05);
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
        }
        
        .countdown-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .countdown-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Footer Links */
        footer{
            margin-top: 10vh;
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
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-3 mt-5">SQUAD <span class="text-primary">SHOWDOWN</span></h1>
                    <p class="lead">Match Time: Today at 9:00 PM | Prize Pool: <span class="text-accent">₨ 5,000</span></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="feature-card p-4 mb-4">
    <h4 class="text-primary mb-3"><i class="fas fa-list-alt me-2"></i> Tournament Rules</h4>
    <ul class="list-unstyled">
        <li class="mb-3"><i class="fas fa-ban text-danger me-2"></i> <strong>No Teaming:</strong> Solo players caught teaming will be <span class="text-accent">banned permanently</span> with prize forfeiture</li>
        
        <li class="mb-3"><i class="fas fa-clock text-primary me-2"></i> <strong>Match Timing:</strong> Tournament starts <span class="text-accent">5 minutes after registration closes</span></li>
        
        <li class="mb-3"><i class="fas fa-trophy text-warning me-2"></i> <strong>Prize Distribution:</strong> Winnings credited within <span class="text-accent">10 minutes</span> after match results verification</li>
        
        <li class="mb-3"><i class="fas fa-user-secret text-danger me-2"></i> <strong>No Hacking:</strong> ESP/Aimbot/Any mods = <span class="text-accent">Instant ban + legal action</span></li>
        
        <li class="mb-3"><i class="fas fa-mobile-alt text-primary me-2"></i> <strong>Screenshot Proof:</strong> Must submit <span class="text-accent">final match screenshot</span> with kill count</li>
        
        <li class="mb-3"><i class="fas fa-users-slash text-danger me-2"></i> <strong>No Fake IDs:</strong> Player IGN must match registered account or <span class="text-accent">prize canceled</span></li>
        
        <li class="mb-3"><i class="fas fa-exclamation-triangle text-warning me-2"></i> <strong>Late Join:</strong> Players who don't join within <span class="text-accent">5 minutes</span> of match start get <span class="text-danger">auto-disqualified</span></li>
        
        <li class="mb-3"><i class="fas fa-comment-slash text-danger me-2"></i> <strong>No Toxicity:</strong> Racial slurs or harassment = <span class="text-accent">7-day ban</span></li>
        
        <li class="mb-3"><i class="fas fa-wifi text-primary me-2"></i> <strong>Connection Issues:</strong> No refunds/re-matches for <span class="text-accent">personal network problems</span></li>
        
        <li class="mb-3"><i class="fas fa-user-edit text-primary me-2"></i> <strong>Name Changes:</strong> Must update new IGN <span class="text-accent">24hrs before tournament</span></li>
    </ul>
    
    <div class="mt-3 p-3" style="background: rgba(255,0,0,0.1); border-left: 3px solid #FF0000; border-radius: 0 5px 5px 0;">
        <i class="fas fa-gavel text-danger me-2"></i>
        <strong>Note:</strong> BattleZone admins have final authority on all rule interpretations. Cheaters will be reported to Garena.
    </div>
</div>
    
                

                
                <!-- Slots Container -->
                <div class="slots-container">
                    <h4 class="text-primary mb-4"><i class="fas fa-ticket-alt me-2"></i>Available Slots (24/40 Booked)</h4>
                    
                    <!-- Slot List -->
                    <div class="row">
                        <!-- Column 1 -->
                        <div class="col-md-6">
                            <!-- Slot 1-20 -->
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot1">
                                    <span class="slot-number">Slot #01</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot2" >
                                    <span class="slot-number">Slot #02</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot3">
                                    <span class="slot-number">Slot #03</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot4" >
                                    <span class="slot-number">Slot #04</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot5">
                                    <span class="slot-number">Slot #05</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot6" >
                                    <span class="slot-number">Slot #06</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot7">
                                    <span class="slot-number">Slot #07</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot8" >
                                    <span class="slot-number">Slot #08</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot9">
                                    <span class="slot-number">Slot #09</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot10" >
                                    <span class="slot-number">Slot #10</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot11">
                                    <span class="slot-number">Slot #11</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot12" >
                                    <span class="slot-number">Slot #12</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot13">
                                    <span class="slot-number">Slot #13</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot14" >
                                    <span class="slot-number">Slot #14</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot15">
                                    <span class="slot-number">Slot #15</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot16" >
                                    <span class="slot-number">Slot #16</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot17">
                                    <span class="slot-number">Slot #17</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot18" >
                                    <span class="slot-number">Slot #18</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot19">
                                    <span class="slot-number">Slot #19</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot20" >
                                    <span class="slot-number">Slot #20</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                        </div>
                        
                        <!-- Column 2 -->
                        <div class="col-md-6">
                            <!-- Slot 21-40 -->
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot21">
                                    <span class="slot-number">Slot #21</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot22" >
                                    <span class="slot-number">Slot #22</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot23">
                                    <span class="slot-number">Slot #23</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot24" >
                                    <span class="slot-number">Slot #24</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot25">
                                    <span class="slot-number">Slot #25</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot26" >
                                    <span class="slot-number">Slot #26</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot27">
                                    <span class="slot-number">Slot #27</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot28" >
                                    <span class="slot-number">Slot #28</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot29">
                                    <span class="slot-number">Slot #29</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot30" >
                                    <span class="slot-number">Slot #30</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot31">
                                    <span class="slot-number">Slot #31</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot32" >
                                    <span class="slot-number">Slot #32</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot33">
                                    <span class="slot-number">Slot #33</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot34" >
                                    <span class="slot-number">Slot #34</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot35">
                                    <span class="slot-number">Slot #35</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot36" >
                                    <span class="slot-number">Slot #36</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot37">
                                    <span class="slot-number">Slot #37</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot38" >
                                    <span class="slot-number">Slot #38</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot39">
                                    <span class="slot-number">Slot #39</span>
                                </div>
                                <span class="slot-status status-available">Available</span>
                            </div>
                            
                            <div class="slot-item">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="slot-checkbox" id="slot40" >
                                    <span class="slot-number">Slot #40</span>
                                </div>
                                <span class="slot-status status-booked">Booked</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Book Button -->
                    <div class="text-center mt-5">
                        <button class="btn btn-primary btn-lg px-5 rounded-pill" id="bookBtn">
                            <i class="fas fa-ticket-alt me-2"></i> BOOK SELECTED SLOT
                        </button>
                    </div>
                    
                    <!-- Countdown Timer -->
                    <div class="countdown-box">
                        <h5 class="text-primary mb-3">Tournament Starts In:</h5>
                        <div class="d-flex justify-content-center gap-4">
                            <div>
                                <div class="countdown-value" id="hours">03</div>
                                <div class="countdown-label">Hours</div>
                            </div>
                            <div>
                                <div class="countdown-value" id="minutes">45</div>
                                <div class="countdown-label">Minutes</div>
                            </div>
                            <div>
                                <div class="countdown-value" id="seconds">22</div>
                                <div class="countdown-label">Seconds</div>
                            </div>
                        </div>
                    </div>
                </div>
    </div>
    
     


    <script>
    // Initially remove all checks and set to available
    document.querySelectorAll('.slot-checkbox').forEach(checkbox => {
        checkbox.checked = false;
        const slotItem = checkbox.closest('.slot-item');
        const slotStatus = slotItem.querySelector('.slot-status');
        slotStatus.textContent = 'Available';
        slotStatus.classList.remove('status-booked');
        slotStatus.classList.add('status-available');
        checkbox.disabled = false;
        slotItem.style.opacity = '1';
    });

    // Track selected slot
    let selectedSlot = null;

    // Slot Selection Logic
    document.querySelectorAll('.slot-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if(this.checked) {
                // Uncheck previous selection if any
                if(selectedSlot && selectedSlot !== this) {
                    selectedSlot.checked = false;
                    const prevSlotItem = selectedSlot.closest('.slot-item');
                    const prevSlotStatus = prevSlotItem.querySelector('.slot-status');
                    prevSlotStatus.textContent = 'Available';
                    prevSlotStatus.classList.remove('status-booked');
                    prevSlotStatus.classList.add('status-available');
                }
                
                // Set new selection
                selectedSlot = this;
                const slotItem = this.closest('.slot-item');
                const slotStatus = slotItem.querySelector('.slot-status');
                
                // Update the slot to booked (but not confirmed yet)
                slotStatus.textContent = 'Selected';
                slotStatus.classList.remove('status-available');
                slotStatus.classList.add('status-booked');
                
                // Update book button text
                const slotNumber = slotItem.querySelector('.slot-number').textContent;
                document.getElementById('bookBtn').innerHTML = 
                    `<i class="fas fa-check-circle me-2"></i> CONFIRM ${slotNumber.toUpperCase()}`;
            } else {
                // If unchecked, revert to available
                if(selectedSlot === this) {
                    const slotItem = this.closest('.slot-item');
                    const slotStatus = slotItem.querySelector('.slot-status');
                    slotStatus.textContent = 'Available';
                    slotStatus.classList.remove('status-booked');
                    slotStatus.classList.add('status-available');
                    selectedSlot = null;
                    document.getElementById('bookBtn').innerHTML = 
                        `<i class="fas fa-ticket-alt me-2"></i> SELECT A SLOT FIRST`;
                }
            }
        });
    });
    
    // Confirm Button Click
    document.getElementById('bookBtn').addEventListener('click', function() {
        if(selectedSlot) {
            // Final confirmation - disable all other slots
            document.querySelectorAll('.slot-checkbox').forEach(cb => {
                if(cb !== selectedSlot) {
                    cb.disabled = true;
                    cb.closest('.slot-item').style.opacity = '0.6';
                }
            });
            
            // Update status to "Booked"
            const slotItem = selectedSlot.closest('.slot-item');
            const slotStatus = slotItem.querySelector('.slot-status');
            slotStatus.textContent = 'Booked';
            
            // Change button to show booked status
            const slotNumber = slotItem.querySelector('.slot-number').textContent;
            document.getElementById('bookBtn').innerHTML = 
                `<i class="fas fa-check-circle me-2"></i> ${slotNumber.toUpperCase()} BOOKED`;
            document.getElementById('bookBtn').classList.add('disabled');
            
            alert(`Slot ${slotNumber} confirmed! Redirecting to payment...`);
            // In real implementation, redirect to payment page
        } else {
            alert('Please select a slot first!');
        }
    });
    
    // Countdown Timer
    function updateCountdown() {
        const now = new Date();
        const midnight = new Date();
        midnight.setHours(24, 0, 0, 0);
        
        const diff = midnight - now;
        
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
    }
    
    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>


  @endsection