<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }
        h1 {
            color: #4a5568;
            margin-bottom: 10px;
            text-align: center;
            font-size: 28px;
        }
        .subtitle {
            color: #718096;
            text-align: center;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            color: #4a5568;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        .user-type-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }
        .user-type-option {
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .user-type-option:hover {
            border-color: #667eea;
        }
        .user-type-option.selected {
            border-color: #667eea;
            background: #f7fafc;
        }
        .user-type-option input {
            display: none;
        }
        .admin-code-field {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: #f7fafc;
            border-radius: 6px;
            border-left: 4px solid #667eea;
        }
        .admin-code-field.show {
            display: block;
        }
        .account-description {
            background: #f7fafc;
            padding: 15px;
            border-radius: 6px;
            margin-top: 10px;
            border-left: 4px solid #667eea;
        }
        .account-description h4 {
            color: #4a5568;
            margin-bottom: 5px;
        }
        .account-description p {
            color: #718096;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .error {
            color: #e53e3e;
            font-size: 14px;
            margin-top: 5px;
            padding: 8px 12px;
            background: #fed7d7;
            border-radius: 4px;
            border-left: 4px solid #e53e3e;
        }
        .error-list {
            background: #fed7d7;
            color: #e53e3e;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #e53e3e;
        }
        .link {
            text-align: center;
            margin-top: 20px;
            color: #4a5568;
            font-size: 14px;
        }
        .link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .link a:hover {
            text-decoration: underline;
        }
        .login-section {
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Create Account</h1>
        <div class="subtitle">Join Junex Tuna Employee Portal</div>

        <!-- Display All Errors -->
        @if($errors->any())
            <div class="error-list">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter at least 8 characters">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirm your password">
            </div>

            <div class="form-group">
                <label>Account Type</label>
                
                @error('user_type')
                    <div class="error">{{ $message }}</div>
                @enderror
                
                <div class="user-type-options">
                    <label class="user-type-option {{ old('user_type') == 'employee' ? 'selected' : '' }}" onclick="selectUserType('employee')">
                        <input type="radio" name="user_type" value="employee" {{ old('user_type') == 'employee' ? 'checked' : '' }} required>
                        <div>
                            <i class="fas fa-user" style="font-size: 24px; margin-bottom: 5px;"></i>
                            <div>Employee</div>
                        </div>
                    </label>
                    <label class="user-type-option {{ old('user_type') == 'admin' ? 'selected' : '' }}" onclick="selectUserType('admin')">
                        <input type="radio" name="user_type" value="admin" {{ old('user_type') == 'admin' ? 'checked' : '' }}>
                        <div>
                            <i class="fas fa-user-shield" style="font-size: 24px; margin-bottom: 5px;"></i>
                            <div>Administrator</div>
                        </div>
                    </label>
                </div>

                <!-- Admin Code Field (Hidden by default) -->
                <div class="admin-code-field {{ old('user_type') == 'admin' ? 'show' : '' }}" id="adminCodeField">
                    <label for="admin_code">Admin Registration Code</label>
                    <input type="text" id="admin_code" name="admin_code" value="{{ old('admin_code') }}" placeholder="Enter admin code">
                    <small style="color: #718096; font-size: 12px; display: block; margin-top: 5px;">
                        Required for administrator registration. Contact system administrator for the code.
                    </small>
                    @error('admin_code')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Account Description -->
            <div class="account-description" id="accountDescription">
                <h4 id="accountTitle">Employee Account</h4>
                <p id="accountDesc">Regular employee access with attendance tracking, leave requests, and timekeeping features.</p>
            </div>

            <button type="submit">Create Account</button>
        </form>
        
        <div class="login-section">
            <div class="link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        function selectUserType(type) {
            // Remove selected class from all options
            document.querySelectorAll('.user-type-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Check the radio button
            document.querySelector(`input[value="${type}"]`).checked = true;
            
            // Show/hide admin code field
            const adminCodeField = document.getElementById('adminCodeField');
            if (type === 'admin') {
                adminCodeField.classList.add('show');
            } else {
                adminCodeField.classList.remove('show');
            }
            
            // Update account description
            updateAccountDescription(type);
        }

        function updateAccountDescription(type) {
            const title = document.getElementById('accountTitle');
            const desc = document.getElementById('accountDesc');
            
            if (type === 'employee') {
                title.textContent = 'Employee Account';
                desc.textContent = 'Regular employee access with attendance tracking, leave requests, and timekeeping features.';
            } else {
                title.textContent = 'Administrator Account';
                desc.textContent = 'Full system access with employee management, payroll processing, and administrative controls. Admin registration code required.';
            }
        }

        // Initialize selected state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const selectedType = document.querySelector('input[name="user_type"]:checked');
            if (selectedType) {
                selectedType.parentElement.classList.add('selected');
                updateAccountDescription(selectedType.value);
                
                // Show admin code field if admin is selected
                if (selectedType.value === 'admin') {
                    document.getElementById('adminCodeField').classList.add('show');
                }
            } else {
                // Default to employee selection
                document.querySelector('input[value="employee"]').checked = true;
                document.querySelector('input[value="employee"]').parentElement.classList.add('selected');
                updateAccountDescription('employee');
            }
        });
    </script>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>