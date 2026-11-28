<?php

namespace App\Modules\Finance\Domain\Enums;

/**
 * Where the association's money sits: the office safe, the bank, and the
 * online wallet (paid through Paymob, waiting for Paymob to settle it to the
 * bank).
 */
enum Account: string
{
    case Safe = 'safe';
    case Bank = 'bank';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::Safe => 'الخزنة',
            self::Bank => 'البنك',
            self::Online => 'المحفظة الأونلاين',
        };
    }
}
