<?php

namespace Modules\Secure\Commands;

use App\Enums\AgentStatusEnum;
use App\Enums\AgentSubUserAccessTypeEnum;
use App\Models\AdminUser;
use App\Models\AgentSubUser;
use App\Models\AgentUser;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Routing\Router;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Modules\Secure\Analyze\RouteScanner;
use Symfony\Component\Console\Attribute\AsCommand;
use Modules\Secure\Analyze\Report\Html\Reporter as HtmlReporter;
use function count;
use function mb_strlen;
use function str_starts_with;

#[AsCommand(name: 'test:secure-route')]
class RouteScannerCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'test:secure-route';
    
    
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Проверка безопасности всех енд-поинтов';
    
    private RouteScanner $scanner;
    
    /**
     * Create a new route command instance.
     *
     * @param \Illuminate\Routing\Router $router
     *
     * @return void
     */
    public function __construct(Router $router)
    {
        parent::__construct();
        $this->scanner = new RouteScanner($router);
        $this->createUsers();
    }
    
    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $startTime = microtime(true);
        
        $routes = $this->scanner
            ->scan()
            ->tests()
            ->arguments()
            ->http()
            ->get();
        
        $time = microtime(true) - $startTime;
        
        $this->alert($routes->count() . ' counts');
        $this->alert($time . ' sec');
        
        (new HtmlReporter(base_path()))->generate($routes);
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function createUsers()
    {
       
        $curator = User::create(
            [
                'fio' => 'Тестовый Куратор Куратович',
                'phone' => '79000000000',
                'email' => 'test-secure@admin.test',
                'type' => 'admin',
                'password' => Hash::make('q8V-SmS-jBQ-2FD'),
            ]
        );
        AdminUser::create(
            [
                'user_id' => $curator->id,
            ]
        );

        // Create agent
        $user = \App\Models\User::create(
            [
                'fio' => 'Тестовый Агент',
                'email' => 'test-secure@agent.test',
                'type' => 'agent',
                'password' => bcrypt('q8V-SmS-jBQ-2FD'),
            ]
        );
        $entity = Entity::create(
            [
                'inn' => '0000000000',
                'short_name' => 'ООО ТЕСТ',
                'full_name' => 'ООО ТЕСТ',
                'kpp' => '0000000000',
                'ogrn' => '0000000000000',
            ]
        );
        $agent = AgentUser::create(
            [
                'user_id' => $user->id,
                'entity_id' => $entity->id,
                'status' => AgentStatusEnum::ACTIVE(),
            ]
        );

        // Create sub agent
        $user = \App\Models\User::create(
            [
                'fio' => 'Тестовый Суб Агент',
                'email' => 'test-secure@subagent.test',
                'type' => 'sub_agent',
                'password' => bcrypt('q8V-SmS-jBQ-2FD'),
            ]
        );
        AgentSubUser::query()->create(
            [
                'agent_id' => $agent->id,
                'user_id' => $user->id,
                'access_type' => AgentSubUserAccessTypeEnum::ACCESS_OWN,
                'has_set_employee_to_bid' => false,
                'has_create_bid' => false,
                'has_reward_edit' => false,
                'type' => 'employee',
            ]
        );


    }
}
