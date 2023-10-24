<?php

namespace App\Service\Notes;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Models\ModelNote;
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
     * @param \App\Models\User $user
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
     * @param \App\Models\User $user
     * @param string           $subjectType
     * @param int              $subjectId
     *
     * @return null|\App\Models\ModelNote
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
     * @param \App\Models\User $user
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
     *
     * @param \App\Models\User $user
     * @param string           $subjectType
     * @param int              $subjectId
     *
     * @return \Illuminate\Database\Eloquent\Builder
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
}
