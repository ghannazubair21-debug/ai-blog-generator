<?php 
include "includes/header.php";
include "includes/db.php";

if(isset($_POST['register'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password) VALUES(?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss",$name,$email,$pass);
    $stmt->execute();

    header("Location: login.php");
    exit;
}
?>

<div class="login-page">
  <div class="ai-card glow login-card">

    <h2 class="text-center mb-4">Create Account 🚀</h2>
    <p class="text-center login-subtitle">
      Join AI Blog and start generating content
    </p>

    <form method="POST">
      <input 
        type="text" 
        name="name" 
        class="form-control mb-3" 
        placeholder="Full Name" 
        required
      >

      <input 
        type="email" 
        name="email" 
        class="form-control mb-3" 
        placeholder="Email address" 
        required
      >

      <input 
        type="password" 
        name="password" 
        class="form-control mb-3" 
        placeholder="Password" 
        required
      >

      <input 
        type="password" 
        name="confirm_password" 
        class="form-control mb-4" 
        placeholder="Confirm Password" 
        required
      >

      <button 
        type="submit" 
        name="register" 
        class="btn btn-primary"
      >
        Register
      </button>
    </form>

    <p class="text-center mt-4">
      Already have an account?
      <a href="login.php">Login</a>
    </p>

  </div>
</div>

<?php include "includes/footer.php"; ?>
