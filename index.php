<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotels</h1>
        <form method="post">
        <label>hotel_name: <input type="text" name="title" required></label>
        <label>price: <input type="number" name="price" required></label>
          <label>city_id: <input type="number" name="exam_cities" required></label>
         
        <button type="submit">Add</button>
    </form>
    <div class="cards">
        <?php foreach ($hotels as $hotel): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($hotel['hotelID']) ?></p>
                <p>Title: <?= htmlspecialchars($hotel['price']) ?></p>
                <p>Pages: <?= htmlspecialchars($hotel['city_name']) ?></p>
                <a href="edit.php?id=<?= htmlspecialchars($hotels['hotelID']) ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="hotelID" value="<?= htmlspecialchars($hotels['hotelID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>


