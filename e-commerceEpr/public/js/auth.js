 document.addEventListener('DOMContentLoaded', function() {
            // Toggle between login and register forms
            const showRegisterLink = document.getElementById('show-register');
            const showLoginLink = document.getElementById('show-login');
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            
            showRegisterLink.addEventListener('click', function(e) {
                e.preventDefault();
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
                
                // Hide alerts and error messages when switching forms
                hideAllAlerts();
                hideAllRequiredFields();
            });
            
            showLoginLink.addEventListener('click', function(e) {
                e.preventDefault();
                registerForm.classList.remove('active');
                loginForm.classList.add('active');
                
                // Hide alerts and error messages when switching forms
                hideAllAlerts();
                hideAllRequiredFields();
            });
            
            // Function to hide all alerts
            function hideAllAlerts() {
                document.getElementById('login-success').classList.remove('show');
                document.getElementById('login-error').classList.remove('show');
                document.getElementById('register-success').classList.remove('show');
                document.getElementById('register-error').classList.remove('show');
            }
            
            // Function to hide all required field messages
            function hideAllRequiredFields() {
                const requiredFields = document.querySelectorAll('.required-field');
                requiredFields.forEach(field => {
                    field.classList.remove('show');
                });
            }
            
            // Password toggle functionality
            const passwordToggles = document.querySelectorAll('.password-toggle');
            
            passwordToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const passwordInput = this.previousElementSibling;
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        this.classList.remove('fa-eye');
                        this.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        this.classList.remove('fa-eye-slash');
                        this.classList.add('fa-eye');
                    }
                });
            });
            
            // Dynamic district selection based on city
            const citySelect = document.getElementById('register-city');
            const districtSelect = document.getElementById('register-district');
            const districtOptions = districtSelect.querySelectorAll('option');
            
            citySelect.addEventListener('change', function() {
                const selectedCity = this.value;
                
                // Reset district selection
                districtSelect.value = '';
                
                // Show/hide district options based on selected city
                districtOptions.forEach(option => {
                    if (option.value === '') {
                        // Keep the default "Pilih Kecamatan" option
                        return;
                    }
                    
                    const optionCity = option.getAttribute('data-city');
                    if (optionCity === selectedCity) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
            
            // Initialize district options (hide all except default)
            districtOptions.forEach(option => {
                if (option.value !== '') {
                    option.style.display = 'none';
                }
            });
            
            // Login form submission
            const loginFormElement = document.getElementById('login-form-element');
            const loginSuccess = document.getElementById('login-success');
            const loginError = document.getElementById('login-error');
            
            loginFormElement.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('login-email').value;
                const password = document.getElementById('login-password').value;
                
                // Hide previous alerts and error messages
                hideAllAlerts();
                hideAllRequiredFields();
                
                // Validation
                let isValid = true;
                
                if (!email) {
                    document.getElementById('login-email-error').classList.add('show');
                    isValid = false;
                }
                
                if (!password) {
                    document.getElementById('login-password-error').classList.add('show');
                    isValid = false;
                }
                
                if (isValid) {
                    // Simulate API call
                    setTimeout(() => {
                        // For demo purposes, we'll assume login is successful
                        // In a real application, you would check credentials against a database
                        loginSuccess.classList.add('show');
                        
                        // Redirect to home page after successful login
                        setTimeout(() => {
                            window.location.href = 'index.html';
                        }, 2000);
                    }, 1000);
                } else {
                    loginError.classList.add('show');
                }
            });
            
            // Register form submission
            const registerFormElement = document.getElementById('register-form-element');
            const registerSuccess = document.getElementById('register-success');
            const registerError = document.getElementById('register-error');
            
            registerFormElement.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const name = document.getElementById('register-name').value;
                const email = document.getElementById('register-email').value;
                const phone = document.getElementById('register-phone').value;
                const city = document.getElementById('register-city').value;
                const district = document.getElementById('register-district').value;
                const address = document.getElementById('register-address').value;
                const password = document.getElementById('register-password').value;
                const confirmPassword = document.getElementById('register-confirm-password').value;
                const agreeTerms = document.getElementById('agree-terms').checked;
                
                // Hide previous alerts and error messages
                hideAllAlerts();
                hideAllRequiredFields();
                
                // Validation
                let isValid = true;
                
                if (!name) {
                    document.getElementById('register-name-error').classList.add('show');
                    isValid = false;
                }
                
                if (!email) {
                    document.getElementById('register-email-error').classList.add('show');
                    isValid = false;
                }
                
                if (!phone) {
                    document.getElementById('register-phone-error').classList.add('show');
                    isValid = false;
                }
                
                if (!city) {
                    document.getElementById('register-city-error').classList.add('show');
                    isValid = false;
                }
                
                if (!district) {
                    document.getElementById('register-district-error').classList.add('show');
                    isValid = false;
                }
                
                if (!address) {
                    document.getElementById('register-address-error').classList.add('show');
                    isValid = false;
                }
                
                if (!password) {
                    document.getElementById('register-password-error').classList.add('show');
                    isValid = false;
                }
                
                if (!confirmPassword) {
                    document.getElementById('register-confirm-password-error').classList.add('show');
                    isValid = false;
                }
                
                if (password && confirmPassword && password !== confirmPassword) {
                    registerError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password dan konfirmasi password tidak cocok.';
                    registerError.classList.add('show');
                    isValid = false;
                }
                
                if (!agreeTerms) {
                    registerError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Anda harus menyetujui syarat dan ketentuan.';
                    registerError.classList.add('show');
                    isValid = false;
                }
                
                if (isValid) {
                    // Simulate API call
                    setTimeout(() => {
                        // For demo purposes, we'll assume registration is successful
                        registerSuccess.classList.add('show');
                        
                        // Reset form
                        registerFormElement.reset();
                        
                        // Switch to login form after successful registration
                        setTimeout(() => {
                            registerForm.classList.remove('active');
                            loginForm.classList.add('active');
                            registerSuccess.classList.remove('show');
                        }, 3000);
                    }, 1000);
                }
            });
            
            // Forgot password functionality
            const forgotPasswordLink = document.getElementById('forgot-password');
            
            forgotPasswordLink.addEventListener('click', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('login-email').value;
                
                if (email) {
                    // In a real application, this would send a password reset email
                    alert(`Link reset password telah dikirim ke ${email}`);
                } else {
                    alert('Silakan masukkan email Anda terlebih dahulu');
                }
            });
            
            // Google login functionality
            const loginGoogleBtn = document.getElementById('login-google');
            const registerGoogleBtn = document.getElementById('register-google');
            
            loginGoogleBtn.addEventListener('click', function() {
                // In a real application, this would initiate Google OAuth flow
                alert('Mengarahkan ke login dengan Google...');
                
                // Simulate successful login
                setTimeout(() => {
                    loginSuccess.classList.add('show');
                    
                    // Redirect to home page after successful login
                    setTimeout(() => {
                        window.location.href = 'index.html';
                    }, 2000);
                }, 1000);
            });
            
            registerGoogleBtn.addEventListener('click', function() {
                // In a real application, this would initiate Google OAuth flow
                alert('Mengarahkan ke pendaftaran dengan Google...');
                
                // Simulate successful registration
                setTimeout(() => {
                    registerSuccess.classList.add('show');
                    
                    // Switch to login form after successful registration
                    setTimeout(() => {
                        registerForm.classList.remove('active');
                        loginForm.classList.add('active');
                        registerSuccess.classList.remove('show');
                    }, 3000);
                }, 1000);
            });
        });