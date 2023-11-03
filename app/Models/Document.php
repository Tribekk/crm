<?php

namespace App\Models;

use App\Helpers\MemoryDebug;
use App\Models\Bids\Bid;
use Carbon\Carbon;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Ramsey\Uuid\Uuid;

/**
 * @property int                          $id                      Служебное наименование документа
 * @property string                       $name                    Служебное наименование документа
 * @property string                       $hash                    Хэш наименования документа
 * @property ?string                      $path                    Расположение файла относительно local storage
 * @property string                       $original_file_name      Название файла документа с которым его загрузил пользователь
 * @property string                       $title                   Полное текстовое наименование документа
 * @property string                       $type                    Тип документа отосящийся к одному и тому же наименованию(name) документа
 * @property string                       $formed_at               Дата формирования документа
 * @property string                       $cabinet                 К какому кабинету относится документ (AGENT, BANK)
 * @property string                       $foreign_identifier      Внешний идентификатор документа
 * @property int                          $documentable_id         id записи таблицы связанной через полиморфную связь
 * @property string                       $documentable_type       Полиморфная модель с которой связан документ
 * @property array                        $tags                    Тэги для документа
 * @property array                        $files                   Список файлов (если документ содержит несколько файлов)
 * @property Carbon                       $created_at
 * @property Carbon                       $updated_at
 *
 * @property-read bool                          $uploaded                      Существует ли документ на диске
 * @property-read Collection<DocumentSignature> $signatures
 * @property-read Collection<DocumentSignature> $clientSignatures
 * @property-read Collection<DocumentSignature> $bankSignatures
 *
 */
class Document extends Model
{
    use HasUuids, HasFactory, Taggable;

    const CABINET_AGENT = 'AGENT';

    const CABINET_BANK = 'BANK';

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
     * @return bool
     */
    public function getUploadedAttribute(): bool
    {
        if (empty($this->path)) {
            return false;
        }
        $disk = Storage::disk('local');
        return $disk->exists($this->path) && File::isFile($disk->path($this->path));
    }

    /**
     * @return HasMany
     */
    public function signatures(): HasMany
    {
        return $this->hasMany(DocumentSignature::class);
    }

    /**
     * @return HasMany
     */
    public function clientSignatures(): HasMany
    {
        return $this->signatures()->where('user_type', 'entity')->latest('id');
    }

    /**
     * @return HasMany
     */
    public function bankSignatures(): HasMany
    {
        return $this->signatures()->where('user_type', 'bank')->latest('id');
    }

    /**
     * @return null|\App\Models\DocumentSignature
     */
    public function getLastClientSignature(): ?DocumentSignature
    {
        # В clientSignatures сортировка: order by id desc, поэтому берем первый элемент
        return $this->clientSignatures->first();
    }

    /**
     * @return null|\App\Models\DocumentSignature
     */
    public function getLastBankSignature(): ?DocumentSignature
    {
        # В clientSignatures сортировка: order by id desc, поэтому берем первый элемент
        return $this->bankSignatures->first();
    }

    /**
     * @return bool
     */
    public function signedByClient(): bool
    {
        return $this->clientSignatures->count() > 0;
    }

    /**
     * @return bool
     */
    public function signedByBank(): bool
    {
        return $this->bankSignatures->count() > 0;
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
        $this->original_file_name = $originalName ? : $this->original_file_name;
        $this->hash = md5($content);

        $storage = Storage::disk('local');
        $storage->makeDirectory($this->folder());

        $storage->put($path, $content);

        return $this;
    }

    /**
     * @param string                        $path
     * @param \Illuminate\Http\UploadedFile $file
     *
     * @return $this
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function putUploadedFile(string $path, UploadedFile $file): Document
    {
        $this->put($path, $file->get(), $file->getClientOriginalName());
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
     * @return string
     */
    public function size(): string
    {
        return MemoryDebug::formatBytes(File::size($this->path));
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
     * Удалить файл с диска
     *
     * @return \App\Models\Documents\Document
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
     * @return bool
     */
    public function isBankDocument(): bool
    {
        return $this->cabinet === self::CABINET_BANK;
    }

    /**
     * @return bool
     */
    public function isClientDocument(): bool
    {
        return $this->cabinet === self::CABINET_AGENT;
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
     * @param string $cabinet
     *
     * @return $this
     */
    public function setCabinet(string $cabinet): Document
    {
        $this->cabinet = $cabinet;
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
     * @param null|\Carbon\Carbon $date
     *
     * @return \App\Models\Documents\Document
     */
    public function refreshFormDate(?Carbon $date = null): Document
    {
        $this->formed_at = $date ?? now();
        return $this;
    }

    /**
     * Удалить сертификаты и подписи по документу
     *
     * @return \App\Models\Documents\Document
     */
    public function unsign(): Document
    {
        return $this->unsignClient()->unsignBank();
    }

    /**
     * Удалить подписи и сертификаты клиента по документу
     *
     * @return \App\Models\Documents\Document
     */
    public function unsignClient(): Document
    {
        /** @var \App\Models\DocumentSignature $signature */
        foreach ($this->clientSignatures as $signature) {
            $signature->remove();
        }
        return $this;
    }

    /**
     * Удалить подписи и сертификаты банка по документу
     *
     * @return \App\Models\Documents\Document
     */
    public function unsignBank(): Document
    {
        /** @var \App\Models\DocumentSignature $signature */
        foreach ($this->bankSignatures as $signature) {
            $signature->remove();
        }
        return $this;
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \App\Models\Documents\Document
     */
    public function copyToBid(Bid $bid): Document
    {
        $disk = Storage::disk('local');

        $document = $bid->document($this->name, ['cabinet' => $this->cabinet]);
        $locationFormat = 'bids/%bid_id/%side/%base_name';
        $location = strtr(
            $locationFormat,
            [
                '%bid_id' => $bid->id,
                '%side' => $this->isClientDocument() ? 'client' : 'bank',
                '%base_name' => $this->basename(),
            ]
        );

        $document->remove();
        $disk->delete($location);
        $disk->copy($this->path, $location);

        $document
            ->setPath($location)
            ->setTitle($this->title)
            ->setOriginalFileName($this->original_file_name)
            ->setHash($this->hash)
            ->refreshFormDate()
            ->unsign()
            ->save();

        return $document;
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
