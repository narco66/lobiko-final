<?php

namespace App\DTO;

use App\Enums\Gender;

readonly class PatientDTO
{
    public function __construct(
        public int     $userId,
        public string  $firstName,
        public string  $lastName,
        public string  $birthDate,
        public string  $gender,
        public string  $phone,
        public ?string $bloodGroup     = null,
        public ?string $allergies      = null,
        public ?string $city           = null,
        public ?string $address        = null,
        public ?string $emergencyName  = null,
        public ?string $emergencyPhone = null,
        public ?string $insuranceNumber = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            userId:         $data['user_id'],
            firstName:      $data['first_name'],
            lastName:       $data['last_name'],
            birthDate:      $data['birth_date'],
            gender:         $data['gender'],
            phone:          $data['phone'],
            bloodGroup:     $data['blood_group']      ?? null,
            allergies:      $data['allergies']        ?? null,
            city:           $data['city']             ?? null,
            address:        $data['address']          ?? null,
            emergencyName:  $data['emergency_name']   ?? null,
            emergencyPhone: $data['emergency_phone']  ?? null,
            insuranceNumber: $data['insurance_number'] ?? null,
        );
    }

    public function fullName(): string
    {
        return trim("{$this->firstName} {$this->lastName}");
    }

    public function toArray(): array
    {
        return array_filter([
            'user_id'          => $this->userId,
            'first_name'       => $this->firstName,
            'last_name'        => $this->lastName,
            'birth_date'       => $this->birthDate,
            'gender'           => $this->gender,
            'phone'            => $this->phone,
            'blood_group'      => $this->bloodGroup,
            'allergies'        => $this->allergies,
            'city'             => $this->city,
            'address'          => $this->address,
            'emergency_name'   => $this->emergencyName,
            'emergency_phone'  => $this->emergencyPhone,
            'insurance_number' => $this->insuranceNumber,
        ], fn($v) => $v !== null);
    }
}
