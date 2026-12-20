<?php

namespace App\Enums;

enum SalleType: string {

    case AMPHI = 'amphi';
    case SALLE_COURS = 'salle_cours';
    case SALLE_CONFERENCE = 'salle_conference';
    case LABORATOIRE = 'laboratoire';
    case ESPACE = 'espace';

    public static function default(): self {
        return self::SALLE_COURS;
    }

    public function label(): string {
        return match ($this) {
            self::AMPHI => 'Amphithéâtre',
            self::SALLE_COURS => 'Salle de cours',
            self::SALLE_CONFERENCE => 'Salle de conférence',
            self::LABORATOIRE => 'Laboratoire',
            self::ESPACE => 'Espace / Terrain',
        };
    }

    public function color(): string {
        return match ($this) {
            self::AMPHI => 'purple',
            self::SALLE_COURS => 'blue',
            self::SALLE_CONFERENCE => 'amber',
            self::LABORATOIRE => 'teal',
            self::ESPACE => 'green',
        };
    }

    public function icon(): string {
        return match ($this) {
            self::AMPHI => 'academic-cap',
            self::SALLE_COURS => 'building-office',
            self::SALLE_CONFERENCE => 'microphone',
            self::LABORATOIRE => 'beaker',
            self::ESPACE => 'map-pin',
        };
    }
}
