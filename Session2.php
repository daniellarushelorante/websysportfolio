<?php
session_start();
?>
<!DOCTYPE html>
<html>
<body>
<?php
if (isset($_GET["check"])) {
    // Subsequent request: are the variables still accessible?
    if (isset($_SESSION["username"])) {
        echo "Session variables are still accessible.";
    } else {
        echo "Session variables are NOT accessible. Session has been destroyed.";
    }
    echo '<br><a href="Session2.php">Start over</a>';
} else {
    $_SESSION["username"] = "Marya";
    $_SESSION["course"] = "BSIT";

    echo "<h3>BEFORE DESTROYING THE SESSION</h3>";
    echo "Username: " . $_SESSION["username"] . "<br>";
    echo "Course: " . $_SESSION["course"] . "<br>";

    session_unset();
    session_destroy();

    echo "<h3>AFTER DESTROYING THE SESSION</h3>";
    echo "Session has been destroyed.<br><br>";
    echo '<a href="Session2.php?check=1">Check session variables (new request)</a>';
}
?>
</body>
</html>
