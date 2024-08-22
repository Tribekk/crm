<?php

namespace Tests\Feature\Http\Controllers\Api\Tasks;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Models\CrmDeal;
use App\Enums\Tasks\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Database\Factories\TaskFactory;
use Database\Factories\TaskTypeFactory;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class TasksControllerTest extends TestCase
{
    use RefreshDatabase;
    use UserTrait;
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsEmployee();
    }

    public function testList()
    {
        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();
        (new TaskFactory(2))->custom($deal)->create();

        $response = $this->get(route('tasks.list'));
        $response->assertSuccessful();

        $response->assertJsonStructure(['data' => ['items' => [['title', 'status', 'responsibleUser' => ['fio']]]]]);
    }

    public function testListFilter()
    {
        /** @var CrmDeal $deal */
        $deal = (new DealFactory())->create();

        /** @var Task $task */
        $task = (new TaskFactory())->custom($deal)->create(['status' => TaskStatus::RETURNED]);

        $params = [
            'filter' => [
                'status' => TaskStatus::RETURNED->value,
                'responsibleFio' => $task->responsibleUser->fio,
                'plannedDate' => [
                    'to' => $task->planned_date->format('Y-m-d'),
                ],
                'text' => $task->message,
                'type' => $task->type_id,
            ]
        ];

        $query = http_build_query($params);
        $response = $this->get(route('tasks.list') . '?' . $query);
        $this->assertCount(1, $response->json('data.items'));

        $params = [
            'filter' => [
                'status' => TaskStatus::RETURNED->value,
                'responsibleFio' => $task->responsibleUser->fio,
                'plannedDate' => [
                    'to' => $task->planned_date->subDay()->format('Y-m-d'),
                ],
            ]
        ];

        $query = http_build_query($params);
        $response = $this->get(route('tasks.list') . '?' . $query);
        $this->assertCount(0, $response->json('data.items'));
    }

    public function testCurrentUserList()
    {
        /** @var User $randomUser */
        $randomUser = (new UserFactory())->create();

        (new TaskFactory())->recycle($randomUser)->create();
        $this->get(route('tasks.my-list'))->assertJsonCount(0, 'data.items');

        (new TaskFactory())->recycle($this->getUser())->create();
        $this->get(route('tasks.my-list'))->assertJsonCount(1, 'data.items');
    }

    public function testShow()
    {
        /** @var Task $task */
        $task = (new TaskFactory())->create();

        $response = $this->get(route('task.show', ['task' => $task->id]));
        $response->assertSuccessful();

        $this->assertEquals($task->id, $response->json('data.id'));
        $this->assertEquals($task->responsibleUser->id, $response->json('data.responsibleUser.id'));
    }

    public function testCreate()
    {
        $data = [
            'title' => $this->faker->words(2, true),
            'message' => $this->faker->sentence,
            'responsibleId' => (new UserFactory())->create()->id,
            'plannedDate' => now()->addHours(3),
            'typeId' => (new TaskTypeFactory())->create()->id,
        ];

        $response = $this->post(route('task.create'), $data);
        $response->assertSuccessful();

        $this->assertEquals($data['title'], $response->json('data.title'));
        $this->assertNotEmpty($response->json('data.author.id'));
    }
}
