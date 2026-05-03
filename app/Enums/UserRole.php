<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN       = 'super_admin';
    case ADMIN_SYSTEME     = 'admin_systeme';
    case ADMIN_FINANCIER   = 'admin_financier';
    case PATIENT           = 'patient';
    case MEDECIN           = 'medecin';
    case STRUCTURE_MEDICALE = 'structure_medicale';
    case LABORATOIRE       = 'laboratoire';
    case PHARMACIE         = 'pharmacie';
    case ASSURANCE         = 'assurance';
    case AGENT_AGREE       = 'agent_agree';
    case SUPPORT_CLIENT    = 'support_client';
    case REGULATEUR_SANTE  = 'regulateur_sante';

    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN        => 'Super Administrateur',
            self::ADMIN_SYSTEME      => 'Administrateur Système',
            self::ADMIN_FINANCIER    => 'Administrateur Financier',
            self::PATIENT            => 'Patient',
            self::MEDECIN            => 'Médecin',
            self::STRUCTURE_MEDICALE => 'Structure Médicale',
            self::LABORATOIRE        => 'Laboratoire',
            self::PHARMACIE          => 'Pharmacie',
            self::ASSURANCE          => 'Assurance',
            self::AGENT_AGREE        => 'Agent Agréé',
            self::SUPPORT_CLIENT     => 'Support Client',
            self::REGULATEUR_SANTE   => 'Régulateur Santé',
        };
    }

    public function dashboardRoute(): string
    {
        return match($this) {
            self::SUPER_ADMIN, self::ADMIN_SYSTEME => 'admin.dashboard',
            self::ADMIN_FINANCIER  => 'finance.dashboard',
            self::PATIENT          => 'patient.dashboard',
            self::MEDECIN          => 'medecin.dashboard',
            self::STRUCTURE_MEDICALE => 'structure.dashboard',
            self::LABORATOIRE      => 'laboratoire.dashboard',
            self::PHARMACIE        => 'pharmacie.dashboard',
            self::ASSURANCE        => 'assurance.dashboard',
            self::AGENT_AGREE      => 'agent.dashboard',
            self::SUPPORT_CLIENT   => 'support.dashboard',
            self::REGULATEUR_SANTE => 'regulateur.dashboard',
        };
    }

    public static function adminRoles(): array
    {
        return [self::SUPER_ADMIN, self::ADMIN_SYSTEME, self::ADMIN_FINANCIER];
    }

    public static function healthProviderRoles(): array
    {
        return [self::MEDECIN, self::STRUCTURE_MEDICALE, self::LABORATOIRE, self::PHARMACIE];
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
