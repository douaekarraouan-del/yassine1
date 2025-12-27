<?php
session_start();
require_once "pdo.php";

// Fetch profiles
$stmt = $pdo->query("SELECT profile_id, first_name, last_name, headline FROM Profile");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Yassine Azzab | Resume Registry</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Resume Registry</h2>

    <?php
    if (isset($_SESSION['name'])) {
        echo('<p><a href="logout.php">Logout</a></p>');
        if (isset($_SESSION['success'])) {
            echo('<p style="color: green;">' . htmlentities($_SESSION['success']) . "</p>\n");
            unset($_SESSION['success']);
        }
        echo('<p><a href="add.php">Add New Entry</a></p>');
    } else {
        echo('<p><a href="login.php">Please log in</a></p>');
    }
    ?>

    <table border="1">
        <thead>
            <tr><th>Name</th><th>Headline</th>
            <?php if (isset($_SESSION['name'])) echo "<th>Action</th>"; ?>
            </tr>
        </thead>
        <tbody>
        <?php
        foreach ($rows as $row) {
            echo "<tr><td>";
            echo('<a href="view.php?profile_id=' . $row['profile_id'] . '">' 
                 . htmlentities($row['first_name'] . ' ' . $row['last_name']) . '</a>');
            echo("</td><td>");
            echo htmlentities($row['headline']);
            echo("</td>");
            if (isset($_SESSION['name'])) {
                echo("<td>");
                echo('<a href="edit.php?profile_id=' . $row['profile_id'] . '">Edit</a> / ');
                echo('<a href="delete.php?profile_id=' . $row['profile_id'] . '">Delete</a>');
                echo("</td>");
            }
            echo("</tr>\n");
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
