<?php

namespace App\Repository\Bid\Documents\DTO;

use App\Service\LogicalRule\BidConditionsCalculateService;
use ClassTransformer\Hydrator;
use Illuminate\Support\Collection;

/**
 *
 */
class BidDocumentDTO
{
    /** @var string ИД */
    public string $id;

    /** @var string ИД схемы-родителя */
    private string $pid;

    /** @var string Алиас */
    public string $name;

    /** @var string Наименование */
    public string $title;

    /** @var string|null Описание */
    public ?string $description;

    /** @var string|null Комментарий */
    public string|null $comment;

    /** @var string Тип пакета */
    public string $type;

    /** @var bool Обязателен ли к загрузке */
    public bool $isRequired;

    /** @var string|null Шаблон */
    public string|null $template;

    /** @var bool Признак: запрошен индивидуально */
    public bool $isIndividual;

    /** @var Collection Файлы */
    public Collection $files;

    /** @var bool Документ загружен */
    public bool $uploaded;

    /** @var bool Можно просматривать? */
    public bool $canRead = false;

    /** @var bool Можно загружать? */
    public bool $canUpload = false;

    /** @var bool Можно удалять? */
    public bool $canDelete = false;

    /** @var bool Можно генерировать? */
    public bool $canGenerate = false;

    /** @var Collection|null Правила для чтения */
    private Collection|null $conditions_read;

    /** @var Collection|null Правила для изменения */
    private Collection|null $conditions_write;

    /**
     * @return string
     */
    public function getPid(): string
    {
        return $this->pid;
    }

    /**
     * @param BidConditionsCalculateService $service
     *
     * @return BidDocumentDTO
     */
    public function calculateConditions(BidConditionsCalculateService $service): static
    {
        $this->canRead = empty($this->conditions_read)
            || $service->calculate($this->conditions_read);
        $this->canUpload = empty($this->conditions_write)
            || $service->calculate($this->conditions_write);
        $this->canDelete = $this->canUpload;
        $this->canGenerate = $this->canUpload && $this->template;
        return $this;
    }

    /**
     * Приведение данных к DTO
     *
     * @param array $args
     *
     * @return void
     */
    public function transform(array $args): void
    {
        $this->id = $args['id'];
        $this->pid = $args['pid'];
        $this->name = $args['name'];
        $this->title = $args['title'];
        $this->description = $args['description'];
        $this->comment = $args['comment'] ?? null;
        $this->type = $args['type'];
        $this->isRequired = $args['is_required'] ?? true;
        $this->template = $args['template'] ?? null;
        $this->isIndividual = $args['is_individual'] ?? false;
        $this->conditions_read = $args['conditions_read'] ? collect($args['conditions_read']) : null;
        $this->conditions_write = $args['conditions_write'] ? collect($args['conditions_write']) : null;
        $this->conditions_sign = $args['conditions_sign'] ? collect($args['conditions_sign']) : null;
        $this->files = collect($args['files'] ?? [])
            ->map(fn ($file) => (new Hydrator())->create(BidFileDTO::class, $file));
        $this->uploaded = !$this->files->isEmpty();
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'title' => $this->title,
            'description' => $this->description,
            'comment' => $this->comment,
            'type' => $this->type,
            'isRequired' => $this->isRequired,
            'isIndividual' => $this->isIndividual,
            'files' => $this->files,
            'uploaded' => $this->uploaded,
            'canUpload' => $this->canUpload,
            'canDelete' => $this->canDelete,
            'canGenerate' => $this->canGenerate,
        ];
    }
}
