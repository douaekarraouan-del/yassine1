<?php
session_start();
require_once "pdo.php";
if (!isset($_SESSION['name'])) die("Not logged in");

if (!isset($_GET['profile_id'])) {
    $_SESSION['error'] = "Missing profile_id";
    header("Location: index.php");
    return;
}

$stmt = $pdo->prepare("SELECT * FROM Profile WHERE profile_id = :xyz");
$stmt->execute(array(":xyz" => $_GET['profile_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row === false) {
    $_SESSION['error'] = "Bad profile_id";
    header("Location: index.php");
    return;
}

if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

if (isset($_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['headline'], $_POST['summary'])) {
    if (strlen($_POST['first_name']) < 1 || strlen($_POST['last_name']) < 1 || strlen($_POST['email']) < 1 ||
        strlen($_POST['headline']) < 1 || strlen($_POST['summary']) < 1) {
        $_SESSION['error'] = "All fields are required";
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email must contain @";
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }

    $stmt = $pdo->prepare("UPDATE Profile SET first_name=:fn, last_name=:ln, email=:em, headline=:he, summary=:su WHERE profile_id=:pid");
    $stmt->execute(array(
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary'],
        ':pid' => $_POST['profile_id']
    ));
    $_SESSION['success'] = "Record updated";
    header("Location: index.php");
    return;
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php require_once "bootstrap.php"; ?>
    <title>Edit Profile</title>
</head>
<body>
<div class="container">
    <h1>Edit Profile</h1>
    <?php
    if (isset($_SESSION['error'])) {
        echo '<p style="color:red;">'.htmlentities($_SESSION['error'])."</p>\n";
        unset($_SESSION['error']);
    }
    ?>
    <form method="post">
        <input type="hidden" name="profile_id" value="<?= htmlentities($row['profile_id']); ?>">
        <p>First Name: <input type="text" name="first_name" value="<?= htmlentities($row['first_name']); ?>"></p>
        <p>Last Name: <input type="text" name="last_name" value="<?= htmlentities($row['last_name']); ?>"></p>
        <p>Email: <input type="text" name="email" value="<?= htmlentities($row['email']); ?>"></p>
        <p>Headline: <input type="text" name="headline" value="<?= htmlentities($row['headline']); ?>"></p>
        <p>Summary:<br/><textarea name="summary" rows="8" cols="80"><?= htmlentities($row['summary']); ?></textarea></p>
        <p><input type="submit" value="Save"> <input type="submit" name="cancel" value="Cancel"></p>
    </form>
</div>
</body>
</html>
