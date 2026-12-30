<?php

namespace App\Enums;

enum ReclamationStatus: string {

    case EN_ATTENTE = 'en_attente';
    case EN_COURS = 'en_cours';
    case RESOLUE = 'resolue';
    case REJETEE = 'rejetee';

    public static function default(): self {
        return self::EN_ATTENTE;
    }

    public function label(): string {
        return match ($this) {
            self::EN_ATTENTE => 'En attente',
            self::EN_COURS => 'En cours de traitement',
            self::RESOLUE => 'Résolue',
            self::REJETEE => 'Rejetée',
        };
    }

    public function color(): string {
        return match ($this) {
            self::EN_ATTENTE => 'amber',
            self::EN_COURS => 'blue',
            self::RESOLUE => 'green',
            self::REJETEE => 'red',
        };
    }
}
