<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Contact</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <h1>Add Contact</h1>

    <form action="index.php?action=add" method="POST">
        <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Name:</label>
        <input type="text" name="name" maxlength="80" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" maxlength="255" required>
        <br><br>

        <label>Phone:</label>
        <input type="tel" name="phone" maxlength="16" required>
        <br><br>

        <button type="submit">Save Contact</button>

    </form>

    <br>
    <a href="index.php">Back to Contact List</a>

</body>
</html>