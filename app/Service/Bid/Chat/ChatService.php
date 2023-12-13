<?php

declare(strict_types=1);

namespace App\Service\Bid\Chat;

use App\Enums\UserTypeEnum;
use App\Helpers\Helper;
use App\Models\User;
use App\Service\Bid\Chat\DTO\CancelSigningDto;
use Exception;
use App\Models\Bids\Bid;
use App\Models\Bids\BidMessage;
use App\Service\Bid\Chat\DTO\CreateMessageDto;
use App\Service\Bid\Chat\DTO\DiscussionMessageDto;
use App\Service\Bid\Chat\DTO\SigningDocumentDto;
use App\Service\Bid\Chat\DTO\SigningInfoDto;
use Carbon\Carbon;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Class ChatService
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class ChatService
{
    /**
     * @param Bid $bid
     *
     * @return Collection<DiscussionMessageDto>
     */
    public function getDiscussion(Bid $bid): Collection
    {
        $messages = $bid->chatMessages()
            ->with(['user'])
            ->orderBy('created_at')
            ->get();

        return $messages->map(function (BidMessage $message) {

            $attachments = [];
            foreach ($message->files_attached as $attachment) {
                $attachments[] = [
                    'storedName' => $attachment['stored_name'],
                    'originalName' => $attachment['original_name'],
                    'messageId' => $message->id,
                    'isSigned' => Storage::exists($attachment['path'] . '.sig'),
                ];
            }

            return (new Hydrator())->create(DiscussionMessageDto::class, [
                'fio' => $message->user->fio,
                'userId' => $message->user->id,
                'date' => Carbon::parse($message->created_at)->format('Y-m-d H:i:s'),
                'message' => $message->message_text,
                'files' => $attachments,
            ]);
        });
    }

    /**
     * @param Bid $bid
     *
     * @return SigningInfoDto
     */
    public function getDiscussionSigningInfo(Bid $bid): SigningInfoDto
    {
        $dto = new SigningInfoDto();
        /** @var BidMessage $signingMessage */
        $signingMessage = $bid
            ->chatMessages()
            ->where('is_signing', true)
            ->orderByDesc('created_at')
            ->first();

        if ($signingMessage) {
            $dto->isSigning = true;
            $dto->messageId = $signingMessage->id;

            $filesForSigning = [];
            foreach ($signingMessage->files_attached as $file) {
                $signingDocDto = new SigningDocumentDto();
                $signingDocDto->isSigned = false;
                $signingDocDto->storedName = $file['stored_name'];
                $signingDocDto->originalName = $file['original_name'];
                $filesForSigning[] = $signingDocDto;
            }
            $dto->documents = $filesForSigning;
        }

        return $dto;
    }

    /**
     * @param Bid $bid
     * @param CreateMessageDto $message
     * @return DiscussionMessageDto
     * @throws ClassNotFoundException
     */
    public function postMessage(Bid $bid, CreateMessageDto $message): DiscussionMessageDto
    {
        $data = [
            'user_id' => $message->userId,
            'message_text' => $message->message,
            'is_signing' => $message->withSign,
            'files_attached' => [],
            'created_at' => $message->date,
            'updated_at' => $message->date,
        ];

        /** @var BidMessage $bidMessage */
        $bidMessage = $bid->chatMessages()->create($data);

        if (!empty($message->attachedFiles)) {
            $directory = $this->bidService->getMessagesDirectory($bid->id, $bidMessage->id);

            $attachments = collect($message->attachedFiles)->map(function (UploadedFile $file) use ($directory) {
                $hashName = $file->hashName();
                $path = $directory . '/' . $hashName;

                Storage::putFileAs($directory, $file, $hashName);
                return [
                    'path' => $path,
                    'stored_name' => $hashName,
                    'original_name' => $file->getClientOriginalName(),
                ];
            })->toArray();

            $bidMessage->files_attached = $attachments;
            $bidMessage->save();
        }

        return (new Hydrator())->create(DiscussionMessageDto::class, [
            'message' => $bidMessage->message_text,
            'fio' => $bidMessage->user->fio,
            'userId' => $bidMessage->user->id,
            'date' => $bidMessage->created_at,
            'files' => []
        ]);
    }

    /**
     * Прочитать чат
     *
     * @param Bid  $bid
     * @param User $user
     *
     * @return void
     */
    public function readChat(Bid $bid, User $user): void
    {
        $bid->chatMessages->each(function (BidMessage $message) use ($user) {
            $users = $message->viewed_users ?? [];
            if (!in_array($user->id, $users)) {
                $users[] = $user->id;
                $message->viewed_users = $users;
                $message->save();
            }
        });
    }

    /**
     * @param Bid $bid
     * @param array $data
     * @return void
     */
    public function saveDiscussionSignedDocuments(Bid $bid, array $data): void
    {
        /** @var BidMessage $bidMessage */
        $bidMessage = $bid
            ->chatMessages()
            ->where('id', $data['messageId'])
            ->firstOrFail();
        $files = collect($bidMessage->files_attached)->map(function (array $file) use ($data) {
            $signedFile = collect($data['list'])->firstWhere('name', $file['stored_name']);
            if ($signedFile) {
                $file['certificate'] = $data['certificateInfo'];
                Storage::put($file['path'] . '.sig', base64_decode($signedFile['base64']));
            }
            return $file;
        })->toArray();

        $bidMessage->files_attached = $files;
        $bidMessage->is_signing = false;
        $bidMessage->save();
    }

    /**
     * @param string $bidId
     * @param string $identifier
     * @param string|null $messageId
     * @return string
     * @throws Exception
     */
    public function getDiscussionFileContent(string $bidId, string $identifier, ?string $messageId = null): string
    {
        /** @var BidMessage $message */
        $message = BidMessage::query()->findOrFail($messageId);

        $needSigFile = Str::endsWith($identifier, '.sig');

        $file = collect($message->files_attached)
            ->firstWhere('stored_name', $needSigFile ? Str::replaceLast('.sig', '', $identifier) : $identifier);

        if (!$file) {
            throw new Exception('Unknown file');
        }

        $filePath = $needSigFile ? $file['path'] . '.sig' : $file['path'];

        if (!Storage::exists($filePath)) {
            throw new Exception('File not found');
        }
        return Storage::get($filePath);
        //return $this->service->getDiscussionFileContent($bidId, $identifier);
    }

    /**
     * @param int $externalId
     *
     * @return array
     */
    public function getDiscussionBase64Documents(int $externalId): array
    {
        return [];
    }

    /**
     * @param Bid $bid
     * @param CancelSigningDto $dto
     *
     * @return void
     */
    public function deleteDiscussionSigningMessage(Bid $bid, CancelSigningDto $dto): void
    {
        /** @var BidMessage $message */
        $message = BidMessage::query()->find($dto->messageId);
        $filesPaths = collect($message->files_attached)->map(fn(array $file) => $file['path'])->toArray();
        DB::transaction(function () use ($message, $filesPaths) {
            $message->delete();
            Storage::delete($filesPaths);
        });
    }

    /**
     * @param array $bidIds
     * @param User $user
     * @return Collection<DiscussionMessageDto>
     */
    public function getDiscussionsByBids(array $bidIds, User $user): Collection
    {
        return BidMessage::query()
            ->select('bid_messages.created_at', 'bid_messages.bid_id', 'bid_messages.message_text', 'bid_messages.viewed_users')
            ->join('users', 'users.id', '=', 'bid_messages.user_id')
            ->where('users.type', '!=', $user->type)
            ->whereIn('bid_id', $bidIds)
            ->orderByDesc('bid_messages.created_at')
            ->get()
            ->filter(function (BidMessage $message) use ($user) {
                return !in_array($user->id, $message->viewed_users ?? []);
            })
            ->groupBy('bid_id')
            ->map(function ($messages) {
                return [
                    'last' => collect($messages)->first(),
                    'count' => count($messages),
                ];
            });
    }
}
