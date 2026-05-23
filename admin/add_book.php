<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $original_title = $_POST['original_title'];
    $year = $_POST['publication_year'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $cover_image = 'default_book.jpg'; 

    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['cover_image']['name'];
        $filetype = $_FILES['cover_image']['type'];
        $filesize = $_FILES['cover_image']['size'];

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = "book_" . time() . "." . $ext;
            
            $upload_path = "../images/" . $new_filename;

            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_path)) {
                $cover_image = $new_filename;
            } else {
                $error = "Hiba történt a kép mozgatásakor!";
            }
        } else {
            $error = "Csak JPG, JPEG, PNG és GIF fájlok engedélyezettek!";
        }
    }

    if (empty($error)) {
        $sql = "INSERT INTO books (title, original_title, publication_year, category, description, cover_image) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$title, $original_title, $year, $category, $description, $cover_image])) {
            $message = "Az új könyv sikeresen hozzáadva!";
        } else {
            $error = "Adatbázis hiba történt!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Új könyv hozzáadása</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .add-container { max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; resize: vertical; }
        .btn-submit { background-color: var(--primary-color); color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .btn-submit:hover { opacity: 0.9; }
        .msg-success { background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .msg-error { background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="admin-header">
        <h1>Új könyv felvétele</h1>
        <div class="user-info">
            <a href="dashboard.php" style="color:white; text-decoration:none;">&larr; Vissza a vezérlőpultra</a>
        </div>
    </div>

    <div class="add-container">
        
        <?php if ($message): ?>
            <div class="msg-success"><?php echo $message; ?> <a href="dashboard.php">Vissza a listához</a></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="msg-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Könyv címe:</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Eredeti cím:</label>
                <input type="text" name="original_title">
            </div>

            <div style="display:flex; gap:20px;">
                <div class="form-group" style="flex:1;">
                    <label>Megjelenés éve:</label>
                    <input type="number" name="publication_year" placeholder="Pl. 1954" required>
                </div>
                
                <div class="form-group" style="flex:1;">
                    <label>Kategória:</label>
                    <select name="category">
                        <option value="Regény">Regény</option>
                        <option value="Posztumusz mű">Posztumusz mű</option>
                        <option value="Középfölde históriája">Középfölde históriája</option>
                        <option value="Egyéb">Egyéb</option>
                        <option value="Vers">Vers</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Borítókép feltöltése:</label>
                <input type="file" name="cover_image" accept="image/*">
                <small style="color:#666;">(Megengedett formátumok: JPG, PNG. Ha üresen hagyod, alapértelmezett kép lesz.)</small>
            </div>

            <div class="form-group">
                <label>Leírás:</label>
                <textarea name="description"></textarea>
            </div>

            <button type="submit" class="btn-submit">Könyv mentése</button>
        </form>
    </div>

</body>
</html>