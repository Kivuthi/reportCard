<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reportCard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<h1>Enter Student Marks</h1>

<form action="report.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Age:</label>
    <input type="number" name="age" required><br><br>

    <label>Math:</label>
    <input type="number" name="math" required><br><br>

    <label>English:</label>
    <input type="number" name="english" required><br><br>

    <label>Science:</label>
    <input type="number" name="science" required><br><br>

    <label>History:</label>
    <input type="number" name="history" required><br><br>

    <label>Computer:</label>
    <input type="number" name="computer" required><br><br>

    <button type="submit">Generate Report</button>
</form>
</body>
</html>