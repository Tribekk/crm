<?php

namespace Tests\Feature\Crm\Modules\Deal\Http\Controllers;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmDeal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class DealControllerTest extends TestCase
{
    use RefreshDatabase;
    use UserTrait;
    use WithFaker;

    public function testCreateDeal()
    {
        $this->actingAsEmployee();

        /** @var CrmBoard $board */
        $board = CrmBoard::factory()->create();

        $data = [
            'title' => $this->faker->company,
            'sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'state' => $board->type->getStates()[0]->value,
            'board' => [
                'id' => $board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => (string)rand(1000000000, 9999999999),
                    'ogrn' => (string)rand(1000000000000, 9999999999999),
                    'fullName' => $this->faker->company,
                ]
            ],
            'responsibleUser' => [
                'id' => $this->getUserId(),
            ]
        ];

        $response = $this->post(route('crm.deal.store'), $data);
        $response->assertJsonStructure(['data' => ['id']]);
        $response->assertJsonFragment(['title' => $data['title']]);

        $this->assertDatabaseHas('crm_deals', ['board_id' => $board->id, 'sum' => $data['sum'], 'state' => $data['state']]);
        $this->assertDatabaseHas('crm_events', ['event' => 'deal-created']);

        $response->assertStatus(200);
    }

    public function testList()
    {
        $this->actingAsEmployee();
        (new DealFactory())->create();

        $response = $this->post(route('crm.deals.list'), ['filter' => []]);
        $response->assertSuccessful();
        $response->assertJsonStructure(['data' => ['items' => [['id', 'title', 'sum', 'state', 'company', 'board', 'responsibleUser']]]]);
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

    public function testUpdateDeal()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $data = [
            'title' => $this->faker->company,
            'sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'state' => $deal->board->type->getStates()[0]->value,
            'board' => [
                'id' => $deal->board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => (string)rand(1000000000, 9999999999),
                    'ogrn' => $deal->company->ogrn,
                    'fullName' => $this->faker->company,
                ]
            ],
            'responsibleUser' => [
                'id' => $deal->responsibleUser->id,
            ]
        ];

        $this->patch(route('crm.deal.update', ['deal' => $deal->id]), $data);
        $this->assertDatabaseHas('crm_deals', ['id' => $deal->id, 'title' => $data['title'], 'sum' => $data['sum'], 'state' => $data['state']]);
        $this->assertDatabaseHas('crm_companies', ['inn' => $data['company']['entity']['inn']]);
        $this->assertDatabaseHas('crm_events', ['event' => 'deal-updated']);
    }

    public function testUpdateCompanyViaDealCreation()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $data = [
            'title' => $deal->title,
            'sum' => $deal->sum,
            'state' => $deal->state,
            'board' => [
                'id' => $deal->board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => $deal->company->inn,
                    'ogrn' => $deal->company->ogrn,
                    'fullName' => $this->faker->company,
                ]
            ],
            'responsibleUser' => [
                'id' => $deal->responsibleUser->id,
            ]
        ];

        $this->patch(route('crm.deal.update', ['deal' => $deal->id]), $data);
        $this->assertDatabaseHas('crm_events', ['event' => 'company-updated']);
    }

    public function testGetHistory()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $oldTitle = $deal->title;
        $newTitle = $this->faker->company;

        $data = [
            'title' => $newTitle,
            'sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'state' => $deal->board->type->getStates()[0]->value,
            'board' => [
                'id' => $deal->board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => (string)rand(1000000000, 9999999999),
                    'ogrn' => $deal->company->ogrn,
                    'fullName' => $this->faker->company,
                ]
            ],
            'responsibleUser' => [
                'id' => $deal->responsibleUser->id,
            ]
        ];

        $this->patch(route('crm.deal.update', ['deal' => $deal->id]), $data);

        $response = $this->get(route('crm.deal.history', ['deal' => $deal->id]));
        $response->assertSuccessful();
        $response->assertJsonFragment(['event' => 'deal-updated']);
        $response->assertJsonFragment(['title' => [$oldTitle, $newTitle]]);
    }

    public function testAddComment()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $data = ['message' => $this->faker->text];
        $response = $this->post(route('crm.deal.add-comment', ['deal' => $deal->id]), $data);
        $response->assertSuccessful();
    }

}
