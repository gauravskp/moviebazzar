<?php
// Login handler must run before any output to allow header() redirects.
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
  require_once __DIR__ . '/includes/connection.php';
  
  if ($conn->connect_error) {
    $flash = ['type' => 'error', 'message' => 'Database connection failed'];
  } else {
    $un = $_POST['username'];
    $pwd = $_POST['password'];
    $stmt = $conn->prepare("SELECT Name, Gender, Phone_no, City, Email, Member, Password FROM login WHERE Username=? LIMIT 1");
    $stmt->bind_param('s', $un);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
      $row = $result->fetch_assoc();
      $hash = $row['Password'];
      if (password_verify($pwd, $hash)) {
        // authenticated
        $_SESSION['name'] = $row['Name'];
        $_SESSION['gender'] = $row['Gender'];
        $_SESSION['phone'] = $row['Phone_no'];
        $_SESSION['city'] = $row['City'];
        $_SESSION['email'] = $row['Email'];
        $_SESSION['member'] = $row['Member'];
        $stmt->close();
        $conn->close();
        // use router path for consistency
        header('Location: index.php?r=index');
        exit;
      } else {
        $flash = ['type' => 'error', 'message' => 'Wrong Username/Password'];
      }
    } else {
      $flash = ['type' => 'error', 'message' => 'Wrong Username/Password'];
    }
    $stmt->close();
    $conn->close();
  }
}

// Check for session flash
if (isset($_SESSION['flash'])) {
  $flash = $_SESSION['flash'];
  unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="description" content="Login Page">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - MovieBazaar</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/d3a7f46eb0.js" crossorigin="anonymous"></script>

  <!-- Favicon -->
  <link rel="icon" href="img/logo2.png">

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
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.15);
      border: none;
      color: #fff;
      padding: 0.75rem 1rem;
      border-radius: 10px;
    }

    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.25);
      box-shadow: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: #ccc;
    }

    .btn-login {
      background-color: #ffb92a;
      color: #1e1e2f;
      font-weight: 600;
      transition: all 0.3s ease;
      border-radius: 10px;
    }

    .btn-login:hover {
      background-color: #ffcb4d;
      transform: translateY(-2px);
    }

    .logo-title {
      font-size: 2rem;
      color: #ffb92a;
      font-weight: 600;
    }

    a {
      color: #ccc;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    a:hover {
      color: #ffb92a;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
<?php 
if (!isset($flash)) $flash = null;
include __DIR__ . '/includes/flash.php'; 
?>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card p-4 p-md-5 text-center">
          <h1 class="logo-title mb-2">MovieBazaar</h1>
          <h5 class="mb-4 text-light">Login to your account</h5>

          <form method="POST" name="loginform">
            <div class="mb-3 text-start">
              <label class="form-label text-light"><i class="fas fa-user me-2"></i>Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3 text-start">
              <label class="form-label text-light"><i class="fas fa-lock me-2"></i>Password</label>
              <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-login btn-lg mt-3">Login</button>
            </div>

            <div class="mt-4">
              
              <a href="user/create_user.php" class="d-block">Don’t have an account? Sign up</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

