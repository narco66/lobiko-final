<?php

namespace App\DTO;

readonly class AppointmentDTO
{
    public function __construct(
        public int     $patientId,
        public int     $medecinId,
        public string  $scheduledAt,
        public string  $type,
        public ?string $reason        = null,
        public ?int    $structureId   = null,
        public ?string $notes         = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            patientId:   $data['patient_id'],
            medecinId:   $data['medecin_id'],
            scheduledAt: $data['scheduled_at'],
            type:        $data['type'],
            reason:      $data['reason']       ?? null,
            structureId: $data['structure_id'] ?? null,
            notes:       $data['notes']        ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'patient_id'   => $this->patientId,
            'medecin_id'   => $this->medecinId,
            'scheduled_at' => $this->scheduledAt,
            'type'         => $this->type,
            'reason'       => $this->reason,
            'structure_id' => $this->structureId,
            'notes'        => $this->notes,
        ], fn($v) => $v !== null);
    }
}
