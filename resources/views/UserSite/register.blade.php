  @extends("UserSite.layouts.app")
   @section("content")
                <form id="registerForm" style="display: none;">
                    <div class="form-group">
                        <label for="registerName">Full In-Game Name</label>
                        <div class="input-wrapper">
                            <input type="text" id="registerName" class="form-control" placeholder="Enter your in-game name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="registerName">In-Game Uid</label>
                        <div class="input-wrapper">
                            <input type="text" id="registerName" class="form-control" placeholder="Enter your in-game uid" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="registerEmail">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="registerEmail" class="form-control" placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPassword">Create Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="registerPassword" class="form-control" placeholder="Create a password" required>
                            <button type="button" class="password-toggle" id="registerPasswordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                @endsection