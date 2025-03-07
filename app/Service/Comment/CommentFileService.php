<?php

namespace App\Service\Comment;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCommentFile;
use Illuminate\Support\Facades\Storage;

class CommentFileService
{
    /**
     * @param CrmComment $comment
     * @param array      $files
     *
     * @return void
     */
    public function upload(CrmComment $comment, array $files): void
    {
        $directory = $this->getDirectory($comment);
        foreach ($files as $file) {
            $path = "$directory/{$file['originalBaseName']}";
            if (!Storage::disk('local')->put($path, $file['content'])) {
                continue;
            }
            CrmCommentFile::create([
                'crm_comment_id' => $comment->id,
                'path' => $path
            ]);
        }
    }

    /**
     * @param CrmComment $comment
     *
     * @return string
     */
    private function getDirectory(CrmComment $comment): string
    {
        $directory = "comments/{$comment->id}";
        if (!Storage::disk('local')->exists($directory)) {
            Storage::disk('local')->makeDirectory($directory);
        }
        return $directory;
    }
}
