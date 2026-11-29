<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Hub</title>
</head>
<body>

    <h1>Contact Hub</h1>
    <h2>Contact List</h2>
    
<?php if (!empty($_SESSION['admin'])): ?>

    <a href="index.php?action=add">Add Contact</a>

<?php else: ?>

    <a href="index.php?action=login">Admin Login</a>

<?php endif; ?><br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created At</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= htmlspecialchars($contact['name']) ?></td>
                    <td><?= htmlspecialchars($contact['email']) ?></td>
                    <td><?= htmlspecialchars($contact['phone']) ?></td>
                    <td><?= htmlspecialchars($contact['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>