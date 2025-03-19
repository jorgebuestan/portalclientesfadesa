<?php

namespace Src\Shared\Infrastructure\Http\Responses;

use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Support\Responsable;

class ApiSuccessResponse implements Responsable
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string|null
     */
    public $wrap = 'data';
    /**
     * @param  mixed  $data
     * @param  array  $metadata
     * @param  int  $status
     * @param  array  $headers
     */
    public function __construct(
        private mixed $message,
        private mixed $data,
        private int $status = Response::HTTP_OK,
        private array $headers = [],
        private bool $success = true
    ) {}

    /**
     * @param  $request
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function toResponse($request)
    {
        return new JsonResponse(
            data: $this->toArray(),
            status: $this->status,
            headers: $this->headers
        );
    }
    public function toArray(): array
    {
        return $response = array_filter([
            'success' => $this->success,
            'status' =>  $this->status,
            'message' => $this->message,
            $this->wrap => $this->data
        ], fn($value) =>  $value !== null);
    }
    /**
     * Set the "data" wrapper that should be applied.
     *
     * @param  string|null  $wrap  The "data" wrapper that should be applied.
     *
     * @return  self
     */
    public function setWrap($wrap)
    {
        $this->wrap = $wrap;

        return $this;
    }
}
