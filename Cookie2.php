<?php
$name = "username";

if (isset($_GET["check"])) {
    $status = isset($_COOKIE[$name]) ? "Cookie still exists." : "Cookie no longer exists (deleted).";
} else {
    setcookie($name, "Maria", time() + 3600, "/");
    $value = "Maria";
    setcookie($name, "", time() - 3600, "/");
}
?>
<!DOCTYPE html>
<html>
<body>
<?php if (isset($_GET["check"])): ?>
    <p><?php echo $status; ?></p>
    <a href="Cookie2.php">Start over</a>
<?php else: ?>
    <p>Cookie Value: <?php echo $value; ?></p>
    <p>Cookie has been deleted.</p>
    <a href="Cookie2.php?check=1">Check if cookie still exists (new request)</a>
<?php endif; ?>
</body>
</html>
