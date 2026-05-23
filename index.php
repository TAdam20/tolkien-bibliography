<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

try {
    $sql = "SELECT * FROM books ORDER BY publication_year ASC";
    $stmt = $pdo->query($sql);
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Hiba a könyvek betöltésekor: " . $e->getMessage();
    die();
}
?>

<div class="book-container">
    <h2>A Gyűrűk Ura univerzum könyvei</h2>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Keresés cím alapján...">
        
        <select id="categoryFilter">
            <option value="all">Minden kategória</option>
            <option value="Regény">Regények</option>
            <option value="Posztumusz mű">Posztumusz művek</option>
            <option value="Középfölde históriája">Középfölde históriája</option>
            <option value="Egyéb">Egyéb művek</option>
            <option value="Vers">Versek</option>
        </select>
    </div>
    
    <?php if (count($books) > 0): ?>
        <div class="book-list" id="bookList">
            <?php foreach ($books as $book): ?>
                <div class="book-card" 
                     data-title="<?php echo strtolower($book['title']); ?>" 
                     data-category="<?php echo $book['category']; ?>">
                     
                    <div class="book-image">
                        <img src="images/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                             alt="<?php echo htmlspecialchars($book['title']); ?> borító"
                             onerror="this.src='https://via.placeholder.com/300x450?text=Nincs+kép'">
                    </div>
                    
                    <div class="book-details">
                        <h3>
                            <a href="book.php?id=<?php echo $book['id']; ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </a>
                        </h3>
                        
                        <p><strong>Eredeti cím:</strong> <?php echo htmlspecialchars($book['original_title']); ?></p>
                        <p><strong>Kiadás éve:</strong> <?php echo $book['publication_year']; ?></p>
                        <p><strong>Kategória:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Jelenleg nincsenek könyvek az adatbázisban.</p>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>