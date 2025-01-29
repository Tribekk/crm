<?php

namespace App\Service\Documents\EcpSigning\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use App\Models\User;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class SigningDTO implements Arrayable
{
    use ArrayableDTO;

    /** @var Collection<DocumentDTO> */
    public Collection $documents;
    public array $certificate;
    public User $user;
    public array|null $bankSlugs = null;

    /**
     * @param array $data
     *
     * @throws ClassNotFoundException
     */
    public function transform(array $data)
    {
        $this->certificate = $data['certificate'] ?? [];
        $this->documents = new Collection();
        foreach ($data['documents'] ?? [] as $document) {
            $this->documents->push(ClassTransformer::transform(DocumentDTO::class, $document));
        }
        $this->user = $data['user'];
        $this->bankSlugs = $data['bankSlugs'] ?? null;
    }
}
