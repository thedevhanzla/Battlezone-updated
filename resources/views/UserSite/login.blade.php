   
   @extends("UserSite.layouts.app")
   @section("content")
      <div class="login-box">
            <div class="auth-header">
                <h2 id="welcomeTitle">Welcome Back!</h2>
                <p id="welcomeSubtitle">Please enter your details to login</p>
            </div>
            
            <div class="auth-content">
                <!-- Login Form -->
                <form id="loginForm" action="index.html">
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="loginEmail" class="form-control" placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                            <button type="button" class="password-toggle" id="loginPasswordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-auth">Login</button>
                    
                    <div class="form-footer">
                        <a href="#">Forgot password?</a>
                    </div>
                    <div class="form-footer">
                        Not a member? <a href="#" id="showRegister">Sign up now</a>
                    </div>
                </form>
</div>



    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="{{asset('js/app.js')}}"></script>
                @endsection

            
             