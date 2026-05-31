<?php

declare(strict_types=1);

class Customer
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $phone,
        public readonly string $city,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id:    isset($data['id']) ? (int) $data['id'] : null,
            name:  trim($data['name'] ?? ''),
            email: trim($data['email'] ?? ''),
            phone: trim($data['phone'] ?? ''),
            city:  trim($data['city'] ?? ''),
        );
    }

    public function validate(): array
    {
        $errors = [];

        if (strlen($this->name) < 2) {
            $errors['name'] = 'Name must have at least 2 characters.';
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email address.';
        }

        return $errors;
    }
}
