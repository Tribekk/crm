<?php

declare(strict_types=1);

namespace App\Service\Bid\Filling;

use App\Enums\AccountingTypeEnum;
use App\Enums\DocumentTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\MaritalStatusEnum;
use App\Enums\PledgeTypeEnum;
use App\Enums\TaxationSystemEnum;
use App\Helpers\Helper;
use App\Models\Bids\Bid;
use App\Service\Bid\BidService;
use App\Service\Bid\DTO\FullBidDto;
use App\Service\Bid\DTO\LicenseDto;
use App\Service\Bid\DTO\BalanceDto;
use App\Service\Bid\DTO\DirectorDto;
use App\Service\Bid\DTO\PrincipalDto;
use Carbon\Carbon;
use ClassTransformer\ClassTransformer;
use App\Service\Bid\DTO\BeneficiaryDto;
use App\Service\Bid\DTO\PersonShareholderDto;
use App\Service\Bid\DTO\CompanyShareholderDto;
use Illuminate\Contracts\Foundation\Application;
use App\Service\DigitalFaceService\DigitalFaceService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use stdClass;

use function current;

/**
 * Class DigitalFaceFillingSource
 */
final class DigitalFaceFillingSource implements FillingSourceInterface
{
    /**
     * @var DigitalFaceService|Application|null
     */
    private DigitalFaceService|Application|null $digitalFaceService;

    /**
     * @param Bid $bid
     */
    public function __construct(private Bid $bid)
    {
        $this->digitalFaceService = app(DigitalFaceService::class);
    }

    /**
     * @return null|FullBidDto
     * @throws ClassNotFoundException
     */
    public function get(): ?FullBidDto
    {
        $dto = null;
        $data = $this->digitalFaceService->getFullData($this->bid->principal->inn);

        if ($data !== []) {
            $dto = new FullBidDto();

            if (isset($data['principal'])) {
                foreach ($data['principal'] as $key => $value) {
                    $data['principal'][$key] = $this->casts($key, $value);
                }

                $dto->principal = ClassTransformer::transform(PrincipalDto::class, $data['principal']);

                if ($dto->principal->inn && isset($data['principal']['legal_address_gar'])) {
                    $address = $data['principal']['legal_address_gar'];
                    $address['inn'] = $dto->principal->inn;

                    DB::table('address')->updateOrInsert([
                        'inn'  => $address['inn'],
                        'type' => $address['type']
                    ], $address);
                }
            }

            if (isset($data['director']) && $data['director'] !== []) {
                $director = current($data['director']);

                foreach ($director as $key => $item) {
                    $director[$key] = $this->casts($key, $item);
                }

                $dto->director = ClassTransformer::transform(DirectorDto::class, $director);
            }

            if (isset($data['shareholder'])) {
                foreach ($data['shareholder'] as $key => $item) {
                    foreach ($item as $value) {
                        foreach ($value as $k => $val) {
                            $value[$k] = $this->casts($k, $val);
                        }

                        if ($key === 'FL') {
                            $dto->personsShareholders[] = ClassTransformer::transform(
                                PersonShareholderDto::class,
                                $value
                            );
                        } else {
                            $dto->companiesShareholders[] = ClassTransformer::transform(
                                CompanyShareholderDto::class,
                                $value
                            );
                        }
                    }
                }
            }

            if (isset($data['beneficiary'])) {
                foreach ($data['beneficiary'] as $item) {
                    foreach ($item as $key => $value) {
                        $item[$key] = $this->casts($key, $value);
                    }

                    $dto->beneficiaries[] = ClassTransformer::transform(BeneficiaryDto::class, $item);
                }
            }

            if (isset($data['license'])) {
                foreach ($data['license'] as $item) {
                    $dto->licences[] = ClassTransformer::transform(LicenseDto::class, $item);
                }
            }

            if (isset($data['finance'])) {
                foreach ($data['finance'] as $item) {
                    $dto->balances[] = ClassTransformer::transform(BalanceDto::class, $item);
                }
            }
        }

        return $dto;
    }

//    /**
//     * Загрузить документы из ЦП
//     *
//     * @param string[]|null $list - список имен документов
//     * если оставить null, то скачаются все доступные документы
//     * @return array
//     */
//    public function fillDocuments(?array $list = null): array
//    {
//        $result = collect($this->digitalFaceService->getFullData($this->bid->principal->inn));
//
//        // если нет документов, то дальше можно не идти
//        if (!$result->get('doc')) {
//            return [];
//        }
//
//        $principal = $result->get('principal');
//        $director = $result->get('director')[0] ?? null;
//        $shareholders = $result->get('shareholders');
//        $beneficiaries = $result->get('beneficiary');
//
//        $docs = collect($result->get('doc'));
//
//        // оставляем только запрошенные документы
//        if ($list) {
//            $docs = $docs->whereIn('name', $list);
//        }
//
//        if ($principal) {
//            $docs->where('inn', $principal['inn'])->each(function (array $doc) {
//                $this->downloadAndSaveDocument($doc);
//            });
//        }
//
//        if ($director) {
//            $docs->where('inn', $director['inn'])->each(function (array $doc) {
//                $this->downloadAndSaveDocument($doc);
//            });
//        }
//
//        if ($shareholders) {
//            if (isset($shareholders['UL'])) {
//                foreach ($shareholders['UL'] as $ulShareholder) {
//                    $docs->where('inn', $ulShareholder['inn'])->each(function (array $doc) {
//                        $this->downloadAndSaveDocument($doc);
//                    });
//                }
//            }
//            if (isset($shareholders['FL'])) {
//                foreach ($shareholders['FL'] as $flShareholder) {
//                    $docs->where('inn', $flShareholder['inn'])->each(function (array $doc) {
//                        $this->downloadAndSaveDocument($doc);
//                    });
//                }
//            }
//        }
//
//        if ($beneficiaries) {
//            foreach ($beneficiaries as $beneficiary) {
//                $docs->where('inn', $beneficiary['inn'])->each(function (array $doc) {
//                    $this->downloadAndSaveDocument($doc);
//                });
//            }
//        }
//
//        return $result->get('doc');
//    }

