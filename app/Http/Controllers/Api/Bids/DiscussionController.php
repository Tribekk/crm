<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\UserTypeEnum;
use App\Http\ApiResponse;
use App\Http\Requests\Bid\Discussion\DeleteDiscussionSigningMessageRequest;
use App\Http\Requests\Bid\Discussion\DownloadMessageFileRequest;
use App\Http\Requests\Bid\Discussion\GetByBidsRequest;
use App\Http\Requests\Bid\Discussion\PostMessageRequest;
use App\Http\Requests\Bid\Discussion\SaveDiscussionSignedDocumentsRequest;
use App\Http\Resources\Bid\Discussion\DiscussionMessageResource;
use App\Http\Resources\ChatMessages\ChatMessagesResourceCollection;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Service\Bid\Chat\ChatService;
use App\Service\Bid\Chat\DTO\CancelSigningDto;
use App\Service\Bid\Chat\DTO\CreateMessageDto;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DiscussionController extends Controller
{
    public function __construct(
        private ChatService $chatService
    )
    {
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getDiscussion(Bid $bid): JsonResponse
    {
        $data = $this->chatService->getDiscussion($bid);

        return ApiResponse::success(['discussion' => DiscussionMessageResource::collection($data)]);
    }

    /**
     * @param Bid                $bid
     * @param PostMessageRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function postMessage(Bid $bid, PostMessageRequest $request): JsonResponse
    {
        $data = (new Hydrator())->create(CreateMessageDto::class, [
            'userId' => $request->user()->id,
            'message' => $request->get('message'),
            'withSign' => $request->get('withSign'),
            'attachedFiles' => $request->get('attachedFiles'),
            'date' => now(),
        ]);
        $message = $this->chatService->postMessage($bid, $data);

        return ApiResponse::success(DiscussionMessageResource::make($message));
    }

    /**
     * Скачать файл
     *
     * @param Bid                        $bid
     * @param DownloadMessageFileRequest $request
     *
     * @return BinaryFileResponse
     * @throws Exception
     */
    public function downloadFile(
        Bid                        $bid,
        DownloadMessageFileRequest $request
    ): BinaryFileResponse
    {
        $content = $this->chatService->getDiscussionFileContent($request->storedName, $request->messageId);
        $disk = Storage::disk('local');
        $location = 'temp/' . $bid->id . '/' . $request->storedName;
        $disk->put($location, $content);

        return ApiResponse::download($disk->path($location), $request->originalName)->deleteFileAfterSend();
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getSigningInfo(Bid $bid): JsonResponse
    {
        $response = $this->chatService->getDiscussionSigningInfo($bid);

        return ApiResponse::success($response);
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getBase64Documents(Bid $bid): JsonResponse
    {
        $response = $this->chatService->getDiscussionBase64Documents($bid->external_id);

        return ApiResponse::success($response);
    }

    /**
     * @param Bid                                  $bid
     * @param SaveDiscussionSignedDocumentsRequest $request
     *
     * @return JsonResponse
     */
    public function saveSignedDocuments(
        Bid                                  $bid,
        SaveDiscussionSignedDocumentsRequest $request,
    ): JsonResponse
    {
        $this->chatService->saveDiscussionSignedDocuments($bid->external_id, $request->all());

        return ApiResponse::success();
    }

    /**
     * @param Bid                                   $bid
     * @param DeleteDiscussionSigningMessageRequest $request
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function deleteSigningMessage(
        Bid                                   $bid,
        DeleteDiscussionSigningMessageRequest $request,
    ): JsonResponse
    {
        $dto = new CancelSigningDto();
        $dto->messageId = $request->get('messageId');
        $this->chatService->deleteDiscussionSigningMessage($bid, $dto);

        return ApiResponse::success();
    }

    /**
     * Сообщения в чате прочитаны
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function readChat(Bid $bid): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $this->chatService->readChat($bid, $user);
        return ApiResponse::success(
            new ChatMessagesResourceCollection($bid->chatMessages)
        );
    }

    /**
     * Получить информацию о чатах к списку заявок
     * - последнее новое сообщение
     * - количество новых сообщений
     *
     * @param GetByBidsRequest $request
     *
     * @return JsonResponse
     */
    public function getByBids(GetByBidsRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $messages = $this->chatService->getDiscussionsByBids(
            $request->input('bidIds'),
            $user
        );
        return ApiResponse::success($messages);
    }
}
