<?php
session_start();
$_SESSION["favcolor"] = "green";
$_SESSION["favanimal"] = "cat";
$_SESSION["username"] = "Johnny";
?>
<!DOCTYPE html>
<html>
<body>
<?php
echo "Session variables are set.<br>";
echo "Username: " . $_SESSION["username"] . "<br>";
echo "Favorite Color: " . $_SESSION["favcolor"] . "<br>";
echo "Favorite Animal: " . $_SESSION["favanimal"] . "<br>";
?>
</body>
</html>
