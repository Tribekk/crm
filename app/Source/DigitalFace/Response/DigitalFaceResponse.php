<?php

declare(strict_types=1);

namespace App\Source\DigitalFace\Response;

use Illuminate\Http\Client\Response;

use function is_array;

/**
 * Class GetResponse
 */
final class DigitalFaceResponse
{
    /**
     * @var bool
     */
    private bool $hasError = false;

    /**
     * @var array
     */
    private array $data = [];

    /**
     * @var null|string
     */
    private ?string $error = null;

    /**
     * @var null|mixed
     */
    private mixed $body;

    /**
     * @param Response $response
     */
    public function __construct(private Response $response)
    {
        if ($this->response->failed()) {
            $this->hasError = true;
            $this->error = $this->response->body();
        }

        if ($this->response->ok()) {
            $result = $this->response->json();
            $this->error = $result['error'] ?? null;

            if (isset($result['data']) && is_array($result['data']) && $result['data'] !== []) {
                $this->parser($result['data']);
            }
        }

        $this->body = $response->body();
    }

    /**
     * @return Response
     */
    public function getResponse(): Response
    {
        return $this->response;
    }

    /**
     * @return array
     */
    public function get(): array
    {
        return $this->data;
    }

    /**
     * @return bool
     */
    public function hasError(): bool
    {
        return $this->hasError;
    }

    /**
     * @param array $data
     *
     * @return void
     */
    private function parser(array $data): void
    {
        if ($data !== []) {
            foreach ($data as $key => $item) {
                $this->data[$key] = $item;
            }
        }
    }

    /**
     * @return bool
     */
    public function hasData(): bool
    {
        return $this->data !== [];
    }

    /**
     * @return null|string
     */
    public function getError(): ?string
    {
        return $this->error;
    }

    /**
     * @return mixed
     */
    public function getBody(): mixed
    {
        return $this->body;
    }
}
