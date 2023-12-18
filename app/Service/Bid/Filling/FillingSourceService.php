<?php

namespace App\Service\Bid\Filling;

use App\Helpers\Helper;
use App\Models\Bids\Bid;
use App\Models\Entity\Entity;
use App\Service\Address\AddressHelperService;
use App\Service\Address\AddressService;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use App\Service\Bid\BidService;
use App\Service\Bid\Dto\CustomerDto;
use App\Service\Bid\Dto\FullBidDto;
use App\Source\Kontur\KonturSource;
use App\Source\Tagim\TagimSource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\BidLogger\BidLog;

class FillingSourceService
{
    /**
     * При изменении приоритета получения нужно изменить очерёдность
     */
    private const SOURCES = [
        DigitalFaceFillingSource::class,
        BaseFillingSource::class,
    ];

    private ?object $purchaseInfo = null;

    private ?object $customerEisInfo = null;

    private AnketaFieldsService $anketaFieldsService;

    private AddressHelperService $addressHelperService;

    /**
     * @param Bid $bid
     *
     */
    public function __construct(
        private Bid $bid,
    ) {
        $this->anketaFieldsService = app(AnketaFieldsService::class);
        $this->addressHelperService = new AddressHelperService(new AddressService());
    }

    /**
     * Заполнить данные по заявке
     *
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function fillExtended(): void
    {
        $extendedBid = $this->bid->extended;

        $purchaseInfo = $this->getPurchaseInfo();

        // если получили данные из тагима, то ставим метку о получении данных из открытых источников
        if (!$purchaseInfo || (isset($purchaseInfo->error) && $purchaseInfo->error === true)) {
            $extendedBid->exists_in_external_source = false;
        } else {
            $extendedBid->exists_in_external_source = true;
        }

        $contractLocation  = $this->getPurchaseInfo()->contract_region ?? null;
        if (!$contractLocation || $contractLocation === 'NULL') {
            $contractLocation = $extendedBid->contract_location;
        }

        $contractRegionCode = null;
        try {
            if ($contractLocation) {
                $contractRegionCode = $this->addressHelperService->getRegionCodeFromAddressString($contractLocation);
            }
        } catch (\Throwable $e) {
            Log::warning("Не удалось получить код региона из адреса '{$contractLocation}'" . PHP_EOL . $e);
        }


        // берём всегда первый ОКПД из списка
        $extendedBid->okpd_2 = !empty($this->getPurchaseInfo()->okpd2) ? $this->getPurchaseInfo()->okpd2[0] : null;
        $extendedBid->is_oversupply = $this->getPurchaseInfo()->contractConcluded ?? $extendedBid->is_oversupply;

        $extendedBid->object = $this->getPurchaseInfo()->object ?? $extendedBid->object;
        $extendedBid->contract_location = $contractLocation;
        $extendedBid->contract_region_code = $contractRegionCode;
        $extendedBid->start_price = Helper::delSpaceAndDot($this->getPurchaseInfo()->start_price ?? 0.0);
        $extendedBid->final_price = empty($extendedBid->final_price) ? $extendedBid->start_price : $extendedBid->final_price;
        $extendedBid->purchase_date_publish = isset($this->getPurchaseInfo()->date_publish)
            ? Carbon::parse($this->getPurchaseInfo()->date_publish)->format('Y-m-d') : $extendedBid->purchase_date_publish;
        $extendedBid->contract_reg_num = $this->getPurchaseInfo()->contract_regNum ?? $extendedBid->contract_reg_num;
        $extendedBid->provider_ident_type = $this->getPurchaseInfo()->provider_ident_type ?? $extendedBid->provider_ident_type;
        $extendedBid->auction_date = isset($this->getPurchaseInfo()->auction_date)
            ? Carbon::parse($this->getPurchaseInfo()->auction_date)->format('Y-m-d') : $extendedBid->auction_date;
        $extendedBid->submission_end_date = isset($this->getPurchaseInfo()->date_end)
            ? Carbon::parse($this->getPurchaseInfo()->date_end)->format('Y-m-d') : $extendedBid->submission_end_date;

        // записываем название площадки, на которой проводилась закупка
        if (isset($this->getPurchaseInfo()->platform)) {
            $extendedBid->platform_name = $this->getPurchaseInfo()->platform->name;
        }

        $extendedBid->save();
    }

    /**
     * Заполнить заказчика
     *
     * @return null|\App\Models\Entity\Entity
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function fillCustomer(): ?Entity
    {
        if (! (new BidService())->bidCanHaveCustomer($this->bid->contract_type, $this->bid->bg_type) || $this->bid->customer === null) {
            return null;
        }

        $customer = $this->getCustomer($this->bid->customer->inn, $this->bid->bidding_law);

        $customerModel = $this->bid->customer;

        $customerModel->fill($customer->toArray());

        // todo это поле заполняется, не ясно зачем, похоже на поддержку легаси
        $customerModel->address = $customer->legal_address->str ?? $customer->legal_address ?? '';

        $customerModel->save();

        return $customerModel;
    }

    /**
     * Получить данные по заказчику
     *
     * @param string $inn
     * @param string|null $biddingLaw
     *
     * @return \App\Service\Bid\DTO\CustomerDto
     */
    public function getCustomer(string $inn, string $biddingLaw = null): CustomerDto
    {
        $customerData = KonturSource::getReqEGRDetails($inn);

        $customer = new CustomerDto();

        if ($biddingLaw !== null && !empty($this->getCustomerEisInfo())) {
            $key = 'fz' . (intval($biddingLaw));
            $customer->contact_email = $this->getCustomerEisInfo()->{$key}->email ?? $this->getCustomerEisInfo()->fz44->email ?? null;
            $customer->contact_phone = $this->getCustomerEisInfo()->{$key}->phone ?? $this->getCustomerEisInfo()->fz44->phone ?? null;
        }

        $customer->inn = $customerData->inn;
        $customer->kpp = $customerData->kpp;
        $customer->ogrn = $customerData->ogrn;
        $customer->oktmo = $customerData->oktmo;
        $customer->okato = $customerData->okato;
        $customer->full_name = $customerData->fullName;
        $customer->short_name = $customerData->shortName;
        if ($customerData->nalogRegistrationDate) {
            $customer->registration_date = Carbon::instance($customerData->nalogRegistrationDate);
        }
        $customer->region_code = $customerData->regionCode;
        $customer->legal_address = $customerData->address;
        $customer->real_address = $customerData->address;

        return $customer;
    }

