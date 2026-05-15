<?php
session_start();
require("pdo.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user"] = $user["username"];

        header("Location: index.php");
        exit();

    } else {
        $message = "Invalid Email or Password";
    }
}
?>

<?php include("header.php"); ?>

<h2>Login</h2>

<form method="POST">

    <input type="email" name="email" placeholder="Enter Email" required>

    <input type="password" name="password" placeholder="Enter Password" required>

    <button type="submit">Login</button>

</form>

<p><?php echo $message; ?></p>

<?php include("footer.php"); ?>