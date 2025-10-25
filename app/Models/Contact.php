<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 */
class Contact extends Model
{
    protected $table = 'contacts';
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];
}
