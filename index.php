<?php
require_once 'config.php';


$totalPets = $pdo->query("SELECT COUNT(*) FROM pets WHERE status='available'")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();


$stmt = $pdo->query("
    SELECT * FROM pets
    WHERE status='available'
    ORDER BY id DESC
    LIMIT 4
");
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect</title>
<link rel="stylesheet" href="style.css">


</head>
<body>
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

        <?php if(is_logged_in()): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>


<section class="hero">
    <h1>Find Your Forever Pet</h1>
    <p>Helping pets find loving homes with caring families.</p>

    <a href="pets.php" class="btn">Browse Pets</a>

    <div class="stats">
        <div class="stat-box">
            <h2><?php echo $totalPets; ?></h2>
            <p>Pets Available</p>
        </div>

        <div class="stat-box">
            <h2><?php echo $totalUsers; ?></h2>
            <p>Members</p>
        </div>
    </div>
</section>

<div class="container">
    <h2 class="title">Pets</h2>

    <div class="grid">
        <?php foreach($pets as $pet): ?>
        <div class="card">

            <div class="pet-icon">
                <?php
                if($pet['species']=="Dog") echo "🐶";
                elseif($pet['species']=="Cat") echo "🐱";
                else echo "🐾";
                ?>
            </div>

            <h3><?php echo htmlspecialchars($pet['name']); ?></h3>

            <p><strong>Type:</strong> <?php echo $pet['species']; ?></p>
            <p><strong>Breed:</strong> <?php echo $pet['breed']; ?></p>
            <p><strong>Gender:</strong> <?php echo $pet['gender']; ?></p>

            <a href="pet.php?id=<?php echo $pet['id']; ?>" class="view-btn">
                View Pet
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>


<footer>
    © <?php echo date('Y'); ?> PawConnect | Give pets a loving home
</footer>

</body>
</html>