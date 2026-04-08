<?php
session_start();
$name=$gender=$phone=$email=$city = "";
$name=$_SESSION["name"];
$gender=$_SESSION["gender"];
$phone=$_SESSION["phone"];
$city=$_SESSION["city"];
$email=$_SESSION["email"];
$gold=$_SESSION["member"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Change Password">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - MovieBazaar</title>
    <link href='../css/style.css' rel="stylesheet">
    <link href='../css/modern.css' rel="stylesheet">
    <link rel="icon" href="../img/logo2.png">
    <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
    <script src="../js/index.js"></script>
    <style>
        .change-password-container {
            max-width: 600px;
            margin: 0 auto;
            padding: var(--space-12) var(--space-6);
        }
        
        .page-header {
            text-align: center;
            margin-bottom: var(--space-10);
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            color: var(--light);
            margin-bottom: var(--space-3);
        }
        
        .page-header p {
            color: var(--light-400);
            font-size: 1.05rem;
        }
        
        .password-form-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: var(--space-8);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: var(--shadow-lg);
        }
        
        .form-group {
            margin-bottom: var(--space-6);
        }
        
        .form-label {
            display: block;
            color: var(--light-300);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: var(--space-3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-input-wrapper {
            position: relative;
        }
        
        .form-input {
            width: 100%;
            padding: var(--space-4) var(--space-5);
            padding-left: var(--space-12);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            color: var(--light);
            font-size: 1rem;
            transition: all var(--transition-base);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.1);
        }
        
        .form-input-icon {
            position: absolute;
            left: var(--space-4);
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-400);
            font-size: 1.1rem;
        }
        
        .password-requirements {
            background: rgba(229, 9, 20, 0.1);
            border-left: 3px solid var(--primary);
            padding: var(--space-4);
            border-radius: var(--radius-md);
            margin-bottom: var(--space-6);
        }
        
        .password-requirements h4 {
            color: var(--primary);
            font-size: 0.9rem;
            margin-bottom: var(--space-2);
            font-weight: 600;
        }
        
        .password-requirements ul {
            margin: 0;
            padding-left: var(--space-5);
            color: var(--light-400);
            font-size: 0.85rem;
            line-height: 1.8;
        }
        
        .form-actions {
            display: flex;
            gap: var(--space-4);
            margin-top: var(--space-8);
        }
        
        .btn {
            flex: 1;
            padding: var(--space-5) var(--space-6);
            border-radius: var(--radius-md);
            font-size: 1.05rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-3);
            transition: all var(--transition-base);
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 16px rgba(229, 9, 20, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(229, 9, 20, 0.4);
        }
        
        .btn-secondary {
            background: var(--glass-bg);
            color: var(--light);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-secondary:hover {
            background: var(--glass-bg-hover);
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
    <script>
        function validatePasswordForm() {
            const password = document.forms["changeform"]["password"].value;
            const confirmPassword = document.forms["changeform"]["confirmpassword"].value;
            
            if (password === "" || confirmPassword === "") {
                alert("Please fill in all fields");
                return false;
            }
            
            if (password.length < 6) {
                alert("Password must be at least 6 characters long");
                return false;
            }
            
            if (password !== confirmPassword) {
                alert("Passwords do not match. Please try again.");
                return false;
            }
            
            return true;
        }
    </script>
</head>
<body>
<?php 
if (!isset($flash)) $flash = null; 
include __DIR__ . '/../includes/flash.php'; 
require_once __DIR__ . '/../includes/components/navbar.php';
renderNavbar('home', $name, $gold);
?>
    
    <div class="change-password-container">
        <div class="page-header">
            <h1><i class="fas fa-key" style="color: var(--primary);"></i> Change Password</h1>
            <p>Update your account password securely</p>
        </div>
        
        <div class="password-form-card">
            <div class="password-requirements">
                <h4><i class="fas fa-shield-alt"></i> Password Requirements</h4>
                <ul>
                    <li>At least 6 characters long</li>
                    <li>Both passwords must match</li>
                    <li>Use a strong, unique password</li>
                </ul>
            </div>
            
            <form method="POST" name="changeform" onsubmit="return validatePasswordForm()">
                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock"></i> New Password
                    </label>
                    <div class="form-input-wrapper">
                        <i class="fas fa-lock form-input-icon"></i>
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            class="form-input" 
                            placeholder="Enter your new password"
                            required
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirmpassword">
                        <i class="fas fa-check-circle"></i> Confirm Password
                    </label>
                    <div class="form-input-wrapper">
                        <i class="fas fa-check-circle form-input-icon"></i>
                        <input 
                            type="password" 
                            id="confirmpassword"
                            name="confirmpassword" 
                            class="form-input" 
                            placeholder="Confirm your new password"
                            required
                        >
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="changed" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Update Password
                    </button>
                    <a href="profile.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <?php
    if(isset($_POST["password"]) && isset($_POST["confirmpassword"]))
    {
        if($_POST["password"]==$_POST["confirmpassword"])
        {
            $pwd = password_hash($_POST["password"], PASSWORD_DEFAULT);
            require_once __DIR__ . '/../includes/connection.php';
            
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $stmt = $conn->prepare("UPDATE login SET Password=? WHERE Name=?");
            $stmt->bind_param("ss", $pwd, $name);
            
            if ($stmt->execute()) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Password changed successfully!'
                ];
                echo "<script>window.location.replace('profile.php');</script>";
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Failed to update password. Please try again.'
                ];
            }
            
            $stmt->close();
            $conn->close();
        }
        else{
            echo "<script>alert('The Passwords don\\'t match');
            window.location.replace('changepwd.php');</script>";
        }
    }
    
    require_once __DIR__ . '/../includes/components/footer.php';
    renderFooter('../');
    ?>
</body>
</html>