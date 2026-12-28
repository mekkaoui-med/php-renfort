<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $name = $_POST['name'] ?? '';
    
    echo htmlspecialchars($name);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="3.php" method = "POST" >
        <label for="name">name</label>
        <input type="text" id="name" name="name" value="<?= $name ?>">
        <button>submit</button>
    </form>
</body>
</html>