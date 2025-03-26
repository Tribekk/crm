<?php

namespace App\Models;

use App\Models\Casts\CastJsonArray;
use Carbon\Carbon;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $contactable_id
 * @property string $contactable_type
 * @property ?string $fio
 * @property ?string $phone
 * @property ?string $email
 * @property array  $phones
 * @property array  $emails
 * @property string $position
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Contact extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'phones' => 'array',
        'emails' => CastJsonArray::class,
    ];

    protected static function newFactory(): Factory
    {
        return ContactFactory::new();
    }
}
