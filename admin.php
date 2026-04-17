<?php
require 'config.php';
require_login();

$errors = [];
$success = "";

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $pdo->prepare("SELECT filepath FROM images WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $img = $stmt->fetch();

    if ($img) {
        $path = __DIR__ . "/uploads/" . $img['filepath'];
        if (file_exists($path)) unlink($path);

        $del = $pdo->prepare("DELETE FROM images WHERE id = :id");
        $del->execute(['id' => $id]);

        $success = "Image deleted.";
    }
}

// Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $file = $_FILES['image'] ?? null;

    if ($title === '' || !$file || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Title and image are required.";
    } else {
        $maxSize = 2 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            $errors[] = "File too large.";
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $allowed = ['image/jpeg', 'image/png', 'image/gif'];

            if (!in_array($mime, $allowed)) {
                $errors[] = "Only JPG, PNG, GIF allowed.";
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newName = uniqid("img_", true) . "." . $ext;

                move_uploaded_file($file['tmp_name'], __DIR__ . "/uploads/" . $newName);

                $stmt = $pdo->prepare(
                    "INSERT INTO IMAGES (title, filepath, uploaded_at) VALUES (:t, :f, NOW())"
                );
                $stmt->execute(['t' => $title, 'f' => $newName]);
                
                $success = "Image uploaded.";
            }
        }
    }
}

// Fetch Images
$stmt = $pdo->query("SELECT * FROM images ORDER BY uploaded_at DESC");
$images = $stmt->fetchAll();
?>
<p>Logged in as <?= htmlspecialchars($_SESSION['username']) ?> |
<a href="logout.php">Logout</a></p>

<h2>Upload Image</h2>
<form method="post" enctype="multipart/form-data">
    <input name="title" placeholder="Title" required>
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
</form>

<?php foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<h2>Gallery</h2>
<?php foreach ($images as $img): ?>
    <div>
        <img src="uploads/<?= htmlspecialchars($img['filepath']) ?>" width="150">
        <p><?= htmlspecialchars($img['title']) ?></p>
        <a href="admin.php?delete=<?= $img['id'] ?>"
            onclick="return confirm('Delete this image?');">Delete</a>
    </div>
<?php endforeach; ?>