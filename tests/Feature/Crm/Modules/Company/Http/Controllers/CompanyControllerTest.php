<?php

namespace Tests\Feature\Crm\Modules\Company\Http\Controllers;

use App\Modules\Crm\Database\Factories\CompanyFactory;
use App\Modules\Crm\Database\Factories\EntityFactory;
use App\Modules\Crm\Models\CrmCompany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\UserTrait;

class CompanyControllerTest extends TestCase
{
    use RefreshDatabase;
    use UserTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsEmployee();
    }

    public function testCreateCompany()
    {
        $response = $this->post(route('crm.company.store'), ['inn' => '3329000602', 'ogrn' => '0106051071302', 'fullName' => 'ООО Рога и Копыта', 'comments' => ['привет']]);
        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => ['id']]);

        $this->assertDatabaseHas('entities', ['inn' => '3329000602', 'ogrn' => '0106051071302']);
        $this->assertDatabaseHas('crm_companies', ['inn' => '3329000602', 'ogrn' => '0106051071302']);
        $this->assertDatabaseHas('crm_events', ['event' => 'company-created']);
    }

    public function testList()
    {
        $factory = new CompanyFactory();
        $factory->create();

        $response = $this->get(route('crm.companies.list'));
        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => [['id', 'entity' => ['id', 'inn', 'ogrn', 'fullName']]]]);
    }

    public function testDelete()
    {
        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->create();

        $response = $this->delete(route('crm.company.destroy', $company->id));
        $response->assertSuccessful();

        $this->assertDatabaseMissing('crm_companies', ['id' => $company->id]);
    }

    public function testSearchByName()
    {
        $entity = (new EntityFactory())->create(['full_name' => 'ООО Рога и копыта']);

        /** @var CrmCompany $company */
        $company = (new CompanyFactory())->recycle($entity)->create();

        $url = route('crm.companies.search') . '?name=рога';

        $response = $this->get($url);
        $response->assertSuccessful();
    }
}
