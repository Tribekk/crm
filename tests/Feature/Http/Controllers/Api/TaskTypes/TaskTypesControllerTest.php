<?php

namespace Tests\Feature\Http\Controllers\Api\TaskTypes;

use App\Models\TaskType;
use Database\Factories\TaskTypeFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class TaskTypesControllerTest extends TestCase
{
    use UserTrait;
    use RefreshDatabase;
    use WithFaker;

    public function testIndex()
    {
        $this->actingAsEmployee();

        (new TaskTypeFactory(3))->create();

        $response = $this->get(route('task-types.index'));
        $response->assertSuccessful();
        $this->assertCount(3, $response->json('data'));
    }

    public function testCreate()
    {
        $this->actingAsEmployee();

        $data = ['title' => $this->faker->words(2, true)];
        $response = $this->post(route('task-type.create'), $data);
        $response->assertSuccessful();

        $this->assertDatabaseHas('task_types', $data);
    }

    public function testUpdate()
    {
        $this->actingAsEmployee();

        /** @var TaskType $taskType */
        $taskType = (new TaskTypeFactory())->create();
        $data = ['title' => $this->faker->words(2, true)];

        $response = $this->patch(route('task-type.update', ['taskType' => $taskType->id]), $data);
        $response->assertSuccessful();

        $this->assertDatabaseHas('task_types', $data);
        $this->assertDatabaseMissing('task_types', ['title' => $taskType->title]);
    }

    public function testDelete()
    {
        $this->actingAsEmployee();

        /** @var TaskType $taskType */
        $taskType = (new TaskTypeFactory())->create();

        $response = $this->delete(route('task-type.delete', ['taskType' => $taskType->id]));
        $response->assertSuccessful();

        $this->assertDatabaseMissing('task_types', ['id' => $taskType->id]);
    }
}
