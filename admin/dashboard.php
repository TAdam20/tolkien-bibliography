<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    
    <div class="admin-header">
        <h1>Vezérlőpult</h1>
        <div class="user-info">
            Belépve mint: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            | <a href="dashboard.php?logout=true" class="logout-btn">Kijelentkezés</a>
        </div>
    </div>

    <div class="admin-container">
        <div class="action-bar">
            <a href="add_book.php" class="btn-add">+ Új könyv hozzáadása</a>
            <a href="../index.php" target="_blank" class="btn-view">Oldal megtekintése</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cím</th>
                    <th>Kategória</th>
                    <th>Műveletek</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?php echo $book['id']; ?></td>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['category']); ?></td>
                    <td>
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn-edit">Szerkesztés</a>
                        
                        <a href="#" class="btn-delete" onclick="openDeleteModal(<?php echo $book['id']; ?>)">Törlés</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Biztosan törölni akarja?</h3>
            <p>A művelet nem vonható vissza!</p>
            <div class="modal-buttons">
                <a href="#" id="confirmDeleteBtn" class="btn-confirm">Igen, törlés</a>
                <span onclick="closeDeleteModal()" class="btn-cancel">Mégse</span>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id) {
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            
            confirmBtn.href = 'delete_book.php?id=' + id;
            
            modal.style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>