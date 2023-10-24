<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\Bid\ScoringFree\FreeScoring;
use App\Source\FreeData\EgrulItSoft\EgrulItSoftSource;
use App\Source\FreeData\Fedresurs\FedResursBankrotService;
use App\Source\FreeData\KadArbitr\KadArbitrService;
use App\Source\FreeData\ZakupkiGovWeb\ParserRnpCardPageService;
use App\Source\FreeData\ZakupkiGovWeb\ParserRnpService;
use App\Source\FreeData\ZakupkiGovWeb\ZakupkiHttpClient;
use App\Source\GIRBO\GIRBOFacade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Enums\BidStatusEnum;
use App\ActivityEvents\BidEvent;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;

class BidScoringController extends Controller
{
    public function score(Bid $bid)
    {
        $data['card'] = (new EgrulItSoftSource())->init($bid->principal->inn)->getInfo();
        if ($data['card']->okopf !== '1') {
            $data['financial'] = GIRBOFacade::init($bid->principal->inn)->getBalance(Carbon::now()->subYear()->year);
        } else {
            $data['financial'] = null;
        }

        $data['arbitr'] = (new KadArbitrService())->parse($bid->principal->inn);
        $data['rnp'] = (new ParserRnpService(new ParserRnpCardPageService(new ZakupkiHttpClient())))->parseByInn($bid->principal->inn);
        $data['bankrot'] = (new FedResursBankrotService())->parse($bid->principal->inn);
        $data['scoring'] = (new FreeScoring())->analyze($data);


        return $data;
    }

}