    /**
     * Получить информацию по закупке
     *
     * @return object
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    private function getPurchaseInfo(): object
    {
        if ($this->purchaseInfo === null) {
            $this->purchaseInfo = TagimSource::getPurchaseData($this->bid->extended->purchase ?: '') ?? new \stdClass();
            BidLog::log($this->bid->id, 'Данные данных по закупке ', $this->purchaseInfo);
        }
        return $this->purchaseInfo;
    }

    /**
     * Получить заказчика из ЕИС
     *
     * @return object
     */
    private function getCustomerEisInfo(): object
    {
        if ($this->customerEisInfo === null) {
            $this->customerEisInfo = TagimSource::findCustomer($this->bid->customer->inn ?: '') ?? new \stdClass();
            BidLog::log($this->bid->id, 'Получение данных заказчика ', $this->customerEisInfo);
        }
        return $this->customerEisInfo;
    }

    /**
     * Наполнить анкету
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \Exception
     */
    public function fillQuestionnaire(): void
    {
        $fillerService = new FillerService($this->bid);

        $result = null;

        foreach (self::SOURCES as $source) {
            // TODO при переходе на работу с ЦП убрать
            if ($source === DigitalFaceFillingSource::class && !config('services.work_df')) {
                continue;
            }

            try {
                /** @var FullBidDto $result */
                $result = (new $source($this->bid))->get();
                BidLog::log($this->bid->id, 'Получение данных по заявке ' . $source, $result);
                if ($result) {
                    break;
                }
            } catch (\Throwable $exception) {
                Log::error('Ошибка при получении данных для наследования из источника ' . $source . ' по заявке ' . $this->bid->number_request, [$exception]);
            }
        }

        if ($result) {
            $fillerService->fill($result);
        } else {
            Log::error('Не удалось унаследовать данные не из одного источника ' . $this->bid->number_request);
        }
    }

//    /**
//     * Наполнить документы из источника
//     *
//     * @return void
//     */
//    public function fillDocuments(): void
//    {
//        foreach (self::SOURCES as $source) {
//            // TODO при переходе на работу с ЦП убрать
//            if ($source === DigitalFaceFillingSource::class && !config('services.work_df')) {
//                continue;
//            }
//
//            try {
//                // получаем список документов из схемы
//                $docList = $this->anketaFieldsService->getQuestionnaireDocumentList($this->bid)->pluck('name');
//
//                $result = (new $source($this->bid))->fillDocuments($docList->toArray());
//                BidLog::log($this->bid->id, 'Скачены документы по заявке ' . $source, $result);
//                break;
//            } catch (\Throwable $exception) {
//                Log::error('Ошибка при получении документов из источника ' . $source . ' по заявке ' . $this->bid->number_request . PHP_EOL, [$exception]);
//            }
//        }
//    }

    /**
     * Заполнить все данные по заявке
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     * @throws \ReflectionException
     */
    public function fill(): void
    {
        $this->fillQuestionnaire();
        $this->fillExtended();
        $this->fillCustomer();
        // $this->fillDocuments();
    }

    /**
     * Заполнить только данные (без документов)
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     * @throws \ReflectionException
     */
    public function fillDataOnly(): void
    {
        $this->fillQuestionnaire();
        $this->fillExtended();
        $this->fillCustomer();
    }
}
