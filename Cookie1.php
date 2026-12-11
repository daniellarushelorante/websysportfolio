<?php
$cookie_name = "student";
$cookie_value = "Johnyy";
setcookie($cookie_name, $cookie_value, time() + 3600, "/");
$_COOKIE[$cookie_name] = $cookie_value;
?>
<!DOCTYPE html>
<html>
<body>
<?php
if (isset($_COOKIE[$cookie_name])) {
    echo "Cookie Name: " . $cookie_name . "<br>";
    echo "Cookie Value: " . $_COOKIE[$cookie_name];
} else {
    echo "Cookie is not set.";
}
?>
</body>
</html>
