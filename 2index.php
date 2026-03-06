<?php

session_start();

if (!isset($_SESSION['inloggad'])) {
    header("Location: 2login.php");
    exit;
}

$db = mysqli_connect(
"studentmysql.miun.se",
"baqa2400",
"ydirudkp",
"baqa2400"
);

if (!$db) {
    die("Databasfel");
}

if (isset($_POST['add'])) {

    $name = mysqli_real_escape_string($db, $_POST['name']);
    $msg = mysqli_real_escape_string($db, $_POST['msg']);
    $date = date("Y-m-d H:i:s");

    mysqli_query($db,
    "INSERT INTO GuestBookTable (Username, Post, PostDate)
     VALUES ('$name','$msg','$date')");
}

if (isset($_GET['del'])) {

    $id = (int)$_GET['del'];

    mysqli_query($db,
    "DELETE FROM GuestBookTable WHERE id=$id");
}

$res = mysqli_query($db,
"SELECT * FROM GuestBookTable ORDER BY PostDate DESC");

?>

<h1>Gästbok Del 2 (Databas)</h1>

<a href="2login.php">Logga ut</a>

<form method="post">

Namn:<br>
<input type="text" name="name" required><br>

Meddelande:<br>
<textarea name="msg" required></textarea><br>

<button type="submit" name="add">Skicka</button>

</form>

<hr>

<?php while($row = mysqli_fetch_assoc($res)): ?>

<p>

<strong><?= htmlspecialchars($row['Username']) ?></strong>
(<?= $row['PostDate'] ?>)<br>

<?= htmlspecialchars($row['Post']) ?>

<a href="?del=<?= $row['id'] ?>">Radera</a>

</p>

<?php endwhile; ?>