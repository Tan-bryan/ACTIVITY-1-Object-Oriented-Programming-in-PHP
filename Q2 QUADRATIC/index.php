<?php
require_once "QuadraticEquation.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quadratic Equation Solver</title>
</head>
<body>
    <h2>Quadratic Equation Solver</h2>
    <form method="post">
        <label for="a">a:</label>
        <input type="number" step="any" name="a" required><br><br>
        <label for="b">b:</label>
        <input type="number" step="any" name="b" required><br><br>
        <label for="c">c:</label>
        <input type="number" step="any" name="c" required><br><br>
        <button type="submit">Solve</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST['a'];
        $b = $_POST['b'];
        $c = $_POST['c'];

        $equation = new QuadraticEquation($a, $b, $c);

        echo "<h3>Equation: {$a}x² + {$b}x + {$c} = 0</h3>";
        echo "Discriminant: " . $equation->getDiscriminant() . "<br>";

        $root1 = $equation->getRoot1();
        $root2 = $equation->getRoot2();

        if ($root1 === null || $root2 === null) {
            echo "No real roots.<br>";
        } else {
            echo "Root 1: " . $root1 . "<br>";
            echo "Root 2: " . $root2 . "<br>";
        }
    }
    ?>
</body>
</html>
