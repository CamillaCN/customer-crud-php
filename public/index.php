<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Customer.php';
require_once __DIR__ . '/../src/CustomerRepository.php';

$repo    = new CustomerRepository(getConnection());
$search  = trim($_GET['search'] ?? '');
$message = $_GET['message'] ?? '';

$customers = $repo->findAll($search);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Customer Manager</h1>

    <?php if ($message === 'created'): ?>
        <div class="alert alert-success">Customer added successfully.</div>
    <?php elseif ($message === 'updated'): ?>
        <div class="alert alert-success">Customer updated successfully.</div>
    <?php elseif ($message === 'deleted'): ?>
        <div class="alert alert-success">Customer deleted.</div>
    <?php endif; ?>

    <div class="toolbar">
        <form method="GET" style="display:contents;">
            <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
        <a href="create.php" class="btn btn-primary">+ New Customer</a>
    </div>

    <div class="card">
        <?php if (empty($customers)): ?>
            <p class="empty">No customers found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['city']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this customer?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
