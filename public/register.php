<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Star Roofing & Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/register.css">
</head>
<body>
    <header class="navbar" id="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <img src="../assets/images/logo.png" alt="star roofing logo">
            </div>
            
            <!-- Desktop Nav -->
            <nav class="navbar-links">
                <a href="homepage.php">Home</a>
                <a href="homepage.php#about">About</a>
                <a href="homepage.php#services">Services</a>
                <a href="homepage.php#contact">Contact</a>
                <a href="login.php">Log In</a>
            </nav>
        </div>
    </header>

    <div class="register-container">
        <div class="register-box">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h1>Create Account</h1>
                <p>Join Star Roofing & Construction</p>
                
                <div class="progress-bar" id="progressBar">
                    <div class="progress-step active" id="step1">
                        1
                        <span class="step-label">Biodata</span>
                    </div>
                    <div class="progress-step inactive" id="step2">
                        2
                        <span class="step-label">Account</span>
                    </div>
                </div>
            </div>
            
            <div class="register-body">
                <form id="registerForm" action="../includes/register-process.php" method="POST">
                    <!-- Biodata Section -->
                    <div class="form-section active" id="section1">
                        <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Personal Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="middleName">Middle Name</label>
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="middleName" name="middleName" placeholder="Enter your middle name">
                            </div>
                            
                            <div class="form-group">
                                <label for="birthdate">Date of Birth</label>
                                <i class="fas fa-calendar input-icon"></i>
                                <input type="date" id="birthdate" name="birthdate" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contactNumber">Contact Number</label>
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel" id="contactNumber" name="contactNumber" placeholder="e.g. 09123456789" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <i class="fas fa-venus-mars input-icon"></i>
                                <select id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <h2 style="color: #1a365d; margin: 2rem 0 1.5rem;">Address Information</h2>
                        
                        <div class="address-row">
                            <div class="form-group">
                                <label for="region">Region</label>
                                <i class="fas fa-map input-icon"></i>
                                <select id="region" name="region" required>
                                    <option value="">Select Region</option>
                                    <option value="region1">Region I - Ilocos Region</option>
                                    <option value="region2">Region II - Cagayan Valley</option>
                                    <option value="region3">Region III - Central Luzon</option>
                                    <option value="ncr">National Capital Region (NCR)</option>
                                    <!-- More regions would be added in a real implementation -->
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="province">Province</label>
                                <i class="fas fa-map input-icon"></i>
                                <select id="province" name="province" required>
                                    <option value="">Select Province</option>
                                    <option value="nueva_ecija">Nueva Ecija</option>
                                    <option value="pampanga">Pampanga</option>
                                    <option value="bulacan">Bulacan</option>
                                    <option value="tarlac">Tarlac</option>
                                    <!-- More provinces would be added in a real implementation -->
                                </select>
                            </div>
                        </div>
                        
                        <div class="address-row">
                            <div class="form-group">
                                <label for="municipality">Municipality/City</label>
                                <i class="fas fa-city input-icon"></i>
                                <select id="municipality" name="municipality" required>
                                    <option value="">Select Municipality/City</option>
                                    <option value="cabanatuan">Cabanatuan City</option>
                                    <option value="gapan">Gapan City</option>
                                    <option value="san_jose">San Jose City</option>
                                    <option value="palayan">Palayan City</option>
                                    <!-- More municipalities would be added in a real implementation -->
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="barangay">Barangay</label>
                                <i class="fas fa-map-marker input-icon"></i>
                                <select id="barangay" name="barangay" required>
                                    <option value="">Select Barangay</option>
                                    <option value="san_juan">San Juan</option>
                                    <option value="san_roque">San Roque</option>
                                    <option value="san_isidro">San Isidro</option>
                                    <option value="san_antonio">San Antonio</option>
                                    <!-- More barangays would be added in a real implementation -->
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="street">Street Address</label>
                            <i class="fas fa-road input-icon"></i>
                            <textarea id="street" name="street" placeholder="House No., Street Name, Subdivision, etc." required></textarea>
                        </div>
                        
                        <div class="form-navigation">
                            <div></div> <!-- Empty div for spacing -->
                            <button type="button" class="nav-button next" id="nextToAccount">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Account Information Section -->
                    <div class="form-section" id="section2">
                        <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Account Information</h2>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                            <div class="password-strength">
                                <div class="password-strength-bar"></div>
                            </div>
                            <div class="password-feedback" id="passwordFeedback"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                            <div id="confirmFeedback"></div>
                        </div>
                        
                        <div class="terms">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                        </div>
                        
                        <div class="form-navigation">
                            <button type="button" class="nav-button prev" id="backToBiodata">
                                <i class="fas fa-arrow-left"></i> Back
                            </button>
                            <button type="submit" class="nav-button">
                                Create Account <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-bottom">
                <p>© 2023 Star Roofing & Construction. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Form navigation
        document.getElementById('nextToAccount').addEventListener('click', function() {
            // Validate biodata section first
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const birthdate = document.getElementById('birthdate').value;
            const contactNumber = document.getElementById('contactNumber').value;
            const gender = document.getElementById('gender').value;
            const region = document.getElementById('region').value;
            const province = document.getElementById('province').value;
            const municipality = document.getElementById('municipality').value;
            const barangay = document.getElementById('barangay').value;
            const street = document.getElementById('street').value;
            
            if (!firstName || !lastName || !birthdate || !contactNumber || !gender || 
                !region || !province || !municipality || !barangay || !street) {
                alert('Please fill out all required fields in the Biodata section');
                return;
            }
            
            // Switch to account section
            document.getElementById('section1').classList.remove('active');
            document.getElementById('section2').classList.add('active');
            
            // Update progress bar
            document.getElementById('step1').classList.remove('active');
            document.getElementById('step1').classList.add('inactive');
            document.getElementById('step2').classList.remove('inactive');
            document.getElementById('step2').classList.add('active');
            document.getElementById('progressBar').classList.add('step-2-active');
        });
        
        document.getElementById('backToBiodata').addEventListener('click', function() {
            // Switch back to biodata section
            document.getElementById('section2').classList.remove('active');
            document.getElementById('section1').classList.add('active');
            
            // Update progress bar
            document.getElementById('step2').classList.remove('active');
            document.getElementById('step2').classList.add('inactive');
            document.getElementById('step1').classList.remove('inactive');
            document.getElementById('step1').classList.add('active');
            document.getElementById('progressBar').classList.remove('step-2-active');
        });
        
        // Password strength meter
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.querySelector('.password-strength-bar');
            const feedback = document.getElementById('passwordFeedback');
            let strength = 0;
            let feedbackText = '';
            
            // Reset classes
            strengthBar.parentElement.className = 'password-strength';
            
            if (password.length > 0) {
                // Check password strength
                if (password.length < 6) {
                    feedbackText = 'Password is too short';
                } else {
                    strength += 1;
                    
                    if (password.length >= 8) strength += 1;
                    if (/[A-Z]/.test(password)) strength += 1;
                    if (/[0-9]/.test(password)) strength += 1;
                    if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                    
                    // Apply visual feedback
                    if (strength < 2) {
                        strengthBar.parentElement.classList.add('password-weak');
                        feedbackText = 'Weak password';
                    } else if (strength < 4) {
                        strengthBar.parentElement.classList.add('password-medium');
                        feedbackText = 'Medium strength password';
                    } else {
                        strengthBar.parentElement.classList.add('password-strong');
                        feedbackText = 'Strong password';
                    }
                }
            }
            
            feedback.textContent = feedbackText;
        });
        
        // Confirm password validation
        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const feedback = document.getElementById('confirmFeedback');
            
            if (confirmPassword.length > 0) {
                if (password !== confirmPassword) {
                    feedback.innerHTML = '<span style="color: #e53e3e;">Passwords do not match</span>';
                } else {
                    feedback.innerHTML = '<span style="color: #38a169;">Passwords match</span>';
                }
            } else {
                feedback.textContent = '';
            }
        });
        
        // Form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match');
                return;
            }
            
            if (!terms) {
                alert('You must agree to the Terms of Service and Privacy Policy');
                return;
            }
            
            // If validation passes, submit the form
            alert('Account created successfully!'); // In a real implementation, this would submit to the server
            // this.submit();
        });
    </script>
</body>
</html>