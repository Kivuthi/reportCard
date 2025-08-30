<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reportCard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<h1>Student report card</h1>

<?php
if ($_server["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];

    $subjects = [
        "Math" => $POST["math"],
        "English" => $POST["english"],
        "Science" => $POST["science"],
        "History" => $POST["history"],
        "Computer" => $POST["computer"],
    ];

    $total = array_sum($subjects);
    $average = $total / count($subjects);

    if ($average >= 90) {
        $grade = "A";
    } elseif ($average >= 75) {
        $grade = "B";
    } elseif ($grade >= 50) {
        $grade = "C";
    } else {
        $grade = "F";
    }
?>

<p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>Age:</strong><?php echo $age; ?></p>

<table>
    <tr>
        <th>Subject</th>
        <th>Marks</th>
    </tr>
    <?php foreach ($subjects as $subject => $marks): ?>
        <tr>
            <td><?php echo $subject; ?></td>
            <td><?php echo $marks; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p><strong>Total:</strong> <?php echo $total; ?></p> 
<p><strong>average:</strong> <?php echo number_format($average, 2); ?></p>
<p><strong>Grade:</strong> <?php echo $grade; ?></p>

<?php
} else {
    echo "<p>No data submitted!</p>";
}
?>



</body>
</html>