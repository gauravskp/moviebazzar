<?php
// Use exceptions for mysqli so we can catch DB errors in try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$flash = null; // ['type' => 'success'|'error', 'message' => '...']
try {
  require_once __DIR__ . '/../includes/connection.php';

  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"])) {
    $name = trim($_POST["name"]);
    $gender = $_POST["gender"] ?? '';
    $phoneno = trim($_POST["phoneno"]);
    $email = trim($_POST["email"]);
    $city = trim($_POST["city"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"] ?? '';
    $confirmpassword = $_POST["confirmpassword"] ?? '';

    if (empty($gender)) {
      throw new Exception('Please select a gender.');
    }
    if ($password !== $confirmpassword) {
      throw new Exception('Passwords do not match.');
    }

  // Check if email/username exists (login table has no `id` column)
  // use a lightweight existence check instead
  $stmt = $conn->prepare("SELECT 1 FROM login WHERE Email=? OR Username=? LIMIT 1");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
      $stmt->close();
      throw new Exception('Account already exists with this Email or Username.');
    }
    $stmt->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $member = 'silver'; // Default membership
  $stmt = $conn->prepare("INSERT INTO login (Name, Gender, Phone_no, Email, City, Username, Password, Member) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $gender, $phoneno, $email, $city, $username, $hashedPassword, $member);

    if ($stmt->execute()) {
      $flash = ['type' => 'success', 'message' => 'Account created successfully. Redirecting to login...'];
      // do not exit here; let the page render the flash and perform a client-side redirect
    } else {
      throw new Exception('Error creating account. Try again.');
    }
    $stmt->close();
  }
} catch (Exception $e) {
    echo $e->getMessage();
  // Map mysqli exceptions or other errors to user-friendly flash messages
  $flash = ['type' => 'error', 'message' => $e->getMessage() ?: 'An unexpected error occurred.'];
}
if (isset($conn) && $conn instanceof mysqli) $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="description" content="User Registration">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - MovieBazaar</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>
  <link rel="icon" href="../img/logo2.png">

  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #1e1e2f, #2d2d44);
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }

    .card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      animation: fadeIn 0.8s ease;
      width: 100%;
      max-width: 850px;
      padding: 40px;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.15);
      border: none;
      color: #fff;
      border-radius: 10px;
      padding: 0.75rem 1rem;
    }

    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.25);
      box-shadow: none;
      color: #fff;
    }

    .form-control::placeholder { color: #ccc; }

    /* Modern Custom Dropdown */
    .dropdown-modern {
      position: relative;
      width: 100%;
    }

    .dropdown-toggle-custom {
      width: 100%;
      background-color: rgba(255, 255, 255, 0.15);
      border: none;
      color: #fff;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      text-align: left;
      transition: background 0.3s ease;
    }

    .dropdown-toggle-custom:hover,
    .dropdown-toggle-custom:focus {
      background-color: rgba(255, 255, 255, 0.25);
      outline: none;
    }

    .dropdown-menu-custom {
      background: rgba(30, 30, 47, 0.95);
      border: none;
      border-radius: 10px;
      margin-top: 5px;
      width: 100%;
      color: #fff;
      padding: 5px 0;
    }

    .dropdown-menu-custom .dropdown-item {
      color: #ddd;
      padding: 10px 15px;
      transition: background 0.2s ease;
    }

    .dropdown-menu-custom .dropdown-item:hover {
      background-color: rgba(255, 185, 42, 0.15);
      color: #ffb92a;
    }

    .btn-signup {
      background-color: #ffb92a;
      color: #1e1e2f;
      font-weight: 600;
      transition: all 0.3s ease;
      border-radius: 10px;
    }

    .btn-signup:hover {
      background-color: #ffcb4d;
      transform: translateY(-2px);
    }

    .logo-title {
      font-size: 2.2rem;
      color: #ffb92a;
      font-weight: 600;
      text-align: center;
      margin-bottom: 10px;
    }

    a {
      color: #ccc;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    a:hover { color: #ffb92a; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card mx-auto">
      <h1 class="logo-title">MovieBazaar</h1>
      <h5 class="text-center mb-4 text-light">Create Your Account</h5>

      <form method="POST">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-user me-2"></i>Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Full Name" autocomplete="name" required>
          </div>

          <!-- Modern Dropdown -->
          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-venus-mars me-2"></i>Gender</label>
            <div class="dropdown-modern">
              <button type="button" class="dropdown-toggle-custom" id="genderDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <span id="selectedGender">Select Gender</span>
                <i class="fas fa-chevron-down float-end"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="genderDropdown">
                <li><button class="dropdown-item" type="button" data-value="Male">Male</button></li>
                <li><button class="dropdown-item" type="button" data-value="Female">Female</button></li>
                <li><button class="dropdown-item" type="button" data-value="Other">Other</button></li>
              </ul>
              <input type="hidden" name="gender" id="genderInput" required>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-phone me-2"></i>Phone Number</label>
            <input type="text" name="phoneno" class="form-control" placeholder="Phone number" autocomplete="tel" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-envelope me-2"></i>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" autocomplete="email" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-city me-2"></i>City</label>
            <input type="text" name="city" class="form-control" placeholder="City" autocomplete="address-level2" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-user-circle me-2"></i>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Username" autocomplete="username" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-lock me-2"></i>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light"><i class="fas fa-lock me-2"></i>Confirm Password</label>
            <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password" autocomplete="new-password" required>
          </div>

          <div class="col-12 d-grid mt-3">
            <button type="submit" class="btn btn-signup btn-lg">Sign Up</button>
          </div>
        </div>

        <p class="text-center mt-3">
          Already have an account?
          <a href="../index.php?r=login">Login</a>
        </p>
      </form>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    /* Modern flash card */
    .flash-card {
      position: fixed;
      right: 20px;
      top: 20px;
      min-width: 260px;
      max-width: 420px;
      z-index: 2000;
      border-radius: 12px;
      padding: 16px 18px;
      color: #111;
      box-shadow: 0 8px 30px rgba(2,6,23,0.35);
      display: flex;
      gap: 12px;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      transform: translateY(-10px);
      opacity: 0;
      transition: transform .3s ease, opacity .3s ease;
    }
    .flash-card.show { transform: translateY(0); opacity: 1; }
    .flash-card.success { background: linear-gradient(135deg,#d4f7e4,#a6f0c8); }
    .flash-card.error { background: linear-gradient(135deg,#ffd6d6,#ffb3b3); }
    .flash-card .icon { font-size: 20px; }
    .flash-card .message { flex: 1; font-size: 14px; }
    .flash-card .close { cursor: pointer; margin-left: 8px; opacity: .7; }
  </style>

  <div id="flashContainer">
    <?php if (!empty($flash)): ?>
      <div id="flashCard" class="flash-card <?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?> show" role="status">
        <div class="icon"><?php echo $flash['type'] === 'success' ? '✅' : '⚠️'; ?></div>
        <div class="message"><?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="close" onclick="hideFlash()">✕</div>
      </div>
    <?php endif; ?>
  </div>

  <script>
    // Handle custom dropdown
    document.querySelectorAll('.dropdown-item').forEach(item => {
      item.addEventListener('click', e => {
        const value = e.target.getAttribute('data-value');
        document.getElementById('selectedGender').innerText = value;
        document.getElementById('genderInput').value = value;
      });
    });

    function hideFlash() {
      const el = document.getElementById('flashCard');
      if (!el) return;
      el.classList.remove('show');
      setTimeout(()=> el.remove(), 350);
    }

    // Auto-hide and optional redirect when success
    (function(){
      const flash = <?php echo json_encode($flash ?: null); ?>;
      if (!flash) return;
      const el = document.getElementById('flashCard');
      // Auto-hide after 4s
      setTimeout(hideFlash, 4000);
      // If success, redirect to login after 2.5s
      if (flash.type === 'success') {
        setTimeout(()=> { window.location.href = '../index.php?r=login'; }, 2500);
      }
    })();
  </script>
</body>
</html>
