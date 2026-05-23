<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    echo "<div style='text-align:center; padding:50px;'>Hiba: Nem választottál ki könyvet! <a href='index.php'>Vissza a főoldalra</a></div>";
    require_once 'includes/footer.php';
    exit;
}

$book_id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();

    if (!$book) {
        echo "<div style='text-align:center; padding:50px;'>Hiba: A keresett könyv nem található! <a href='index.php'>Vissza a főoldalra</a></div>";
        require_once 'includes/footer.php';
        exit;
    }

} catch (PDOException $e) {
    die("Adatbázis hiba: " . $e->getMessage());
}
?>

<div class="book-detail-container">
    <a href="index.php" class="back-btn">&larr; Vissza a listához</a>

    <div class="book-detail-content">
        <div class="detail-image">
            <img src="images/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                 alt="<?php echo htmlspecialchars($book['title']); ?> borító"
                 onerror="this.src='https://via.placeholder.com/300x450?text=Nincs+kép'">
        </div>

        <div class="detail-info">
            <h1><?php echo htmlspecialchars($book['title']); ?></h1>
            <h3 class="subtitle"><?php echo htmlspecialchars($book['original_title']); ?></h3>

            <div class="meta-data">
                <p><span class="label">Kiadás éve:</span> <?php echo $book['publication_year']; ?></p>
                <p><span class="label">Kategória:</span> <?php echo htmlspecialchars($book['category']); ?></p>
            </div>

            <div class="description">
                <h3>Leírás</h3>
                <?php if (!empty($book['description'])): ?>
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                <?php else: ?>
                    <p class="no-desc">Ehhez a könyvhöz még nem töltöttek fel részletes leírást.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>