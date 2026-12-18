<?php
include "config.php";
$error = "";

// Form processing + INSERT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $msg  = trim($_POST["message"] ?? "");
    if ($name == "" || $msg == "") {
        $error = "Naam aur message dono bharo.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, message) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $msg);
        mysqli_stmt_execute($stmt);
        header("Location: guestbook.php"); // refresh pe dobara submit na ho
        exit;
    }
}

// SELECT
$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Guestbook</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav><a href="index.php">Home</a><a href="guestbook.php">Guestbook</a></nav>
<h1>Guestbook</h1>

<div class="box">
  <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
  <form method="post">
    Naam: <input type="text" name="name">
    Message: <textarea name="message" rows="3"></textarea>
    <button type="submit">Bhejo</button>
  </form>
</div>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
  <div class="box">
    <b><?php echo htmlspecialchars($row["name"]); ?></b>
    <small>(<?php echo $row["created_at"]; ?>)</small>
    <p><?php echo nl2br(htmlspecialchars($row["message"])); ?></p>
  </div>
<?php } ?>
</body>
</html>
