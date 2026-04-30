<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


$totalPets = $pdo->query("SELECT COUNT(*) FROM pets WHERE user_id = $user_id")->fetchColumn();
$totalAdopted = $pdo->query("SELECT COUNT(*) FROM adoptions")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - PawConnect</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="home-page">
    <script
  src="https://www.tuqlas.com/chatbot.js"
  data-key="tq_live_a9917a05459b29796ff98c8c8b5c0576a7eafbe0"
  data-api="https://www.tuqlas.com"
  defer
></script>


<nav>
    <div class="logo">🐾 PawConnect</div>

    <div>
        <a href="index.php">Home</a>
        <a href="pets.php">Pets</a>
        <a href="add-pet.php">Add Pet</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="dashboard">

    
    <div class="profile">
        <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?> </h1>
        <p>@<?php echo htmlspecialchars($user['username'] ?? 'user'); ?></p>
        <p><?php echo htmlspecialchars($user['email']); ?></p>

        <a href="add-pet.php" class="btn">+ Add Pet</a>
    </div>

    
    <div class="card-grid">

        <div class="card">
            <h2><?php echo $totalPets; ?></h2>
            <p>Your Listed Pets</p>
        </div>

        <div class="card">
            <h2><?php echo $totalAdopted; ?></h2>
            <p>Total Adoptions</p>
        </div>

        <div class="card">
            <h2><?php echo date('Y'); ?></h2>
            <p>Member Since</p>
        </div>

    </div>

</div>

</body>
</html>