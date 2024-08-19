<?php

namespace Tests\Feature\Crm\Modules\Deal\Http\Controllers;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealSourceType;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Dto\SaveDeal\Department;
use App\Models\Contact;
use App\Models\User;
use Database\Factories\ContactFactory;
use Database\Factories\DepartmentFactory;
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

        /** @var Department $department */
        $department = (new DepartmentFactory())->create();

        $data = [
            'title' => $this->faker->company,
            'exec_sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'credit_sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'budget_company' => $this->faker->randomFloat(200_000, 1_000_000),
            'budget_agent' => $this->faker->randomFloat(200_000, 1_000_000),
            'client_type' => DealClientType::NEW_CLIENT->value,
            'product_type' => DealProductType::FZ_44->value,
            'source_type' => DealSourceType::RECOMMENDATIONS->value,
            'state' => $board->type->getStates()[0]->value,
            'board' => [
                'id' => $board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => (string)rand(1000000000, 9999999999),
                    'ogrn' => (string)rand(1000000000000, 9999999999999),
                    'fullName' => $this->faker->company,
                    'contactPhone' => $this->faker->phoneNumber,
                    'contactEmail' => $this->faker->email,
                    'contactSite' => $this->faker->url,
                    'contacts' => [
                        [
                            'fio' => $this->faker->name,
                            'position' => $this->faker->jobTitle,
                            'phones' => [['value' => $this->faker->phoneNumber], ['value' => $this->faker->phoneNumber]],
                            'emails' => [['value' => $this->faker->email], ['value' => $this->faker->email]],
                        ],
                        [
                            'fio' => $this->faker->name,
                            'position' => $this->faker->jobTitle,
                            'phones' => [['value' => $this->faker->phoneNumber], ['value' => $this->faker->phoneNumber]],
                            'emails' => [['value' => $this->faker->email], ['value' => $this->faker->email]],
                        ],
                    ]
                ]
            ],
            'responsibleUser' => [
                'id' => $this->getUserId(),
            ],
            'manager' => [
                'id' => $this->getUserId(),
            ],
            'hasBeenInAnalytics' => true,
            'department' => [
                'id' => $department->id,
            ]
        ];

        $response = $this->post(route('crm.deal.store'), $data);
        $response->assertJsonStructure(['data' => ['id']]);
        $response->assertJsonFragment(['title' => $data['title']]);

        $this->assertDatabaseHas('crm_deals', ['board_id' => $board->id, 'exec_sum' => $data['exec_sum'], 'state' => $data['state'], 'client_type' => $data['client_type'], 'product_type' => $data['product_type']]);
        $this->assertDatabaseHas('contacts', ['fio' => $data['company']['entity']['contacts'][0]['fio']]);
        $this->assertDatabaseHas('crm_events', ['event' => 'deal-created']);

        $response->assertStatus(200);
    }

    public function testList()
    {
        $this->actingAsEmployee();
        (new DealFactory())->create();

        $response = $this->post(route('crm.deals.list'), ['filter' => []]);
        $response->assertSuccessful();
        $response->assertJsonStructure(['data' => ['items' => [['id', 'title', 'execSum', 'state', 'company', 'board', 'responsibleUser']]]]);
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

        /** @var Contact $contact */
        $contact = (new ContactFactory())->custom($deal->company->entity)->create();

        $response = $this->get(route('crm.deal.show', $deal->id));

        $response->assertJsonFragment(['id' => $deal->id]);
        $response->assertJsonFragment(['id' => $contact->id]);
    }

    public function testGetAssignableUsers()
    {
        $this->actingAsEmployee();

        $response = $this->get(route('crm.deals.assignable-users'));

        $response->assertJsonStructure(['data' => [['id', 'fio', 'email', 'department' => ['id']]]]);
    }

    public function testUpdateDeal()
    {
        $this->actingAsEmployee();

        $this->withoutExceptionHandling();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        /** @var \App\Models\Contact $contact */
        $contact = (new ContactFactory())->custom($deal->company->entity)->create();

        $data = [
            'title' => $this->faker->company,
            'exec_sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'credit_sum' => $this->faker->randomFloat(200_000, 1_000_000),
            'budget_company' => $this->faker->randomFloat(200_000, 1_000_000),
            'budget_agent' => $this->faker->randomFloat(200_000, 1_000_000),
            'client_type' => DealClientType::NEW_CLIENT->value,
            'product_type' => DealProductType::FZ_44->value,
            'source_type' => DealSourceType::RECOMMENDATIONS->value,
            'state' => $deal->board->type->getStates()[0]->value,
            'board' => [
                'id' => $deal->board->id,
            ],
            'company' => [
                'entity' => [
                    'inn' => (string)rand(1000000000, 9999999999),
                    'ogrn' => $deal->company->ogrn,
                    'fullName' => $this->faker->company,
                    'contactPhone' => $this->faker->phoneNumber,
                    'contactEmail' => $this->faker->email,
                    'contactSite' => $this->faker->url,
                    'contacts' => [
                        [
                            ...$contact->toArray(),
                            ...['fio' => $this->faker->lastName]
                        ]
                    ]
                ]
            ],
            'responsibleUser' => [
                'id' => $deal->responsibleUser->id,
            ]
        ];

        $response = $this->patch(route('crm.deal.update', ['deal' => $deal->id]), $data);
        $response->assertSuccessful();
        $this->assertDatabaseHas('crm_deals', ['exec_sum' => $data['exec_sum'], 'state' => $data['state'], 'client_type' => $data['client_type'], 'product_type' => $data['product_type']]);
        $this->assertDatabaseHas('crm_companies', ['inn' => $data['company']['entity']['inn']]);
        $this->assertDatabaseHas('crm_events', ['event' => 'deal-updated']);
        $this->assertDatabaseHas('contacts', ['fio' => $data['company']['entity']['contacts'][0]['fio']]);
        $this->assertDatabaseHas('contacts', ['id' => $contact->id, 'fio' => $contact->fio]);
    }

    public function testUpdateCompanyViaDealCreation()
    {
        $this->actingAsEmployee();

        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        $data = [
            'title' => $deal->title,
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
