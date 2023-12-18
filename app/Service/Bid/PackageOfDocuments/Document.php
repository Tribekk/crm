<?php

namespace App\Service\Bid\PackageOfDocuments;

use App\Enums\Documents\DocumentTypeEnum;
use App\Models\DocumentSignature;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\IAdapter;

/**
 * Документ
 *
 * Class Document
 * @package App\Service\PackageOfDocuments
 */
class Document
{
    /** @var string|null Для групповых заявок, для определения принадлежности документа к нужной заявке */
    public ?string $bidId = null;
    /** @var null|string Для групповых заявок, для определения принадлежности документа к нужной заявке */
    public ?string $bidNumberRequest = null;
    public string $name;
    public string $nameSig;
    public string $title;
    public ?string $description = null;
    public string $path;
    public string $extension;
    public string $fileName;
    public bool $uploaded;
    public bool $needToSign;
    public bool $needToSignBank;
    public bool $canBeUploaded;
    public bool $canBeGenerated;
    public bool $isRequired;
    public ?string $ecpHash = null;
    public ?int $hashType = null;
    public ?string $comment = null;
    public ?string $section = null;
    public bool $hasTemplate = false;
    public bool $showToAgent = true;
    public bool $canBeDeleted = false;

    public ?string $sigPath = null;

    /** @var bool|mixed Подписан ли документ клиентом */
    public bool $signed = false;

    /** @var bool|mixed Подписан ли документ банком */
    public bool $signedByBank = false;

    /**
     * @var null|string Банк заявки, к которой принадлежит документ
     */
    public ?string $originalBankSlug = null;

    /** @var array Банки, к которым относится документ. Для мультибанковских заявок */
    public array $bankSlugs = [];

    /**
     * @var ?DocumentSignature $clientSignature
     */
    public ?DocumentSignature $clientSignature = null;

    /**
     * @var ?DocumentSignature $bankSignature
     */
    public ?DocumentSignature $bankSignature = null;

    /**
     * Информация о сертификате, которым подписан документ
     *
     * @var array
     */
    public array $sigCertificate;

    /**
     * Информация о валидности подписи
     *
     * @var array
     */
    public array $sigInfo;

    /**
     * @var null|string
     */
    public ?string $generator;

    /** @var null|string Содержимое документа в base64 */
    public ?string $content = null;

    /** @var null|string Содержимое файла подписи в base64 */
    public ?string $clientSignatureContent = null;

    /** @var bool $hasFrontendCondition - Условия отображения определяются на frontend */
    public bool $hasFrontendCondition = false;

    /**
     * @var IAdapter|null
     */
    protected ?IAdapter $adapter = null;

    /** @var DocumentTypeEnum Тип документа */
    public DocumentTypeEnum $type;

    /**
     * Document constructor.
     *
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        $this->name = $attributes['name'] ?? '';
        $this->nameSig = $attributes['nameSig'] ?? '';
        $this->title = $attributes['title'] ?? '';
        $this->description = $attributes['description'] ?? '';
        $this->path = $attributes['path'] ?? '';
        $this->extension = $attributes['extension'] ?? '';
        $this->fileName = $attributes['fileName'] ?? '';
        $this->uploaded = $attributes['uploaded'] ?? false;
        $this->canBeUploaded = $attributes['canBeUploaded'] ?? true;
        $this->canBeDeleted = $attributes['canBeDeleted'] ?? false;
        $this->needToSign = $attributes['needToSign'] ?? false;
        $this->needToSignBank = $attributes['needToSignBank'] ?? false;
        $this->canBeGenerated = $attributes['canBeGenerated'] ?? false;
        $this->isRequired = $attributes['isRequired'] ?? true;
        $this->sigCertificate = $attributes['sigCertificate'] ?? [];
        $this->sigInfo = $attributes['sigInfo'] ?? [];
        $this->clientSignature = $attributes['clientSignature'] ?? null;
        $this->bankSignature = $attributes['bankSignature'] ?? null;
        $this->comment = $attributes['comment'] ?? '';
        $this->signed = $attributes['signed'] ?? $this->clientSignature !== null;
        $this->section = $attributes['section'] ?? null;
        $this->showToAgent = $attributes['showToAgent'] ?? true;
        $this->generator = $attributes['generator'] ?? null;
        $this->bankSlugs = $attributes['bankSlugs'] ?? [];
        $this->originalBankSlug = $attributes['originalBankSlug'] ?? null;
        $this->hasFrontendCondition = $attributes['hasFrontendCondition'] ?? false;
        $this->type = (!empty($attributes['type']) && DocumentTypeEnum::isValid($attributes['type']))
            ? DocumentTypeEnum::from($attributes['type'])
            : DocumentTypeEnum::QUESTIONNAIRE();
    }

    /**
     * @return bool
     */
    public function hasComment(): bool
    {
        return !empty($this->comment);
    }

    /**
     * @return $this
     */
    public function checkLoad(): Document
    {
        if ($this->adapter === null) {
            throw new \RuntimeException('Не задан адаптер');
        }
        return $this->adapter->checkLoad($this);
    }

    /**
     * @return $this
     */
    public function checkSign(): Document
    {
        if ($this->adapter === null) {
            throw new \RuntimeException('Не задан адаптер');
        }
        return $this->adapter->checkSign($this);
    }

    /**
     * @return Document
     */
    public function fillContent(): Document
    {
        if ($this->adapter === null) {
            throw new \RuntimeException('Не задан адаптер');
        }
        return $this->adapter->fillContent($this);
    }

    /**
     * @return Document
     */
    public function generate(): Document
    {
        if ($this->adapter === null) {
            throw new \RuntimeException('Не задан адаптер');
        }
        return $this->adapter->generate($this);
    }

    /**
     * @param IAdapter $adapter
     *
     * @return $this
     */
    public function setAdapter(IAdapter $adapter): self
    {
        $this->adapter = $adapter;
        return $this;
    }

}
