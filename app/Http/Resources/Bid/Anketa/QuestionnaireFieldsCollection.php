<?php

namespace App\Http\Resources\Bid\Anketa;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\ResourceCollection;

class QuestionnaireFieldsCollection extends ResourceCollection
{

    /**
     * @var AnketaFieldsService
     */
    private AnketaFieldsService $anketaFieldsService;

    /**
     * @param $resource
     * @param Bid $bid
     */
    public function __construct($resource, private Bid $bid)
    {
        parent::__construct($resource);

        $this->anketaFieldsService = new AnketaFieldsService();
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $fields = $this->anketaFieldsService->getQuestionnaireFields($this->bid);

        $result = [];

        $dotted = Arr::dot($fields->toArray());
        foreach (array_keys($dotted) as $key) {
            $keyString = Str::of($key);
            if (!$keyString->contains('.included')) {
                continue;
            }
            $path = (string)$keyString->beforeLast('.included');
            $bankSlugs = Arr::get($fields, $path . '.bankSlugs');
            $bankSlugs = empty($bankSlugs) ? [$this->bid->bank_slug] : $bankSlugs;
            Arr::set($result, $path, ['included' => true, 'bankSlugs' => $bankSlugs]);
        }

        // todo для ИП учредители не должны приходить В ПРИНЦИПЕ
        if ($this->bid->principal->isIp() && isset($result['bid']['principal']['shareholders'])) {
            unset($result['bid']['principal']['shareholders']);
        }

        return $result;
    }
}
