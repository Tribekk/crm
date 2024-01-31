<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Models\Entity\Entity;
use App\Models\Entity\Person;
use App\Models\JSONStructures\Shareholder\Share;
use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class RelateMap
 */
final class RelateULMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'inn'                 => 'inn',
        'share'               => 'share',
        'position'            => 'position',
        'basis_of_authority'  => 'basis_of_authority',
        'eio_protocol_number' => 'eio_protocol_number',
        'eio_protocol_date'   => 'eio_protocol_date',
    ];

    /**
     * @return void
     */
    protected function map(): void
    {
        $beneficiaries = $this->bid->principal->beneficiaries;

        if ($beneficiaries->isNotEmpty()) {
            $array = [];

            foreach ($beneficiaries as $key => $beneficiary) {
                $array[$key]['type'] = 'FL';
                $array[$key]['is_beneficiary'] = true;

                foreach ($this->map as $k => $item) {
                    if (isset($beneficiary->{$item})) {
                        $value = $this->cast($k, $beneficiary->{$item});
                        if ($value !== null) {
                            $array[$key][$k] = $value;
                        }
                    }
                }
            }

            $this->data = array_merge($this->data, $array);
        }

        if (!$this->bid->principal->isIp()) {
            $director = $this->bid->principal->director;
            $array = [];

            if ($director) {
                $array['type'] = 'FL';
                $array['is_director'] = true;

                foreach ($this->map as $key => $item) {
                    if (isset($director->{$item})) {
                        $value = $this->cast($key, $director->{$item});
                        if ($value !== null) {
                            $array[$key] = $value;
                        }
                    }
                }

                $this->data[] = $array;
            }

            $shareholders = $this->bid->principal->shareholders;

            if ($shareholders->isNotEmpty()) {
                $array = [];

                foreach ($shareholders as $key => $shareholder) {
                    $unit = $shareholder->unit;
                    $array[$key]['is_founder'] = true;

                    if ($shareholder->shareholder_type === Entity::class) {
                        $baseMap = (new BaseULMap($this->bid))->getMap();
                        $array[$key]['type'] = 'UL';

                        foreach ($baseMap as $k => $item) {
                            if (isset($unit->{$item})) {
                                $value = $unit[$item] ?? null;
                                if ($value !== null) {
                                    $array[$key][$k] = $value;
                                }
                            }
                        }
                    }

                    if ($shareholder->shareholder_type === Person::class) {
                        $array[$key]['type'] = 'FL';

                        foreach ($this->map as $k => $item) {
                            if (isset($unit->{$item})) {
                                $value = $this->cast($k, $unit->{$item});
                                if ($value) {
                                    $array[$key][$k] = $value;
                                }
                            }
                        }
                    }

                    $array[$key]['share'] = $this->cast('share', $shareholder->share ?? null);
                }

                $this->data = array_merge($this->data, $array);
            }
        }
    }

    /**
     * @param string $key
     * @param mixed|null $data
     *
     * @return null|mixed
     */
    private function cast(string $key, mixed $data = null): mixed
    {
        if ($data) {
            $share = ['share'];

            if (in_array($key, $share, true)) {
                $data = $data instanceof Share ? $data->percentagePlain : $data;
            }
        }

        return $data;
    }
}
