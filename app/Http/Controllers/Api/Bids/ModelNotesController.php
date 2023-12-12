<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Http\Requests\Bid\Note\CreateNoteRequest;
use App\Http\Requests\Bid\Note\GetByBidsRequest;
use App\Http\Resources\Note\NoteResource;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Models\ModelNote;
use App\Models\SellingTask;
use App\Service\Notes\Dto\CreateNoteDto;
use App\Service\Notes\NoteService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ModelNotesController extends Controller
{
    /**
     * Получить доступный список комментариев для пользователя
     *
     * @param Bid $bid
     * @param Request $request
     * @param NoteService $noteService
     *
     * @return JsonResponse
     */
    public function index(Bid $bid, Request $request, NoteService $noteService): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $type = ModelNote::NOTE_TYPES[$request->input('subjectType')];

        $comments = $noteService->getNotes($user, $type, $request->input('subjectId'));

        return ApiResponse::success(NoteResource::collection($comments));
    }

    /**
     * Получить последний комментарий к заявке
     *
     * @param Bid $bid
     * @param Request $request
     * @param NoteService $noteService
     *
     * @return JsonResponse
     */
    public function getLastComment(Bid $bid, Request $request, NoteService $noteService): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $type = ModelNote::NOTE_TYPES[$request->input('subjectType')];

        $comment = $noteService->getLastNote($user, $type, $request->input('subjectId'));

        return $comment
            ? ApiResponse::success(new NoteResource($comment))
            : ApiResponse::success();
    }

    /**
     * Получить количество комментариев
     *
     * @param Bid $bid
     * @param Request $request
     * @param NoteService $noteService
     *
     * @return JsonResponse
     */
    public function getCount(Bid $bid, Request $request, NoteService $noteService): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $type = ModelNote::NOTE_TYPES[$request->input('subjectType')];

        $count = $noteService->getNoteCount($user, $type, $request->input('subjectId'));

        return ApiResponse::success(['count' => $count]);
    }

    /**
     * Создание комментария
     *
     * @param Bid $bid
     * @param CreateNoteRequest $request
     * @param NoteService $noteService
     *
     * @return JsonResponse
     */
    public function create(Bid $bid, CreateNoteRequest $request, NoteService $noteService): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $type = ModelNote::NOTE_TYPES[$request->input('subjectType')];

        $dto = new CreateNoteDto();
        $dto->userId = $user->id;
        $dto->message = $request->input('message');
        $dto->subjectId = $request->input('subjectId');
        $dto->subjectType = $type;

        $note = $noteService->createNote($dto);

        if ($type === SellingTask::class) {
            /** @var SellingTask|null $sellingTask */
            $sellingTask = SellingTask::query()->find($request->input('subjectId'));
            /*if ($sellingTask) {
                NewCommentTaskTgTemplate::handle($sellingTask, $note);
            }*/
        }

        return ApiResponse::success(new NoteResource($note));
    }

    /**
     * Получить информацию о комментариях к списку заявок
     * - последний комментарий
     * - количество комментариев
     *
     * @param GetByBidsRequest $request
     * @param NoteService $noteService
     *
     * @return JsonResponse
     */
    public function getByBids(GetByBidsRequest $request, NoteService $noteService): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $type = ModelNote::NOTE_TYPES[$request->input('subjectType')];
        $comments = $noteService->getNotesByBids($user, $type, $request->input('subjectIds'));
        return ApiResponse::success($comments);
    }
}
