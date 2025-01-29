<?php

namespace App\Models\Documents;

use App\Models\Traits\Taggable;
use Carbon\Carbon;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * @property int                                $id                            Служебное наименование документа
 * @property string                             $name                          Служебное наименование документа
 * @property string                             $hash                          Хэш наименования документа
 * @property ?string                            $path                          Расположение файла относительно local storage
 * @property string                             $original_file_name            Название файла документа с которым его загрузил пользователь
 * @property string                             $title                         Полное текстовое наименование документа
 * @property string                             $type                          Тип документа
 * @property string                             $formed_at                     Дата формирования документа
 * @property string                             $foreign_identifier            Внешний идентификатор документа
 * @property int                                $documentable_id               id записи таблицы связанной через полиморфную связь
 * @property string                             $documentable_type             Полиморфная модель с которой связан документ
 * @property array                              $tags                          Тэги для документа
 * @property array                              $files                         Список файлов (если документ содержит несколько файлов)
 * @property string|null                        $comment                       Комментарий к документу
 * @property int|null                           $document_package_id           ИД документа-шаблона из пакета
 * @property Carbon                             $created_at
 * @property Carbon                             $updated_at
 *
 * @property-read bool                          $uploaded                      Существует ли документ на диске
 * @property-read Collection<DocumentSignature> $signatures
 * @property-read Collection<DocumentSignature> $clientSignatures
 * @property-read Collection<DocumentSignature> $bankSignatures
 * @property-read DocumentPackage               $documentPackage
 *
 */
class Document extends Model
{
    use HasUuids, HasFactory, Taggable;

    protected $casts = [
        'formed_at' => 'date',
        'tags' => 'array',
        'files' => 'array',
    ];

    protected $guarded = ['id'];

    protected $appends = [
        'uploaded',
    ];

    /**
     * Документ-шаблон из пакета
     *
     * @return HasOne
     */
    public function documentPackage(): HasOne
    {
        return $this->hasOne(DocumentPackage::class, 'document_package_id');
    }

    /**
     * @return bool
     */
    public function getUploadedAttribute(): bool
    {
        if (empty($this->path)) {
            return false;
        }
        return Storage::disk('local')->exists($this->path);
    }

    /**
     * @return HasMany
     */
    public function signatures(): HasMany
    {
        return $this->hasMany(DocumentSignature::class);
    }

    /**
     * @param string       $path
     * @param UploadedFile $file
     *
     * @return $this
     * @throws FileNotFoundException
     */
    public function putUploadedFile(string $path, UploadedFile $file): Document
    {
        $this->put($path, $file->get(), $file->getClientOriginalName());
        return $this;
    }

    /**
     * @param string      $path
     * @param string      $content
     * @param null|string $originalName
     *
     * @return $this
     */
    public function put(string $path, string $content, ?string $originalName = null): self
    {
        $this->path = $path;
        $this->formed_at = now();
        $this->original_file_name = $originalName ?: $this->original_file_name;
        $this->hash = md5($content);

        $storage = Storage::disk('local');
        $storage->makeDirectory($this->folder());

        $storage->put($path, $content);

        return $this;
    }

    /**
     * @return string
     */
    public function folder(): string
    {
        return File::dirname($this->path);
    }

    /**
     * @param string|null $comment
     *
     * @return $this
     */
    public function setComment(?string $comment = null): Document
    {
        $this->comment = $comment;
        return $this;
    }

    /**
     * @return string
     */
    public function basename(): string
    {
        return File::basename($this->path);
    }

    /**
     * @return string
     */
    public function extension(): string
    {
        return File::extension($this->path);
    }

    /**
     * @return null|string
     * @throws FileNotFoundException
     */
    public function base64(): ?string
    {
        if (!$this->uploaded) {
            return null;
        }
        return base64_encode(Storage::disk('local')->get($this->path));
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(string $title): Document
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @param string $path
     *
     * @return $this
     */
    public function setPath(string $path): Document
    {
        $this->path = $path;
        return $this;
    }

    /**
     * @param string $hash
     *
     * @return $this
     */
    public function setHash(string $hash): Document
    {
        $this->hash = $hash;
        return $this;
    }

    /**
     * @param string $originalFileName
     *
     * @return $this
     */
    public function setOriginalFileName(string $originalFileName): Document
    {
        $this->original_file_name = $originalFileName;
        return $this;
    }

    /**
     * @param null|Carbon $date
     *
     * @return Document
     */
    public function refreshFormDate(?Carbon $date = null): Document
    {
        $this->formed_at = $date ?? now();
        return $this;
    }

    /**
     * Удалить сертификаты и подписи по документу
     *
     * @return Document
     */
    public function unsign(): Document
    {
        return $this->unsignClient()->unsignBank();
    }

    /**
     * Удалить подписи и сертификаты банка по документу
     *
     * @return Document
     */
    public function unsignBank(): Document
    {
        return $this;
        /** @var \App\Models\DocumentSignature $signature */
        foreach ($this->bankSignatures as $signature) {
            $signature->remove();
        }
        return $this;
    }

    /**
     * Удалить файл с диска
     *
     * @return Document
     */
    public function remove(): Document
    {
        if ($this->path !== null) {
            Storage::disk('local')->delete($this->path);
            $this->path = null;
        }

        return $this;
    }

    /**
     * Удалить подписи и сертификаты клиента по документу
     *
     * @return Document
     */
    public function unsignClient(): Document
    {
        return $this;
        /** @var \App\Models\DocumentSignature $signature */
        foreach ($this->clientSignatures as $signature) {
            $signature->remove();
        }
        return $this;
    }
}
