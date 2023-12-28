<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class DocumentsRepository
 */
class DocumentsRepository
{
    /** @var User */
    protected User $user;

    /**
     * BaseAbstract constructor.
     */
    public function __construct(protected Bid $bid)
    {
        /** @var User $user */
        $user = Auth::user();
        $this->user = $user;
    }

    /**
     * Получить документы
     *
     * @return Collection
     */
    public function get(): Collection
    {
        return $this->bid->documents->load('documentPackage');
    }
}
