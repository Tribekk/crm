<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helper\ArrayDotBasedConverter;
use App\Helper\FormatterHelper;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Models\TaskLunchLog;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class TaskRawResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = ArrayDotBasedConverter::convertItem($this->resource);

        if (array_key_exists('estimateInMinutes', $resource)) {
            $resource['estimateString'] = (new EstimateParser())->toString((int)$resource['estimateInMinutes'] * 60);
        }

        if (array_key_exists('userChain', $resource)) {
            $resource['userChain'] = json_decode($resource['userChain'], true);
            $resource['lastUserIdInChain'] = $resource['userChain'][count($resource['userChain']) - 1] ?? null;
        }

        if (array_key_exists('timeSpentInSeconds', $resource)) {
            $resource['timeSpentInSeconds'] = (int)$resource['timeSpentInSeconds'];
            $resource['timeSpentString'] = (new EstimateParser())->toString($resource['timeSpentInSeconds']);
            $resource['stopwatch'] = (new EstimateParser())->stopwatch($resource['timeSpentInSeconds']);
        }

        if (array_key_exists('pauseInSeconds', $resource)) {
            $resource['pauseInSeconds'] = (int)$resource['pauseInSeconds'];
        }

        if (array_key_exists('countedTimeSpentInSeconds', $resource)) {
            $resource['countedTimeSpentInSeconds'] = (int)$resource['countedTimeSpentInSeconds'];
            $resource['countedTimeSpentString'] = (new EstimateParser())->toString($resource['countedTimeSpentInSeconds']);
        }

        $resource['message'] = FormatterHelper::prepareHtmlText($resource['message'] ?? null);
        $resource['target'] = $this->getTarget($resource['target']);

        $resource['responsibleUser'] = $this->getResponsibleUser($resource['responsibleUser']);

        return $resource;
    }

    /**
     * @param array $target
     *
     * @return array
     */
    private function getTarget(array $target): array
    {
        if ($target['type'] === CrmDeal::class) {
            return array_merge($target, [
                'title' => CrmDeal::find($target['id'])->title ?? $target['id'],
                'type' => 'deal'
            ]);
        }
        if ($target['type'] === CrmCompany::class) {
            $entity = CrmCompany::select(['entities.short_name', 'entities.full_name'])
                ->join('entities', 'entities.id', '=', 'crm_companies.entity_id')
                ->find($target['id']);
            return array_merge($target, [
                'title' => $entity->short_name ?? $entity->full_name ?? $target['id'],
                'type' => 'company'
            ]);
        }
        if ($target['type'] === User::class) {
            return array_merge($target, [
                'title' => User::find($target['id'])->fio ?? $target['id']
            ]);
        }
        return array_merge($target, [
            'title' => $target['id']
        ]);
    }

    /**
     * @param $responsibleUser
     *
     * @return TaskLunchLog[]|array|bool[]|null[]
     */
    private function getResponsibleUser($responsibleUser): array
    {
        /** @var User $user */
        $user = User::find($responsibleUser['id']);
        if (!$user) {
            return $responsibleUser;
        }
        $lunch = $user->getLunchToday();
        return array_merge($responsibleUser, [
            'lunch' => $lunch,
            'restLunch' => ($lunch && !$lunch->finished_at)
                ? Config::get('work-process.lunch-duration') - $lunch->inSeconds()
                : null,
            'useTimer' => $user->hasPermissionTo('task.useTimer'),
        ]);
    }
}
