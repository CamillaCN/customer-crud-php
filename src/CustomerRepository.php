<?php

declare(strict_types=1);

class CustomerRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findAll(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM customers WHERE name ILIKE :search ORDER BY name'
            );
            $stmt->execute(['search' => "%$search%"]);
        } else {
            $stmt = $this->pdo->query('SELECT * FROM customers ORDER BY name');
        }

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql  = 'SELECT 1 FROM customers WHERE email = :email';
        $bind = ['email' => $email];

        if ($excludeId !== null) {
            $sql  .= ' AND id != :id';
            $bind['id'] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bind);

        return (bool) $stmt->fetch();
    }

    public function create(Customer $customer): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO customers (name, email, phone, city)
             VALUES (:name, :email, :phone, :city)
             RETURNING id'
        );
        $stmt->execute([
            'name'  => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'city'  => $customer->city,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function update(Customer $customer): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE customers
             SET name = :name, email = :email, phone = :phone, city = :city
             WHERE id = :id'
        );
        $stmt->execute([
            'id'    => $customer->id,
            'name'  => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'city'  => $customer->city,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
