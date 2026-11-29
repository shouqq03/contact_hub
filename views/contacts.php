<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Hub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <h1>Contact Hub</h1>
    <h2>Contact List</h2>

    <?php if (!empty($_SESSION['admin'])): ?>

        <a href="index.php?action=add">Add Contact</a>

        <form action="index.php?action=logout" method="POST"
              style="display: inline;">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit">Logout</button>
        </form>

    <?php else: ?>

        <a href="index.php?action=login">Admin Login</a>

    <?php endif; ?>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created At</th>

                <?php if (!empty($_SESSION['admin'])): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= htmlspecialchars($contact['name']) ?></td>
                    <td><?= htmlspecialchars($contact['email']) ?></td>
                    <td><?= htmlspecialchars($contact['phone']) ?></td>
                    <td><?= htmlspecialchars($contact['created_at']) ?></td>

                    <?php if (!empty($_SESSION['admin'])): ?>
                        <td>
                            <a href="index.php?action=edit&id=<?= (int)$contact['id'] ?>">
                                Edit
                            </a>

                            <form action="index.php?action=delete&id=<?= (int)$contact['id'] ?>"
                                  method="POST" style="display: inline;"
                                  onsubmit="return confirm('Delete this contact?');">

                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>