<?php

namespace App\Service\Documents\EcpSigning;

use App\Enums\SignatureValidationStatusEnum;
use App\Helpers\Service\Logging\LogService;
use App\Models\Bids\Bid;
use App\Models\Documents\Document;
use App\Models\DocumentSignature;
use App\Service\Bid\Documents\Builders\OfferBuilder;
use App\Service\Bid\Documents\Builders\QuestionnaireBuilder;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Documents\Ecp\Facades\EcpVerifier;
use App\Service\Documents\EcpSigning\DTO\DocumentDTO;
use App\Service\Documents\EcpSigning\DTO\SigningDTO;
use App\Service\Documents\EcpSigning\Utils\Handler;
use ClassTransformer\ClassTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Фасад для работы с подписанием документов
 */
class EcpSigning
{

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return DocumentsCollection
     */
    public function getQuestionnairePackageWithEcpHashes(Bid $bid): DocumentsCollection
    {
        $builder = new QuestionnaireBuilder($bid);

        return $builder->build()->getSigningCollection();
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getOfferPackageWithEcpHashes(Bid $bid): DocumentsCollection
    {
        $builder = new OfferBuilder($bid);

        return $builder->build()->getSigningCollection();
    }

    /**
     * @param Bid $sourceBid
     * @param SigningDTO $dto
     *
     * @return void
     */
    public function saveSignatures(Bid $sourceBid, SigningDTO $dto): void
    {
        $disk = Storage::disk('local');

        (new LogService())->logBigObject(
            sprintf('Заявка %d. Сохраняем подписи', $sourceBid->id) . PHP_EOL, $dto->toArray()
        );

        /** @var Bid $bid */
        foreach ($sourceBid->getRelatedBids() as $bid) {
            $bankSlugs = $dto->bankSlugs ?? [$bid->bank_slug];
            if (!in_array($bid->bank_slug, $bankSlugs)) {
                continue;
            }
            $documents = $bid->documents()
                ->whereIn('name', $dto->documents->pluck('name'))
                ->with('clientSignatures')
                ->get()
                ->mapWithKeys(fn (Document $document) => [$document->name => $document]);

            /** @var DocumentDTO $signedDocument */
            foreach ($dto->documents as $signedDocument) {
                if ($signedDocument->name === 'doc_anketa' && $signedDocument->bidId !== $bid->id) {
                    continue;
                }

                /** @var \App\Models\Document $document */
                $document = $documents->get($signedDocument->name);

                if ($document === null) {
                    continue;
                }

                if ($document->isBankDocument() && $signedDocument->bidId !== $bid->id) {
                    continue;
                }

                $handler = new Handler($bid, $document);
                $handler->store($signedDocument->signature);
                $path = $handler->getSigLocation();

                /** @var Collection $signatures */
                $signatures = optional($document->clientSignatures);
                $signature = $signatures->first() ?? new DocumentSignature();

                # Удалить предудущий подписанный файл
                if (!empty($signature->path) && $signature->path !== $path && $disk->exists($signature->path)) {
                    $disk->delete($signature->path);
                }

                $signature->document_id = $document->id;
                $signature->certificate = $dto->certificate;
                # TODO: create enum for validation_status
                $signature->validation_status = SignatureValidationStatusEnum::fromBoolean(EcpVerifier::verify($path))->getValue();
                $signature->validation_date = now();
                $signature->user_id = $dto->user->id;
                $signature->user_type = $dto->user->type;
                $signature->thumbprint = $dto->certificate['thumbprint'];
                $signature->path = $path;
                $signature->save();
            }
        }
    }

    /**
     * @param Bid   $bid
     * @param array $data
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function saveQuestionnaireSignatures(Bid $bid, array $data): void
    {
        (new LogService())->logBigObject(sprintf('Заявка %d. Сохраняем подписи анкеты', $bid->id), $data);
        $dto = ClassTransformer::transform(SigningDTO::class, $data);
        $this->saveSignatures($bid, $dto);
    }

    /**
     * @param Bid   $bid
     * @param array $data
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function saveOfferSignatures(Bid $bid, array $data): void
    {
        (new LogService())->logBigObject(sprintf('Заявка %d. Сохраняем подписи оффера', $bid->id), $data);
        $dto = ClassTransformer::transform(SigningDTO::class, $data);

        $this->saveSignatures($bid, $dto);
    }

}
