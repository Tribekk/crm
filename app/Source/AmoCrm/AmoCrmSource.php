<?php

declare(strict_types=1);

namespace App\Source\AmoCrm;

use App\Models\Setting;
use App\Source\AmoCrm\Dto\CreateCompanyDto;
use App\Source\AmoCrm\Dto\CreateContactDto;
use App\Source\AmoCrm\Dto\CreateLeadDto;
use App\Source\AmoCrm\Dto\CreateNoteDto;
use App\Source\AmoCrm\Dto\CreateTaskDto;
use App\Source\Telegram\TelegramSource;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class AmoCrmSource
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AmoCrmSource
{

    /** @var string|null Домен для подключения к АМО CRM */
    private ?string $domain;

    /** @var string|null Долгосрочный ключ */
    private ?string $token;

    private ?string $telegramChatId = null;
    private const MAX_REQUEST_RATE = 1;

    private const PROXY = [
//        'http://user185452:uvcoag@188.64.140.228:2683',
//        'http://user185452:uvcoag@31.222.243.57:2683',
//        'http://user185452:uvcoag@188.95.71.74:2683',
//        'http://user185452:uvcoag@185.202.106.179:2683',
//        'http://user185452:uvcoag@195.18.26.27:2683',
//        'http://user185452:uvcoag@193.3.18.36:2683',
//        'http://user185452:uvcoag@188.64.140.41:2683',
//        'http://user185452:uvcoag@185.202.106.33:2683',
//        'http://user185452:uvcoag@193.56.185.251:2683',
//        'http://user185452:uvcoag@193.56.185.193:2683',
//        'http://user185452:uvcoag@185.202.106.60:2683',
//        'http://user185452:uvcoag@2.59.48.135:2683',
//        'http://user185452:uvcoag@193.56.185.244:2683',
//        'http://user185452:uvcoag@31.222.243.104:2683',
//        'http://user185452:uvcoag@85.235.81.192:2683',
//        'http://user185452:uvcoag@192.109.97.87:2683',
//        'http://user185452:uvcoag@91.241.180.135:2683',
//        'http://user185452:uvcoag@2.59.48.219:2683',
//        'http://user185452:uvcoag@185.202.106.109:2683',
//        'http://user185452:uvcoag@185.202.106.229:2683',
        'http://user273233:g0ao1m@212.115.48.181:1554',
        'http://user273233:g0ao1m@213.166.95.186:1554',
        'http://user273233:g0ao1m@85.8.187.190:1554',
        'http://user273233:g0ao1m@45.11.22.26:1554',
        'http://user273233:g0ao1m@45.89.71.57:1554',
    ];

    public function __construct()
    {
        $this->domain = Setting::getSetting('AMO_CRM_URL');
        $this->token = Setting::getSetting('AMO_CRM_TOKEN');
        $this->telegramChatId = env('ADMIN_TG_ID', null);
    }

    /**
     * Получить лиды
     *
     * @param array|null $query
     *
     * @return mixed
     */
    public function getLeads(?array $query = []): mixed
    {
        return $this->sendGetRequests(
            '/api/v4/leads',
            $query
        );
    }

    /**
     * Получить воронку
     *
     * @param int $pipelineId
     *
     * @return mixed
     */
    public function getPipeline(int $pipelineId): mixed
    {
        return $this->sendGetRequests(
            "/api/v4/leads/pipelines/{$pipelineId}"
        );
    }

    /**
     * Получить лид по ИД
     *
     * @param $id
     *
     * @return mixed
     */
    public function getLeadById($id): mixed
    {
        return $this->sendGetRequests(
            "/api/v4/leads/{$id}?with=contacts"
        );
    }

    /**
     * Создать лид
     *
     * @param CreateLeadDto $lead
     *
     * @return mixed
     */
    public function addLead(CreateLeadDto $lead): mixed
    {
        return $this->sendPostRequests(
            '/api/v4/leads',
            [
                [
                    'name' => $lead->name,
                    'responsible_user_id' => $lead->responsible_user_id,
                    'price' => $lead->price,
                    'status_id' => $lead->status_id,
                    'pipeline_id' => $lead->pipeline_id,
                    '_embedded' => $lead->embedded,
                    'custom_fields_values' => $lead->custom_fields_values,
                ]
            ],
        );
    }

    /**
     * @param int $leadId
     * @param int $userId
     *
     * @return mixed
     */
    public function updateLeadUserId(int $leadId, int $userId): mixed
    {
        return $this->sendPatchRequests(
            "/api/v4/leads",
            [[
                'id' => $leadId,
                'responsible_user_id' => $userId
            ]]
        );
    }

    /**
     * Отправить PATCH-запрос
     *
     * @param string     $url
     * @param array|null $query
     * @param bool       $withBearer
     *
     * @return mixed|null
     */
    protected function sendPatchRequests(string $url, ?array $query = null, bool $withBearer = true): mixed
    {
        $client = new Client();

        $data = [];
        if ($withBearer) {
            $data['headers'] = [
                'Authorization' => 'Bearer ' . $this->token,
            ];
        }
        if (!empty($query)) {
            $data['json'] = $query;
        }

        try {
            $response = $client->patch($this->domain . $url, $data)->getBody()->getContents();
            return empty($response) ? null : json_decode($response);
        } catch (RequestException|Throwable $exception) {
            return null;
        }
    }

    /**
     * Получить ИД тега
     *
     * @param string $name
     *
     * @return int|null
     */
    public function getLeadTagId(string $name): ?int
    {
        $tags = $this->getLeadsTags();
        $tag = collect($tags->_embedded->tags ?? [])->first(fn($item) => $item->name === $name);
        return $tag->id ?? null;
    }

    /**
     * Получить теги
     *
     * @return mixed
     */
    public function getLeadsTags(): mixed
    {
        return $this->sendGetRequests(
            '/api/v4/leads/tags'
        );
    }

    /**
     * Создать тег для лида
     *
     * @param string $name
     *
     * @return ?int
     */
    public function createLeadTagId(string $name): ?int
    {
        $response = $this->sendPostRequests(
            '/api/v4/leads/tags', [[
                'name' => $name
            ]]
        );
        if (empty($response)) {
            return null;
        }
        return $response->{'_embedded'}->tags[0]->id ?? null;
    }

    /**
     * @param string $type
     * @param int    $entityId
     *
     * @return mixed
     */
    public function getNotes(string $type, int $entityId, ?string $noteType = null): mixed
    {
        $query = [
            'filter' => [
                'entity_id' => $entityId,
            ],
        ];
        if (!empty($noteType)) {
            $query['filter']['note_type'] = $noteType;
        }
        $response = $this->sendGetRequests("/api/v4/{$type}/notes", $query);
        return $response->_embedded->notes ?? [];
    }

    /**
     * @param CreateNoteDto $createLeadNoteDto
     *
     * @return mixed
     */
    public function addNote(CreateNoteDto $createLeadNoteDto): mixed
    {
        return $this->sendPostRequests(
            "/api/v4/{$createLeadNoteDto->entity_type}/{$createLeadNoteDto->entity_id}/notes",
            [
                [
                    'id' => $createLeadNoteDto->entity_id,
                    'note_type' => $createLeadNoteDto->note_type,
                    'params' => $createLeadNoteDto->params,
                    'responsible_user_id' => $createLeadNoteDto->responsible_user_id
                ]
            ]
        );
    }

    /**
     * @param array $leads
     *
     * @return mixed
     */
    public function addLeads(array $leads): mixed
    {
        $data = [];
        foreach ($leads as $lead) {
            $item = [];
            $data[] = [
                'name' => $lead->name,
                'price' => $lead->price,
                'status_id' => $lead->status_id,
                'pipeline_id' => $lead->pipeline_id,
                'created_by' => $lead->created_by,
                'updated_by' => $lead->updated_by,
                'closed_at' => $lead->closed_at,
                'created_at' => $lead->created_at,
                'updated_at' => $lead->updated_at,
                'loss_reason_id' => $lead->loss_reason_id,
                'responsible_user_id' => $lead->responsible_user_id,
                '_embedded' => $lead->embedded,
                'custom_fields_values' => $lead->custom_fields_values,
            ];
            $data[] = $item;
        }
        return $this->sendPostRequests(
            '/api/v4/leads',
            $data
        );
    }

    /**
     * @param CreateCompanyDto $company
     *
     * @return mixed
     */
    public function addCompany(CreateCompanyDto $company): mixed
    {
        $data = [[
            'name' => $company->name,
            '_embedded' => $company->embedded,
            'responsible_user_id' => $company->responsible_user_id,
            'custom_fields_values' => $company->custom_fields_values,
        ]];
        return $this->sendPostRequests(
            '/api/v4/companies',
            $data
        );
    }

    /**
     * @param int $companyId
     * @param int $userId
     *
     * @return mixed
     */
    public function updateCompanyUserId(int $companyId, int $userId): mixed
    {
        return $this->sendPatchRequests(
            "/api/v4/companies/{$companyId}",
            [
                'responsible_user_id' => $userId
            ]
        );
    }

    /**
     * Получить задачу
     *
     * @param int $id
     *
     * @return mixed
     */
    public function getTask(int $id): mixed
    {
        return $this->sendGetRequests(
            "/api/v4/tasks/$id"
        );
    }

    /**
     * Получить задачи
     *
     * @param array|null $query
     *
     * @return mixed
     */
    public function getTasks(?array $query = []): mixed
    {
        return $this->sendGetRequests(
            '/api/v4/tasks',
            $query
        );
    }

    /**
     * @param int $companyId
     *
     * @return array
     */
    public function getTasksByCompany(int $companyId): array
    {
        $tasks = $this->sendGetRequests(
            "/api/v4/tasks",
            [
                'filter' => [
                    'entity_type' => 'companies',
                    'entity_id' => $companyId,
                ],
            ]
        );
        return empty($tasks) ? [] : $tasks->_embedded->tasks ?? [];
    }

    /**
     * @param int $leadId
     *
     * @return array
     */
    public function getTasksByLead(int $leadId): array
    {
        $tasks = $this->sendGetRequests(
            "/api/v4/tasks",
            [
                'filter' => [
                    'entity_type' => 'leads',
                    'entity_id' => $leadId,
                ],
            ]
        );
        return empty($tasks) ? [] : $tasks->_embedded->tasks ?? [];
    }

    /**
     * @param CreateTaskDto $task
     * @param int           $defaultResponsibleUserId
     *
     * @return ?int
     */
    public function createTask(CreateTaskDto $task, int $defaultResponsibleUserId): ?int
    {
        $data = [];
        $data[] = [
            'text' => $task->text,
            // ID пользователя, ответственного за задачу
            'responsible_user_id' => $defaultResponsibleUserId,
            // ID сущности, к которой привязана задача
            'entity_id' => $task->entity_id,
            'entity_type' => $task->entity_type,
            'complete_till' => $task->complete_till,
        ];
        $response = $this->sendPostRequests(
            '/api/v4/tasks',
            $data
        );
        if (empty($response)) {
            return null;
        }

        $taskId = $response->{'_embedded'}->tasks[0]->id ?? null;
        if (empty($taskId)) {
            return null;
        }

        $this->updateResponsibleUserByTask($taskId, $task->responsible_user_id);

        return $taskId;
    }

    /**
     * Изменить ответственного по задаче
     *
     * @param string|int $taskId
     * @param string|int $responsibleUserId
     *
     * @return mixed|null
     */
    public function updateResponsibleUserByTask(string|int $taskId, string|int $responsibleUserId): mixed
    {
        return $this->sendPatchRequests(
            '/api/v4/tasks/' . $taskId, [
                'responsible_user_id' => $responsibleUserId
            ]
        );
    }

    /**
     * @param int $id
     *
     * @return mixed
     */
    public function getCompanyById(int $id): mixed
    {
        return $this->sendGetRequests("/api/v4/companies/{$id}?with=contacts");
    }

    /**
     * @param array $filter
     *
     * @return Collection
     */
    public function getFilterEvents(array $filter): Collection
    {
        $result = new Collection();
        $page = 1;
        while (true) {
            $response = $this->sendGetRequests(
                '/api/v4/events',
                [
                    'filter' => $filter,
                    'limit' => 100,
                    'page' => $page,
                ]
            );
            if (empty($response)) {
                return new Collection();
            }
            foreach (($response->_embedded->events ?? []) as $event) {
                $result->push($event);
            }
            if (count(($response->_embedded->events ?? [])) < 100) {
                break;
            }
            $page += 1;
        }
        return $result;
    }

    /**
     * @param string $inn
     *
     * @return mixed
     */
    public function getCompany(string $inn): mixed
    {
        $response = $this->sendGetRequests(
            '/api/v4/companies',
            [
                'query' => $inn,
            ]
        );
        if (empty($response)) {
            return null;
        }
        try {
            $companies = $response->{'_embedded'}->companies;
            if (empty($companies)) {
                return null;
            }
            foreach ($companies as $company) {
                foreach (($company->custom_fields_values ?? []) as $custom_fields_value) {
                    if ($custom_fields_value->field_name == 'ИНН компании' || $custom_fields_value->field_name == 'ИНН') {
                        foreach ($custom_fields_value->values as $value) {
                            if ($value->value === $inn) {
                                return $company;
                            }
                        }
                    }
                }
            }
        } catch (Throwable $exception) {
            Log::error("Разбор запроса AMO CRM произошел с ошибкой: " . $exception->getMessage() . PHP_EOL, [
                'response' => $response,
                'exception' => $exception,
            ]);
        }

        return null;
    }

    public function getUser(int $id): mixed
    {
        return $this->sendGetRequests("/api/v4/users/{$id}");
    }

    /**
     * Список групп пользователей
     *
     * @return Collection
     */
    public function getUserGroups(): Collection
    {
        $cache = Cache::get('amo_crm_source_user_groups');
        if ($cache) {
            return $cache;
        }
        $users = $this->getUsers();
        $groups = $users->pluck('groups')->collapse()->unique()->values();
        Cache::set('amo_crm_source_user_groups', $groups, 60 * 60);
        return $groups;
    }

    /**
     * Получить пользователей, входящих в группы
     *
     * @param array $groups
     *
     * @return Collection
     */
    public function getUsers(array $groups = []): Collection
    {
        $response = $this->sendGetRequests(
            '/api/v4/users',
            [
                'limit' => 250,
                'with' => 'group',
            ]
        );

        try {
            return collect($response->{'_embedded'}->users ?? [])
                ->filter(function ($user) {
                    return ($user->rights->is_active ?? false);
                })
                ->filter(function ($user) use ($groups) {
                    return empty($groups) || in_array($user->rights->group_id, $groups);
                })
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'groups' => collect($user->_embedded->groups)
                            ->map(function ($group) {
                                return [
                                    'id' => $group->id,
                                    'name' => $group->name
                                ];
                            })
                    ];
                });
        } catch (Throwable $exception) {
            Log::error("Разбор запроса AMO CRM произошел с ошибкой: " . $exception->getMessage() . PHP_EOL, ['response' => $response,
                'exception' => $exception,]);
        }

        return new Collection();
    }

    /**
     * @param string $event
     * @param int    $userId
     * @param int    $from
     * @param int    $to
     *
     * @return Collection|null
     */
    public function getEvents(string $event, int $userId, int $from, int $to): Collection|null
    {
        $events = new Collection();
        $page = 1;
        do {
            try {
                $response = $this->sendGetRequests(
                    '/api/v4/events',
                    [
                        'limit' => 100,
                        'page' => $page,
                        'filter' => [
                            'type' => $event,
                            'created_by' => $userId,
                            'created_at' => [
                                'from' => $from,
                                'to' => $to,
                            ],
                        ],
                    ]
                );
                if ($response === null) {
                    return $events;
                }
                $events = $events->merge($response->{'_embedded'}->events);
                if (!isset($response->{'_links'}->next)) {
                    return $events;
                }
                $page++;
            } catch (Throwable $exception) {
                Log::error("Разбор запроса AMO CRM произошел с ошибкой: " . $exception->getMessage() . PHP_EOL, [
                    'exception' => $exception,
                ]);
                return null;
            }
        } while (true);
    }

    /**
     * @param int $id
     *
     * @return mixed
     */
    public function getContact(int $id): mixed
    {
        return $this->sendGetRequests("/api/v4/contacts/{$id}");
    }

    /**
     * @param CreateContactDto $contact
     *
     * @return mixed
     */
    public function addContact(CreateContactDto $contact): mixed
    {
        $response = $this->sendPostRequests('/api/v4/contacts', [[
            'name' => $contact->name,
            'custom_fields_values' => $contact->custom_fields_values
        ]]);
        $id = $response->_embedded->contacts[0]->id ?? null;
        if (empty($id) || empty($contact->responsible_user_id)) {
            return $id;
        }
        $this->sendPatchRequests('/api/v4/contacts', [[
            'id' => $id,
            'responsible_user_id' => $contact->responsible_user_id
        ]]);
        return $id;
    }

    /**
     * Отправить GET-запрос
     *
     * @param string     $url
     * @param array|null $query
     * @param bool       $withBearer
     *
     * @return mixed|null
     */
    protected
    function sendGetRequests(string $url, ?array $query = null, bool $withBearer = true): mixed
    {
        $client = new Client();
        $data = $this->getDefaultData('GET', $query, $withBearer);
        try {
            $this->checkLastRequest();
            $response = $client->get($this->domain . $url, $data)->getBody()->getContents();
            return empty($response) ? null : json_decode($response);
        } catch (RequestException|Throwable $exception) {
            $this->fail($exception, $this->domain . $url, $query);
            return null;
        }
    }

    /**
     * Отправить POST-запрос
     *
     * @param string     $url
     * @param array|null $query
     * @param bool       $withBearer
     *
     * @return mixed|null
     */
    protected function sendPostRequests(string $url, ?array $query = null, bool $withBearer = true): mixed
    {
        $client = new Client();
        $data = $this->getDefaultData('POST', $query, $withBearer);
        try {
            $this->checkLastRequest();
            $response = $client->post($this->domain . $url, $data)->getBody()->getContents();
            return empty($response) ? null : json_decode($response);
        } catch (RequestException|Throwable $exception) {
            $this->fail($exception, $this->domain . $url, $query);
            return null;
        }
    }

    /**
     * @param string     $method
     * @param array|null $query
     * @param bool       $withBearer
     *
     * @return array
     */
    private function getDefaultData(string $method, ?array $query = null, bool $withBearer = true): array
    {
        $data = ['proxy' => $this->getProxy()];
        if ($withBearer) {
            $data['headers'] = [
                'Authorization' => 'Bearer ' . $this->token,
            ];
        }
        if (!empty($query)) {
            $data[($method === 'POST' ? 'json' : 'query')] = $query;
        }
        return $data;
    }

    /**
     * @return string
     */
    private function getProxy(): string
    {
        return self::PROXY[rand(0, count(self::PROXY) - 1)];
    }

    /**
     * @return void
     */
    private function checkLastRequest(): void
    {
        $lastRequestDateTime = Cache::get('AMO_LAST_REQUEST');
        if (!empty($lastRequestDateTime) && ($lastRequestDateTime->diffInSeconds(Carbon::now()) < self::MAX_REQUEST_RATE)) {
            sleep(self::MAX_REQUEST_RATE);
        }
        Cache::put('AMO_LAST_REQUEST', Carbon::now());
    }

    /**
     * Обработать ошибку обращения в АМО
     *
     * @param RequestException|Throwable $exception
     * @param string                     $url
     * @param array|null                 $query
     *
     * @return void
     */
    private function fail(RequestException|Throwable $exception, string $url, array|null $query): void
    {
        $data = ['url' => $url, 'query' => $query];
        if ($exception instanceof RequestException) {
            $response = $exception->getResponse();
            if (!$response) {
                $data['content'] = $exception->getMessage();
                if ($this->telegramChatId) {
                    TelegramSource::send(
                        $this->telegramChatId,
                        "AMO CRM [$url]: " . $exception->getMessage()
                    );
                    Log::error("Запрос в AMO CRM произошел с ошибкой: " . $exception->getMessage() . PHP_EOL, $data);
                }
                return;
            }
            $data['content'] = $exception->getResponse()->getBody()->getContents();
            if ($this->telegramChatId && $exception->getResponse()->getStatusCode() !== 404) {
                TelegramSource::send(
                    $this->telegramChatId,
                    "AMO CRM [$url]: " . $exception->getResponse()->getStatusCode()
                );
                Log::error("Запрос в AMO CRM произошел с ошибкой: " . $exception->getResponse()->getStatusCode() . PHP_EOL, $data);
                Log::error($exception->getMessage() . PHP_EOL);
            }
        } else {
            Log::error("Запрос в AMO CRM произошел с ошибкой: " . $exception->getMessage() . PHP_EOL, $data);
        }
    }
}
