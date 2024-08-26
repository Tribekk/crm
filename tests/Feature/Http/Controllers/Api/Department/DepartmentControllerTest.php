<?php

namespace Tests\Feature\Http\Controllers\Api\Department;

use App\Http\Controllers\Api\Department\DepartmentController;
use App\Models\Department;
use Database\Factories\DepartmentFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class DepartmentControllerTest extends TestCase
{
    use UserTrait, WithFaker;
    use RefreshDatabase;

    public function testIndex()
    {
        $this->actingAsEmployee();

        (new DepartmentFactory(3))->create();

        $response = $this->get(route('departments.index'));

        $list = $response->json('data');

        # 4, а не 3, тк с пользователем так же создается отдел
        $this->assertCount(4, $list);
        $response->assertJsonStructure(['data' => [['id', 'title']]]);
    }

    public function testCreate()
    {
        $this->actingAsEmployee();

        $response = $this->post(route('department.create'), ['title' => $this->faker->title]);

        $response->assertJsonStructure(['data' => ['id']]);
    }

    public function testUpdate()
    {
        $this->actingAsEmployee();

        /** @var Department $department */
        $department = (new DepartmentFactory())->create();

        $data = ['title' => $this->faker->company];

        $response = $this->patch(route('department.update', ['department' => $department->id]), $data);

        $this->assertNotEquals($response->json('data.title'), $department->title);
        $this->assertEquals($response->json('data.title'), $data['title']);

        $response->assertJsonStructure(['data' => ['id']]);
    }

    public function testDelete()
    {
        $this->actingAsEmployee();

        /** @var Department $department */
        $department = (new DepartmentFactory())->create();

        $response = $this->delete(route('department.delete', ['department' => $department->id]));
        $response->assertSuccessful();

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }
}
