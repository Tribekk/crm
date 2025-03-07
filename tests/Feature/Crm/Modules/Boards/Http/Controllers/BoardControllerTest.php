<?php

namespace Tests\Feature\Crm\Modules\Boards\Http\Controllers;

use App\Modules\Crm\Database\Factories\BoardFactory;
use App\Modules\Crm\Database\Factories\DealFactory;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class BoardControllerTest extends TestCase
{
    use RefreshDatabase;
    use UserTrait;

    public function testList()
    {
        $this->actingAsEmployee();

        (new BoardFactory())->create();

        $response = $this->get(route('crm.boards.list'));

        $response->assertJsonStructure(['data' => [['id', 'title']]]);
    }

    public function testShow()
    {
        $this->actingAsEmployee();

        /** @var CrmBoard $board */
        $board = (new BoardFactory())->create();

        $response = $this->get(route('crm.board.show', ['board' => $board->id]));
        $response->assertJsonStructure(['data' => ['id', 'title', 'type']]);
    }

    public function testGetDeals()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $response = $this->get(route('crm.board.deals', ['board' => $deal->board_id]));

        $response->assertJsonStructure(['data' => [['id', 'title', 'execSum', 'state', 'company', 'responsibleUser']]]);
    }

    public function testGetVerbose()
    {
        $this->actingAsEmployee();

        (new BoardFactory())->create();

        $response = $this->get(route('crm.boards.list-verbose'));

        $response->assertJsonStructure(['data' => [['id', 'title', 'type', 'states']]]);
    }
}
