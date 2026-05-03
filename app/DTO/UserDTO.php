<?php

namespace App\DTO;

use App\Enums\UserRole;

readonly class UserDTO
{
    public function __construct(
        public string  $name,
        public string  $email,
        public string  $phone,
        public string  $role,
        public ?string $city = null,
        public ?string $address = null,
        public ?string $password = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name:     $data['name'],
            email:    $data['email'],
            phone:    $data['phone'],
            role:     $data['role'],
            city:     $data['city']    ?? null,
            address:  $data['address'] ?? null,
            password: $data['password'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name'     => $this->name,
            'email'    => $this->email,
            'phone'    => $this->phone,
            'city'     => $this->city,
            'address'  => $this->address,
            'password' => $this->password ? bcrypt($this->password) : null,
        ]);
    }
}
