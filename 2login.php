<?php
session_start();

if (isset($_POST['login'])) {

    if ($_POST['user'] == "admin" && $_POST['pass'] == "password") {

        $_SESSION['inloggad'] = true;

        header("Location: 2index.php");
        exit;
    }

    else {
        echo "Fel användarnamn eller lösenord";
    }
}
?>

<h1>Logga in</h1>

<form method="post">

Användarnamn:<br>
<input type="text" name="user"><br>

Lösenord:<br>
<input type="password" name="pass"><br><br>

<button type="submit" name="login">Logga in</button>

</form>