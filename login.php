<?php 

include "includes/db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if(password_verify($pass, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email']   = $user['email'];
                // echo json_encode(["success" => true]);
                header("Location: dashboard.php");
                exit;
            }
    }
    echo json_encode(["error" => "Invalid login"]);
}
?>

<?php include "includes/header.php";?>

<div class="login-page">
  <div class="ai-card glow login-card">

    <h2 class="text-center mb-4">Welcome Back 👋</h2>
    <p class="text-center login-subtitle">
      Login to AI-powered blogs generater
    </p>

    <form method="POST">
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
        class="form-control mb-4" 
        placeholder="Password" 
        required
      >

      <button 
        type="submit" 
        name="login" 
        class="btn btn-primary"
      >
        Login
      </button>
    </form>

    <p class="text-center mt-4">
      Don’t have an account?
      <a href="register.php">Sign up</a>
    </p>

  </div>
</div>

<?php include "includes/footer.php"; ?>
