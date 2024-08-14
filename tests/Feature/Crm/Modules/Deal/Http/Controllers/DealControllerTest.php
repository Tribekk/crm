<?php

namespace Tests\Feature\Crm\Modules\Deal\Http\Controllers;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class DealControllerTest extends TestCase
{
    use RefreshDatabase;
    use UserTrait;

    public function testStore()
    {
        $this->actingAsEmployee();

        /** @var CrmBoard $board */
        $board = CrmBoard::factory()->create();
        /** @var CrmCompany $company */
        $company = CrmCompany::factory()->create();

        $data = [
            'responsibleUserId' => $this->getUserId(),
            'boardId' => $board->id,
            'companyId' => $company->id,
            'title' => 'БГ на миллион',
            'sum' => rand(20_000, 100_000),
            'state' => $board->type->getStates()[0]->value,
        ];

        $response = $this->post(route('crm.deal.store'), $data);
        $response->assertJsonStructure(['data' => ['id']]);

        $this->assertDatabaseHas('crm_deals', ['board_id' => $board->id, 'sum' => $data['sum'], 'state' => $data['state']]);

        $response->assertStatus(200);
    }

    public function testList()
    {
        $this->actingAsEmployee();
        (new DealFactory())->create();

        $response = $this->get(route('crm.deals.list'));
        $response->assertSuccessful();
        $response->assertJsonStructure(['data' => [['id', 'title', 'sum', 'state', 'company', 'board', 'responsibleUser']]]);
    }

    public function testChangeState()
    {
        $this->actingAsEmployee();

        $factory = new DealFactory();
        $board = CrmBoard::factory()->create();

        /** @var CrmDeal $deal */
        $deal = $factory
            ->recycle(User::factory()->create())
            ->recycle($board)
            ->create();

        $newState = $board->type->getPlainStates($deal->state)[0];

        $data = [
            'boardId' => $deal->board->id,
            'state' => $newState,
        ];

        $response = $this->post(route('crm.deal.change-state', ['deal' => $deal->id]), $data);

        $deal->refresh();

        $this->assertEquals($newState, $deal->state);

        $response->assertStatus(200);
    }

    public function testDelete()
    {
        $this->actingAsEmployee();
        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $response = $this->delete(route('crm.deal.destroy', $deal->id));
        $response->assertSuccessful();

        $this->assertDatabaseMissing('crm_deals', ['id' => $deal->id]);
    }

    public function testShow()
    {
        $this->actingAsEmployee();
        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $response = $this->get(route('crm.deal.show', $deal->id));

        $response->assertJsonFragment(['id' => $deal->id]);
    }

    public function testGetPossibleResponsibleUsers()
    {
        $this->actingAsEmployee();

        $response = $this->get(route('crm.deals.possible-responsible-users'));

        $response->assertJsonStructure(['data' => [['id', 'fio', 'email']]]);
    }
}
