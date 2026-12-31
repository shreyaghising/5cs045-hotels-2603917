<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Hotels</h1>

    <form method="post">
        <input type="hidden" name="hotelID" value="<?= htmlspecialchars($book['hotelID']) ?>">
        <label>Title: <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></label>
        <label>Price: <input type="number" name="price" value="<?= htmlspecialchars($hotel['price']) ?>" required></label>
        <button type="submit">Save</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>