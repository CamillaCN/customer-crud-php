<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Customer.php';
require_once __DIR__ . '/../src/CustomerRepository.php';

$repo = new CustomerRepository(getConnection());
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id && $repo->findById($id)) {
    $repo->delete($id);
    header('Location: index.php?message=deleted');
} else {
    header('Location: index.php');
}

exit;
