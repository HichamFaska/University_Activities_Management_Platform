<?php

namespace App\Enums;

enum UserRole: string {
    case USER = 'Utilisateur';
    case ADMIN = 'Administrateur';
    case ADE = 'Responsable ADE';
    case EXTRACURRICULAR_MANAGER = 'Responsable des activités para-universitaires';
    case VICE_DIRECTOR = 'Vice-directeur';
    case GENERAL_SECRETARY = 'Secrétaire générale';
    case SPONSOR = 'Marraine/Parrain';

    public static function default(): self {
        return self::USER;
    }
}