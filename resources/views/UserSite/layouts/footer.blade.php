    <!-- Footer -->
    <footer class="pt-5 pb-4" style="background-color: #0A0E13;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-4"><span class="text-primary">Battle</span>Zone</h4>
                    <p style="color: #aaa;">
                        Pakistan's premier Free Fire tournament platform with daily cash prizes and Giveways.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-discord"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="fw-bold mb-4">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('UserSite.index') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.about') }}">About</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.tournaments') }}">Tournaments</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.contact') }}">Contact</a></li>
                    </ul>
                </div>
                
               <div class="col-lg-2 col-md-4">
                    <h5 class="fw-bold mb-4">Legal</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('UserSite.privacy') }}">Privacy Policy</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.termsservices') }}">Terms of Service</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.refund') }}">Refund Policy</a></li>
                        <li class="mb-2"><a href="{{ route('UserSite.responsiblegaming') }}">Responsible Gaming</a></li>
                    </ul>
                </div>
                
            <div class="col-lg-4 col-md-4">
                    <h5 class="fw-bold mb-4">Payment Methods</h5>
                    <div class="d-flex flex-wrap gap-4 mb-4" >
                        <a href="" style="text-decoration: underline; color: white;"><img src="{{ asset('/img/jazzcash.png') }}" alt="" height = "50"></a>
                        <a href="" style="text-decoration: underline; color: white;"><img src="{{ asset('/img/easypaisa.png') }}" alt="" height = "45"></a>
                    </div>
                    
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0" style="color: #666;">&copy; 2025 FFChamps. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0" style="color: #666;">
                        Not affiliated with Garena or Free Fire. For entertainment purposes only.
                    </p>
                </div>
            </div>
        </div>
    </footer>