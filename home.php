<?php

session_start();
include 'db.php';

if (!isset($_SESSION['user'])) die("Unauthorized");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$comment = htmlspecialchars($_POST['comment'], ENT_QUOTES, 'UTF-8');
$conn->query("INSERT INTO comments (content) VALUES ('$comment')");
}

$comments = $conn->query("SELECT * FROM comments");
?>

<h2>Welcome <?=$_SESSION['user']?></h2>

<form method="POST">
<textarea name="comment"></textarea>
<button>Send</button>
</form>


<?php while($c = $comments->fetch_assoc()): ?>
<p><?= htmlspecialchars($c['content'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endwhile; ?>

<?php while($c = $comments->fetch_assoc()): ?>
<p><?= htmlspecialchars($c['content'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endwhile; ?>