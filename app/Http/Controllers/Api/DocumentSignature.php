<?php

namespace App\Models;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Models\Casts\Certificate\CastInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JSONStructures\Certificate\Info;
use Illuminate\Support\Str;

/**
 * @property int       $id
 * @property int       $document_id
 * @property ?int      $user_id
 * @property Info      $certificate               Информация о сертификате в виде json
 * @property string    $validation_status         Статус валидации подписи
 * @property ?string   $validation_date           Дата валидации
 * @property string    $user_type                 Тип пользователя (bank, entity, agent, sub_agent)
 * @property string    $thumbprint                "Отпечаток" подписи
 * @property string    $path                      Путь до подписанного файла
 *
 * @property-read bool $uploaded                  Существует ли подписанный файл на диске
 * @property-read User $user
 */
class DocumentSignature extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];
    
    protected $casts = [
        'certificate' => CastInfo::class,
    ];
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
    
    /**
     * @return bool
     */
    public function getUploadedAttribute(): bool
    {
        return Storage::disk('local')->exists($this->path);
    }
    
    /**
     * @return ?string
     */
    public function basename(): ?string
    {
        return File::basename($this->path) ? : null;
    }
    
    /**
     * @return null|string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function base64(): ?string
    {
        if (!$this->uploaded) {
            return null;
        }
        return base64_encode(Storage::disk('local')->get($this->path));
    }
    
    /**
     * Удалить запись о подписании, и удалить подписанный файл с диска
     *
     * @return \App\Models\DocumentSignature
     */
    public function remove(): DocumentSignature
    {
        $disk = Storage::disk('local');
        if ($this->uploaded) {
            $disk->delete($this->path);
        }
        if ($this->path) {
            $sgnPath = Str::of($this->path)->before('.sig') . '.sgn';
            if ($disk->exists($sgnPath)) {
                $disk->delete($sgnPath);
            }
        }
        $this->delete();
        return $this;
    }
    
}
