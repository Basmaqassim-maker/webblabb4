<?php

class GuestBook {

    private $filename;

    public function __construct($file) {
        $this->filename = $file;
    }

    public function getPosts() {
        if (!file_exists($this->filename)) {
            return [];
        }

        $data = file_get_contents($this->filename);
        return unserialize($data) ?: [];
    }

    public function addPost($name, $message) {
        $posts = $this->getPosts();

        $posts[] = [
            "username" => $name,
            "message" => $message,
            "date" => date("Y-m-d H:i:s")
        ];

        file_put_contents($this->filename, serialize($posts));
    }

    public function deletePost($index) {
        $posts = $this->getPosts();

        unset($posts[$index]);

        file_put_contents($this->filename, serialize(array_values($posts)));
    }
}

$gb = new GuestBook("guestbook.data");

if (isset($_POST['add'])) {
    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);
    $gb->addPost($name, $message);
}

if (isset($_GET['del'])) {
    $gb->deletePost($_GET['del']);
}

$posts = $gb->getPosts();

?>

<h1>Gästbok Del 1 (Fil)</h1>

<form method="post">

Namn:<br>
<input type="text" name="name" required><br>

Meddelande:<br>
<textarea name="message" required></textarea><br>

<button type="submit" name="add">Skicka</button>

</form>

<hr>

<?php foreach ($posts as $index => $p): ?>

<p>
<strong><?= $p['username'] ?></strong>
(<?= $p['date'] ?>)<br>

<?= $p['message'] ?>

<a href="?del=<?= $index ?>">Radera</a>

</p>

<?php endforeach; ?>

<br>

<a href="2login.php">Gå till databasen (Del 2)</a>