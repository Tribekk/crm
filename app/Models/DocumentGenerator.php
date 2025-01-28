<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class DocumentGenerator
 *
 * @property string        $id
 * @property string        $title
 * @property string        $document_id
 * @property string        $generator
 * @property string        $extension
 * @property string|null   $template
 * @property int           $priority
 * @property Carbon        $created_at
 * @property Carbon        $updated_at
 *
 * @property string|null   $rule_legal_form     Правило: организационно правовая форма
 *
 * @property-read Document $document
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

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
