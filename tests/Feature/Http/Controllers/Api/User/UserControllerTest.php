<?php

namespace Tests\Feature\Http\Controllers\Api\User;

use App\Models\Department;
use Database\Factories\DepartmentFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class UserControllerTest extends TestCase
{
    use UserTrait;
    use RefreshDatabase;

    public function testAttachToDepartment()
    {
        $this->actingAsEmployee();

        /** @var Department $department */
        $department = (new DepartmentFactory())->create();

        $response = $this->post(route('user.department.update', ['user' => $this->getUserId()]), ['departmentId' => $department->id]);
        $response->assertSuccessful();

        $user = $this->getUser()->fresh();

        $this->assertEquals($user->department_id, $department->id);
    }
}
