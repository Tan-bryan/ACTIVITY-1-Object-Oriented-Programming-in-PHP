<?php
require_once 'Rectangle.php';

$rectangle = null;
$error = '';
$width = '';
$height = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $width = $_POST['width'] ?? '';
    $height = $_POST['height'] ?? '';

    if (is_numeric($width) && is_numeric($height) && $width > 0 && $height > 0) {
        $rectangle = new Rectangle((float)$width, (float)$height);
    } else {
        $error = "Please enter valid positive numbers for width and height.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create a Rectangle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background-color: #f0f8ff;
        }
        form {
            margin-bottom: 2rem;
            background: #fff;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .result {
            background: #e6ffe6;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h1>Create a Rectangle</h1>

    <form method="post">
        <label for="width">Width:</label>
        <input type="text" name="width" id="width" required value="<?= htmlspecialchars($width) ?>">
        <br><br>
        <label for="height">Height:</label>
        <input type="text" name="height" id="height" required value="<?= htmlspecialchars($height) ?>">
        <br><br>
        <button type="submit">Create Rectangle</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($rectangle): ?>
        <div class="result">
            <h2>Rectangle Details</h2>
            <p>Width: <?= $rectangle->getWidth() ?></p>
            <p>Height: <?= $rectangle->getHeight() ?></p>
            <p>Area: <?= $rectangle->getArea() ?></p>
            <p>Perimeter: <?= $rectangle->getPerimeter() ?></p>
        </div>
    <?php endif; ?>
</body>
</html>