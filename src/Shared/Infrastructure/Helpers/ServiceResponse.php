<?php

namespace Src\Shared\Infrastructure\Helpers;

use Illuminate\Http\Response;

class ServiceResponse
{

    public function __construct(
        protected  string $message = '',
        protected  int $code = Response::HTTP_OK,
        protected null|object|array $data = []
    ) {
    }

    public function toArray(): array
    {
        return [
            'data' => $this->data,
            'code' => $this->code,
            'message' => $this->message
        ];
    }
    public function addData(string $key, mixed $value): self
    {
        $this->data[$key] = $value;
        return $this;
    }

    /**
     * Get the value of data
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Get the value of message
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * Get the value of code
     */
    public function getCode(): ?int
    {
        return $this->code;
    }
}
