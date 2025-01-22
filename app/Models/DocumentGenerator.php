<?php

namespace App\Models;

use App\Models\Bids\Bid;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Class DocumentTemplate
 *
 * @property string      $id
 * @property string      $document_id
 * @property string      $generator
 * @property string      $path
 * @property string      $title
 * @property Carbon      $created_at
 * @property Carbon      $updated_at
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DocumentGenerator extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'document_generators';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
