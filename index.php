
<?php

include ('./conn.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Professional Registration Form</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="./style.css">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  
</head>

<?php

if(isset($_POST['submit'])){
 
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'] ;


$query = "insert into users 
          (fullname, email, password, cpassword)
          values ('$fullname', '$email', '$password', '$cpassword')";

if(mysqli_query($connection, $query)){
  echo "
      <script>
      alert('Registered Successfully')
      window.location.href = './preview.php'
      </script> 
  
  ";
}

else{
  echo "form does'nt regsitered" . mysqli_error($connection);
}

}

?>

<body>

<div class="card shadow-lg register-card p-4">
  <div class="text-center mb-4">
    <h3 class="fw-bold text-primary">Create Account</h3>
    <p class="text-muted small">Register to get started</p>
  </div>

  <form method="post" >
    
    <!-- Full Name -->
    <div class="form-floating mb-3">
      <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Full Name" required>
      <label for="fullname"><i class="bi bi-person me-2"></i>Full Name</label>
    </div>

    <!-- Email -->
    <div class="form-floating mb-3">
      <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
      <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
    </div>

    <!-- Password -->
    <div class="form-floating mb-2">
      <input type="password" class="form-control" id="password" name="password" placeholder="Password" required onkeyup="checkStrength()">
      <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
    </div>

    <!-- Password Strength -->
    <div class="progress mb-3" style="height: 6px;">
      <div id="strengthBar" class="progress-bar bg-danger" style="width: 0%"></div>
    </div>

    <!-- Confirm Password -->
    <div class="form-floating mb-3">
      <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm Password" name="cpassword" required>
      <label for="confirmPassword"><i class="bi bi-shield-lock me-2"></i>Confirm Password</label>
    </div>

    <!-- Terms -->
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="terms" required>
      <label class="form-check-label small" for="terms">
        I agree to the Terms & Conditions
      </label>
    </div>

    <!-- Submit Button -->
    <div class="d-grid">
      <button type="submit" name="submit" class="btn btn-primary btn-lg btn-register">
        Register
      </button>
    </div>

    <!-- Login Link -->
    <div class="text-center mt-3 small">
      Already have an account? <a href="#" class="text-decoration-none">Login</a>
    </div>

  </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