    /**
     * Скачать и сохранить документ
     *
     * @param array $doc
     * @return void
     */
    private function downloadAndSaveDocument(array $doc): void
    {
        $content = $this->digitalFaceService->download($doc['inn'], [
            'type' => Helper::isUL($doc['inn']) ? 'UL' : 'FL',
            'name' => $doc['name'],
        ]);

        if ($content->hasError()) {
            Log::error(
                "Заявка {$this->bid->id}: при скачивании документа {$doc['name']} из ЦП произошла ошибка" . PHP_EOL,
                [$content->getError()]
            );
            return;
        }

        $bidService = new BidService();
        $directory = $bidService->getDocumentDirectory($this->bid->id);

        $document = $this->bid->document($doc['name']);
        $document->put($directory . '/' . $doc['name'] . '.' . $doc['ext'], $content->getBody(), $doc['title']);
        $document->title = $doc['title'];
        $document->save();
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    private function casts(string $key, mixed $value): mixed
    {
        return match ($key) {
            'eio_protocol_date',
            'tax_authority_ogrn_date',
            'registration_date',
            'birth_date',
            'document_date',
            'document_expiration_date' => Carbon::parse($value),
            'document_type' => DocumentTypeEnum::from($value),
            'gender' => GenderEnum::from($value),
            'share' => $this->castShare((float)$value),
            'taxation_system' => $this->castTaxationSystem($value),
            'extra_pledge_type' => PledgeTypeEnum::from($value),
            'accounting_type' => AccountingTypeEnum::from($value),
            'marital_status' => MaritalStatusEnum::from($value),
            default => $value
        };
    }

    /**
     * @param float $value
     * @return stdClass
     */
    private function castShare(float $value): stdClass
    {
        $share = new stdClass();
        $share->percentagePlain = $value;

        return $share;
    }

    /**
     * @param string $data
     * @return TaxationSystemEnum
     */
    private function castTaxationSystem(string $data): TaxationSystemEnum
    {
        $map = [
            'ОСНО'      => 'OSNO',
            'УСН (6%)'  => 'USN_6',
            'УСН (15%)' => 'USN_15',
            'ЕНВД'      => 'ENVD',
            'ЕСХН'      => 'ESHN',
            'Патент'    => 'PATENT',
            'Иное'      => 'OTHER',
            'UNKNOWN'   => 'OTHER'
        ];

        $type = $map[$data] ?? $data;

        return new TaxationSystemEnum($type);
    }
}
