<?php
session_start();
// Session: count visits in this browser session
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
// Cookie: remember last visit time (must be before any HTML output)
$last = $_COOKIE['last_visit'] ?? "pehli baar aaye ho";
setcookie("last_visit", date("d-m-Y H:i:s"), time() + 86400 * 7);

// Function
function square($n) { return $n * $n; }

// Array
$subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>My PHP Site</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav><a href="index.php">Home</a><a href="guestbook.php">Guestbook</a></nav>
<h1>Meri PHP Website</h1>

<div class="box">
  <h3>Session & Cookie</h3>
  <p>Is session me visits: <b><?php echo $_SESSION['visits']; ?></b></p>
  <p>Last visit (cookie): <b><?php echo htmlspecialchars($last); ?></b></p>
</div>

<div class="box">
  <h3>Array + Loop</h3>
  <ul>
  <?php foreach ($subjects as $i => $s) { echo "<li>" . ($i + 1) . ". $s</li>"; } ?>
  </ul>
</div>

<div class="box">
  <h3>Function + Decision</h3>
  <?php for ($i = 1; $i <= 5; $i++) {
      $sq = square($i);
      echo "$i ka square = $sq (" . ($sq % 2 == 0 ? "even" : "odd") . ")<br>";
  } ?>
</div>
</body>
</html>
