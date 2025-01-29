<?php

namespace App\Service\Documents;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Class DocumentAbstract
 *
 * @package App\Service\Documents\Document
 */
abstract class DocumentAbstract
{
    /**
     * @var mixed Пользователь, вызвавший генерацию
     */
    public $user = null;
    /**
     * Имя файла
     *
     * @var string
     */
    protected string $name = '';
    /**
     * Путь к файлу
     *
     * @var string
     */
    protected $path = '';
    /**
     * Путь к файлу
     *
     * @var string
     */
    protected string $format = '';
    /**
     * @var string
     */
    protected string $title = '';
    /**
     * @var FilesystemAdapter
     */
    protected $disk;
    /**
     * Удалить старый файл перед сохранением нового
     * @var bool
     */
    protected bool $deleteOld = true;

    /**
     * DocumentAbstract constructor.
     */
    public function __construct()
    {
        $this->disk = Storage::disk('local');
    }


    /**
     * Генерация документа
     *
     * @return DocumentAbstract
     */
    abstract public function generate(): DocumentAbstract;

    /**
     * Получить документ
     *
     * @param array|null $attr
     *
     * @return string
     */
    abstract public function get(?array $attr = null);

    /**
     * Сохранить документ
     *
     * @param bool $temp Сохранение документа во временную директорию
     *
     * @return DocumentAbstract
     */
    abstract public function save(bool $temp = false): DocumentAbstract;

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path($this->getPath());
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @param string $path
     */
    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    /**
     * @return string
     */
    public function getFormat(): string
    {
        return $this->format;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * @return string
     */
    public function getOriginalName(): string
    {
        return $this->name . '.' . $this->format;
    }

    /**
     * Возвращает наименование файла для НБКИ
     *
     * @return string
     */
    public function getOriginalNameNbki(): string
    {
        return $this->name . '_nbki' . '.' . $this->format;
    }

    /**
     * @return string
     */
    public function getFileName(): string
    {
        return $this->title . '.' . $this->format;
    }

    /**
     * @return bool
     */
    public function exists(): bool
    {
        return $this->disk->exists($this->getPath());
    }

    /**
     * @return $this
     */
    public function makeDirectory(): DocumentAbstract
    {
        $this->disk->makeDirectory(File::dirname($this->getPath()));
        return $this;
    }

    /**
     * Данные, участвующие при формировании документа
     *
     * @return array
     */
    public function getDocumentData(): array
    {
        return [];
    }
}
