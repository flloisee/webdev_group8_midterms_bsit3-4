<?php

namespace App\Enums;
enum BlogCategory: string {

    case Laravel    = 'laravel';
    case Php        = 'php';
    case Database   = 'database';
    case Frontend   = 'frontend';

    public function label(): string {
        return match($this) {
            self::Laravel   => 'Laravel',
            self::Php       => 'PHP',
            self::Database  => 'Database',
            self::Frontend  => 'Frontend',
            default => 'General'
        };
    }

}