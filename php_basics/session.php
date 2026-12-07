
<?php
session_start();

// Using $_SESSION
$_SESSION["username"] = "Ayesha";

// Using $_GET
$name = $_GET["name"] ?? "Guest";

// Using $_POST
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = htmlspecialchars($_POST["message"] ?? "", ENT_QUOTES, "UTF-8");
}
?>

<h2>PHP Superglobals</h2>

<p>GET Username: <?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?></p>

<p>SESSION Username: <?php echo $_SESSION["username"]; ?></p>

<form method="POST">
    <label>Enter a message:</label>
    <input type="text" name="message" required>
    <button type="submit">Submit</button>
</form>

<p>POST Message: <?php echo $message; ?></p>
