<?php

namespace App\Service\Notes;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Models\ModelNote;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use App\Service\Notes\Dto\CreateNoteDto;
use Illuminate\Database\Eloquent\Builder;

/**
 * Сервис для работы с заметками(комментариями)
 */
class NoteService
{
    /**
     * Список заметок нужного типа, доступные пользователю
     *
     * @param User $user
     * @param string           $subjectType
     * @param int              $subjectId
     *
     * @return \Illuminate\Support\Collection
     */
    public function getNotes(User $user, string $subjectType, string $subjectId): Collection
    {
        return $this->prepareQuery($user, $subjectType, $subjectId)
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Последняя заметка нужного типа, доступная пользователю
     *
     * @param User $user
     * @param string $subjectType
     * @param string $subjectId
     *
     * @return null|ModelNote
     */
    public function getLastNote(User $user, string $subjectType, string $subjectId): ?ModelNote
    {
        return $this
            ->prepareQuery($user, $subjectType, $subjectId)
            ->orderByDesc('created_at')
            ->first();
    }

    /**
     * Количество заметок нужного типа, доступные пользователю
     *
     * @param User $user
     * @param string           $subjectType
     * @param int              $subjectId
     *
     * @return int
     */
    public function getNoteCount(User $user, string $subjectType, string $subjectId): int
    {
        return $this->prepareQuery($user, $subjectType, $subjectId)->count();
    }

    /**
     * Общая часть запроса
     * Для заявки
     *
     * @param User $user
     * @param string $subjectType
     * @param string $subjectId
     *
     * @return Builder
     */
    private function prepareQuery(User $user, string $subjectType, string $subjectId): Builder
    {
        return ModelNote::query()
            ->when($user->type !== UserTypeEnum::TYPE_EMPLOYEE, function (Builder $builder) use ($user) {
                $builder->where('user_id', $user->id);
            })
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId);
    }

    /**
     * Общая часть запроса
     * Для списка заявок
     *
     * @param User $user
     * @param string $subjectType
     * @param array $subjectIds
     * @return Builder
     */
    private function prepareQueryByBids(User $user, string $subjectType, array $subjectIds = []): Builder
    {
        return ModelNote::query()
            ->when($user->type !== UserTypeEnum::TYPE_EMPLOYEE, function (Builder $builder) use ($user) {
                $builder->where('user_id', $user->id);
            })
            ->where('subject_type', $subjectType)
            ->whereIn('subject_id', $subjectIds);
    }

    /**
     * Создание заметки
     *
     * @param \App\Service\Notes\Dto\CreateNoteDto $createNoteDto
     *
     * @return \App\Models\ModelNote
     */
    public function createNote(CreateNoteDto $createNoteDto): ModelNote
    {
        $note = new ModelNote();
        $note->subject_type = $createNoteDto->subjectType;
        $note->subject_id = $createNoteDto->subjectId;
        $note->user_id = $createNoteDto->userId;
        $note->note = $createNoteDto->message;
        $note->save();

        return $note;
    }

    /**
     * Доступные комментарии для списка заявок
     *
     * @param User $user
     * @param string $subjectType
     * @param array $subjectIds
     * @return Collection
     */
    public function getNotesByBids(User $user, string $subjectType, array $subjectIds = []): Collection
    {
        return $this
            ->prepareQueryByBids($user, $subjectType, $subjectIds)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('subject_id')
            ->map(function ($bidNotes) {
                return [
                    'last' => collect($bidNotes)->first(),
                    'count' => count($bidNotes),
                ];
            });
    }
}
