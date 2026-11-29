<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Contact</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <h1>Edit Contact</h1>

    <form action="index.php?action=edit&id=<?= (int)$contact['id'] ?>" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Name:</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($contact['name']) ?>"
               required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($contact['email']) ?>"
               required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($contact['phone']) ?>"
               required>
        <br><br>

        <button type="submit">Update Contact</button>

    </form>

    <br>
    <a href="index.php">Back to Contact List</a>

</body>
</html>