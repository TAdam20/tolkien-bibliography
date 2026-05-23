<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$message = '';

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    die("A könyv nem található!");
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $original_title = $_POST['original_title'];
    $year = $_POST['publication_year'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $sql = "UPDATE books SET 
            title = ?, 
            original_title = ?, 
            publication_year = ?, 
            category = ?, 
            description = ? 
            WHERE id = ?";
            
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$title, $original_title, $year, $category, $description, $id])) {
        $message = "Sikeres mentés!";
        $book['title'] = $title;
        $book['original_title'] = $original_title;
        $book['publication_year'] = $year;
        $book['category'] = $category;
        $book['description'] = $description;
    } else {
        $message = "Hiba történt a mentéskor!";
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Szerkesztés: <?php echo htmlspecialchars($book['title']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .edit-container { max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        textarea { width: 100%; height: 200px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: sans-serif; resize: vertical; }
        .btn-save { background-color: #2c3e2e; color: white; border: none; padding: 12px 25px; cursor: pointer; font-size: 1.1rem; border-radius: 4px; }
        .btn-save:hover { background-color: #1a261c; }
        .msg-box { padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 4px; text-align: center; }
    </style>
</head>
<body>

    <div class="admin-header">
        <h1>Könyv szerkesztése</h1>
        <div class="user-info">
            <a href="dashboard.php" style="color:white; text-decoration:none;">&larr; Vissza a vezérlőpultra</a>
        </div>
    </div>

    <div class="edit-container">
        
        <?php if ($message): ?>
            <div class="msg-box"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Könyv címe:</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
            </div>

            <div class="form-group">
                <label>Eredeti cím:</label>
                <input type="text" name="original_title" value="<?php echo htmlspecialchars($book['original_title']); ?>">
            </div>

            <div style="display:flex; gap: 20px;">
                <div class="form-group" style="flex:1;">
                    <label>Megjelenés éve:</label>
                    <input type="number" name="publication_year" value="<?php echo $book['publication_year']; ?>">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Kategória:</label>
                    <select name="category" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option value="Regény" <?php if($book['category'] == 'Regény') echo 'selected'; ?>>Regény</option>
                        <option value="Posztumusz mű" <?php if($book['category'] == 'Posztumusz mű') echo 'selected'; ?>>Posztumusz mű</option>
                        <option value="Középfölde históriája" <?php if($book['category'] == 'Középfölde históriája') echo 'selected'; ?>>Középfölde históriája</option>
                        <option value="Egyéb" <?php if($book['category'] == 'Egyéb') echo 'selected'; ?>>Egyéb</option>
                        <option value="Vers" <?php if($book['category'] == 'Vers') echo 'selected'; ?>>Vers</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Leírás (Fülszöveg):</label>
                <textarea name="description"><?php echo htmlspecialchars($book['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn-save">Mentés</button>
        </form>

    </div>

</body>
</html>