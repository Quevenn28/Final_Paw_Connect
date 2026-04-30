<?php
require_once 'config.php';

$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $username  = trim($_POST["username"]);
    $email     = trim($_POST["email"]);
    $password  = trim($_POST["password"]);
    $phone     = trim($_POST["phone"]);
    $facebook  = trim($_POST["facebook"]);
    $address   = trim($_POST["address"]);

    if ($full_name == "" || $username == "" || $email == "" || $password == "") {
        $message = "Please fill in required fields.";
    } else {

        /* check email */
        $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Email already exists.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users
                (full_name, username, email, password, phone, facebook, address, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            if ($stmt->execute([
                $full_name,
                $username,
                $email,
                $hash,
                $phone,
                $facebook,
                $address
            ])) {
                $success = true;
            }

             else {
                $error = "Registration Failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - PawConnect</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="register-page">

<div class="box">

<h2>🐾 Register</h2>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '<?php echo addslashes($error); ?>'
});
</script>
<?php endif; ?>

<form method="POST" >

<input type="text" name="full_name" placeholder="Full Name" required>
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<input type="text" name="phone" placeholder="Phone" required>
<input type="text" name="facebook" placeholder="Facebook" required>
<input type="text" name="address" placeholder="Address" required>

<button type="submit">Register</button>

</form>

<p class="link">
Already have account? <a href="login.php">Login</a>
</p>

</div>
<?php if (!empty($success)): ?>
<script>
Swal.fire({
  title: "Success",
  text: "Your account has been created successfully!",
  icon: "success",
  draggable: true
}).then(() => {
  window.location.href = "login.php?welcome=1";
});
</script>
<?php endif; ?>

</body>
</html>