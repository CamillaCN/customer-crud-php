<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Customer.php';
require_once __DIR__ . '/../src/CustomerRepository.php';

$repo = new CustomerRepository(getConnection());
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$row = $repo->findById($id);
if (!$row) {
    header('Location: index.php');
    exit;
}

$errors = [];
$input  = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input    = $_POST;
    $customer = Customer::fromArray(['id' => $id] + $input);
    $errors   = $customer->validate();

    if (empty($errors) && $repo->emailExists($customer->email, $id)) {
        $errors['email'] = 'This email is already registered by another customer.';
    }

    if (empty($errors)) {
        $repo->update($customer);
        header('Location: index.php?message=updated');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Edit Customer</h1>
    <div class="form-card">
        <form method="POST">

            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($input['name']) ?>"
                       class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <span class="field-error"><?= $errors['name'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($input['email']) ?>"
                       class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= $errors['email'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="<?= htmlspecialchars($input['phone']) ?>">
            </div>

            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city"
                       value="<?= htmlspecialchars($input['city']) ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
