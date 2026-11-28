<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * The online wallet balance: paid through Paymob, not yet settled to the bank.
 *
 * @property int|string $amount
 */
class TotalOnline extends Model
{
    use LogsActivity;

    protected $table = 'total_onlines';

    protected $fillable = ['fund', 'amount'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->useLogName('Online')->logOnlyDirty();
    }
}
