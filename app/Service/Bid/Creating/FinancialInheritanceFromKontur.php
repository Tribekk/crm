<?php

declare(strict_types=1);

namespace App\Service\Bid\Creating;

use App\Enums\AnketaSourceEnum;
use App\Enums\LegalFormEnum;
use App\Helpers\Periods\Period;
use App\Helpers\QuarterPeriod;
use App\Models\Bid;
use App\Models\FinancialData;
use App\Source\Kontur\KonturSource;
use App\Source\PartnerIntegration\Qiwi\Helpers\PeriodHelper;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Class FinancialInheritanceFromKontur
 *
 * @package App\Service\Bid\Creating
 */
class FinancialInheritanceFromKontur
{
    /**
     * @param \App\Models\Bid $bid
     *
     * @return void
     * @throws \Exception
     */
    public function fillFinancialData(Bid $bid): void
    {
        // для Роботов грузим периоды по-сторому, для всех других банков пока загружаем как для Киви
        switch ($bid->bankSource->anketa_source) {
            case AnketaSourceEnum::YOROBOT:
                $quarters = QuarterPeriod::getQuarters(Carbon::parse($bid->created_at)->format('Y-m-d'));
                break;
            default:
                $quarters = PeriodHelper::getHumanPeriods(
                    Carbon::parse($bid->created_at)->toDateString(),
                    Carbon::parse($bid->principal->registration_date)->toDateString() ?? null,
                    $bid->principal->isIp() ? LegalFormEnum::IP : LegalFormEnum::LEGAL
                );
                $quarters = array_map(function (Period $period) {
                    return (array)$period;
                }, $quarters);
                break;
        }
        $periods = $this->getFinancialData($bid->principal->inn, $quarters);

        $periods->each(function ($form) use ($bid, $quarters) {
            $financialData = FinancialData::firstOrCreate(
                [
                    'year' => $form->year,
                    'quarter' => collect($quarters)->firstWhere('year', $form->year)['quarter'],
                    'entity_id' => $bid->principal->id,
                ]
            );

            foreach ($form->form1 as $item) {
                if (!in_array('code_' . $item->code, $financialData->getFillable())) {
                    continue;
                }
                $financialData->{'code_' . $item->code} = (optional($item)->endValue ?? 0) / 1000;

                // fix: строка 1700 (ее нет в контуре, ее надо приравнивать к 1600).
                if ($item->code === 1600) {
                    $financialData->code_1700 = (optional($item)->endValue ?? 0) / 1000;
                }
            }

            foreach ($form->form2 as $item) {
                if (!in_array('code_' . $item->code, $financialData->getFillable())) {
                    continue;
                }
                $value = ((optional($item)->endValue ?? 0) / 1000);
                $financialData->{'code_' . $item->code} = FinancialData::getCorrectValue('code_' . $item->code, $value);
            }

            $financialData->source = 'kontur';
            $financialData->save();
        });
    }
    
    /**
     * @param string $inn
     * @param array  $quarters
     *
     * @return \Illuminate\Support\Collection
     */
    public function getFinancialData(string $inn, array $quarters): Collection
    {
        $konturData = KonturSource::getBuh($inn);
        
        if (empty($konturData->buh->buhForms)) {
            return Collection::make();
        }
        
        return collect($konturData->buh->buhForms)->whereIn('year', array_map(fn(array $quarter) => $quarter['year'], $quarters));
    }
}
