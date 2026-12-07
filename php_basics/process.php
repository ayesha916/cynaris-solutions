
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize form inputs
    $name = htmlspecialchars(trim($_POST["name"] ?? ""), ENT_QUOTES, "UTF-8");
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $age = filter_var($_POST["age"] ?? "", FILTER_VALIDATE_INT);

    // Validate inputs
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || $age === false || $age <= 0) {
        echo "Please enter valid details.";
    } else {
        echo "<h2>Registration Successful!</h2>";
        echo "Name: " . $name . "<br>";
        echo "Email: " . htmlspecialchars($email, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Age: " . $age;
    }

} else {
    echo "Please submit the form first.";
}
?>
