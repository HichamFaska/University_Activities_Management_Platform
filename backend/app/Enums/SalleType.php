<?php

namespace App\Enums;

enum SalleType: string
{
    case AMPHI = 'amphi';
    case SALLE_COURS = 'salle_cours';
    case SALLE_CONFERENCE = 'salle_conference';
    case LABORATOIRE = 'laboratoire';
    case ESPACE = 'espace';
    case ATELIER = 'atelier';
    case SALLE_SPECIALISEE = 'salle_specialisee';
    case SALLE_POLYVALENTE = 'salle_polyvalente';
    case CENTRE_CALCUL = 'centre_calcul';

    public static function default(): self
    {
        return self::SALLE_COURS;
    }

    public function label(): string
    {
        return match ($this) {
            self::AMPHI => 'Amphithéâtre',
            self::SALLE_COURS => 'Salle de cours',
            self::SALLE_CONFERENCE => 'Salle de conférence',
            self::LABORATOIRE => 'Laboratoire',
            self::ESPACE => 'Espace / Terrain',
            self::ATELIER => 'Atelier',
            self::SALLE_SPECIALISEE => 'Salle spécialisée',
            self::SALLE_POLYVALENTE => 'Salle polyvalente',
            self::CENTRE_CALCUL => 'Centre de calcul',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::AMPHI => 'purple',
            self::SALLE_COURS => 'blue',
            self::SALLE_CONFERENCE => 'amber',
            self::LABORATOIRE => 'teal',
            self::ESPACE => 'green',
            self::ATELIER => 'orange',
            self::SALLE_SPECIALISEE => 'indigo',
            self::SALLE_POLYVALENTE => 'cyan',
            self::CENTRE_CALCUL => 'zinc',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::AMPHI => 'academic-cap',
            self::SALLE_COURS => 'building-office',
            self::SALLE_CONFERENCE => 'microphone',
            self::LABORATOIRE => 'beaker',
            self::ESPACE => 'map-pin',
            self::ATELIER => 'wrench',
            self::SALLE_SPECIALISEE => 'door-open',
            self::SALLE_POLYVALENTE => 'layers',
            self::CENTRE_CALCUL => 'monitor',
        };
    }
}
