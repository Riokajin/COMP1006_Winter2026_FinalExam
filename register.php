<?php
require "config.php";

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    if ($username === '' || $email === '' || $password === '') {
        $errors = "All Fields are required.";
    }

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors = "Invalid email format.";
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password) VALUES(:u, :e, :p)");


        try {
            $stmt-> execute(['u' => $username, 'e' => $email, 'p' => $hash]);
            $success = "Registration successful. You can not log in.";
        } catch (PDOException $e) {
            $errors[] = "Username or email already exists.";
        }
    }
}
?>
<h2>Register</h2>
<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="email" type ="email" placeholder="Email" required> 
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Register</button>
</form>

<?php foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<a href="login.php">Login</a>