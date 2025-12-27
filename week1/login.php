<?php
session_start();
require_once "pdo.php";

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

// Salt for hashing
$salt = 'XyZzy12*_';

if (isset($_POST['email']) && isset($_POST['pass'])) {
    $check = hash('md5', $salt . $_POST['pass']);

    $stmt = $pdo->prepare('SELECT user_id, name FROM users WHERE email = :em AND password = :pw');
    $stmt->execute(array(':em' => $_POST['email'], ':pw' => $check));
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
        $_SESSION['name'] = $row['name'];
        $_SESSION['user_id'] = $row['user_id'];
        header("Location: index.php");
        return;
    } else {
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: login.php");
        return;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php require_once "bootstrap.php"; ?>
    <title>Yassine Azzab | Login Page</title>
    <script>
    function doValidate() {
        console.log('Validating...');
        try {
            const email = document.getElementById('id_email').value;
            const pw = document.getElementById('id_pass').value;
            console.log("Validating", email, pw);
            if (email == null || email == "" || pw == null || pw == "") {
                alert("Both fields must be filled out");
                return false;
            }
            if (email.indexOf('@') == -1) {
                alert("Email must have an @ sign");
                return false;
            }
            return true;
        } catch(e) {
            return false;
        }
    }
    </script>
</head>
<body>
<div class="container">
<h1>Please Log In</h1>
<?php
if (isset($_SESSION['error'])) {
    echo('<p style="color: red;">' . htmlentities($_SESSION['error']) . "</p>\n");
    unset($_SESSION['error']);
}
?>
<form method="POST" action="login.php" onsubmit="return doValidate();">
    Email: <input type="text" name="email" id="id_email"><br/>
    Password: <input type="password" name="pass" id="id_pass"><br/>
    <input type="submit" value="Log In">
    <input type="submit" name="cancel" value="Cancel">
</form>
<p>For a password hint, view source and find a password hint in the HTML comments.</p>
</div>
</body>
</html>
