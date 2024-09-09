<?php

namespace Tests\Feature\Http\Controllers\Api\Tasks;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Models\CrmDeal;
use App\Helpers\Yo;
use App\Models\User;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TasksService;
use ClassTransformer\Hydrator;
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
        $this->get(route('tasks.my.as-responsible'))->assertJsonCount(0, 'data.items');

        (new TaskFactory())->recycle($this->getUser())->create();
        $this->get(route('tasks.my.as-responsible'))->assertJsonCount(1, 'data.items');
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

    public function testStartFromAuthor()
    {
        /** @var User $responsibleUser */
        $responsibleUser = (new UserFactory())->create();

        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::NEW,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $responsibleUser->id,
            ]);

        $response = $this->post(route('task.start', ['task' => $task->id]));
        $response->assertForbidden();
    }

    public function testStart()
    {
        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::NEW,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $this->getUser()->id,
            ]);

        $response = $this->post(route('task.start', ['task' => $task->id]));
        $response->assertSuccessful();

        $this->assertEquals(TaskStatus::EXECUTING, $task->fresh()->status);

        /** @var TaskLog $taskLogRecord */
        $taskLogRecord = $task->logs()->first();
        $this->assertEquals(['old' => ['status' => TaskStatus::NEW->value], 'new' => ['status' => TaskStatus::EXECUTING->value]], $taskLogRecord->content);
    }

    public function testReturnFromAuthor()
    {
        /** @var User $responsibleUser */
        $responsibleUser = (new UserFactory())->create();

        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::EXECUTING,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $responsibleUser->id,
            ]);

        $response = $this->post(route('task.return', ['task' => $task->id]));
        $response->assertForbidden();
    }

    public function testReturnFrom()
    {
        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::EXECUTING,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $this->getUser()->id,
            ]);

        $response = $this->post(route('task.return', ['task' => $task->id]), ['message' => $this->faker->sentence, 'targetUserId' => $this->getUserId()]);
        $response->assertSuccessful();

        $this->assertEquals(TaskStatus::RETURNED, $task->fresh()->status);
    }

    public function testUnacceptableStatus()
    {
        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::PAUSED,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $this->getUser()->id,
            ]);

        $this->withoutExceptionHandling();
        $this->expectException(UnacceptableStatusException::class);
        $this->post(route('task.finish', ['task' => $task->id]), ['message' => $this->faker->sentence]);
        $this->assertEquals(TaskStatus::PAUSED, $task->fresh()->status);
    }

    public function testFinish()
    {
        /** @var Task $task */
        $task = (new TaskFactory())
            ->create([
                'status' => TaskStatus::EXECUTING,
                'author_id' => $this->getUser()->id,
                'responsible_id' => $this->getUser()->id,
            ]);

        $response = $this->post(route('task.finish', ['task' => $task->id]), ['message' => $this->faker->sentence]);
        $response->assertSuccessful();
        $this->assertEquals(TaskStatus::FINISHED, $task->fresh()->status);

        /** @var TaskLog $taskLogRecord */
        $taskLogRecord = $task->logs()->first();
        $this->assertEquals(['old' => ['status' => TaskStatus::EXECUTING->value], 'new' => ['status' => TaskStatus::FINISHED->value]], $taskLogRecord->content);
    }

    public function testHistory()
    {
        $data = [
            'title' => $this->faker->words(2, true),
            'message' => $this->faker->sentence,
            'responsibleId' => (new UserFactory())->create()->id,
            'plannedDate' => now()->addHours(3),
            'typeId' => (new TaskTypeFactory())->create()->id,
        ];

        $response = $this->post(route('task.create'), $data);
        $taskId = $response->json('data.id');

        $data = ['message' => $this->faker->sentence];
        $this->post(route('task.add-comment', ['task' => $taskId]), $data);

        $response = $this->get(route('task.history', ['task' => $taskId]));
        $response->assertSuccessful();
        $response->assertJsonFragment(['event' => 'comment']);
        $response->assertJsonFragment(['event' => 'log-record']);

        $this->assertCount(2, $response->json('data'));
    }

    public function testGetNonViewedTasks()
    {
        $data = [
            'title' => $this->faker->words(2, true),
            'message' => $this->faker->sentence,
            'responsibleId' => $this->getUserId(),
            'authorId' => (new UserFactory())->create()->id,
            'plannedDate' => now()->addHours(3),
            'typeId' => (new TaskTypeFactory())->create()->id,
        ];

        $dto = (new Hydrator())->create(CreateTaskDto::class, $data);
        Yo::make(TasksService::class)->createTask($dto);

        $response = $this->get(route('tasks.show.non-viewed'));
        $response->assertSuccessful();
        $this->assertCount(1, $response->json('data'));

    }
}
