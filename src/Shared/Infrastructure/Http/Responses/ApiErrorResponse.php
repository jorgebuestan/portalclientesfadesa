<?php

namespace Src\Shared\Infrastructure\Http\Responses;

use Throwable;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Support\Responsable;

class ApiErrorResponse implements Responsable
{
    /**
     *
     * @param string $message
     * @param Throwable|null $exception
     * @param int $status
     * @param array $headers
     */
    public function __construct(
        private string $message,
        private ?Throwable $exception = null,
        private int $status = Response::HTTP_INTERNAL_SERVER_ERROR,
        private array $headers = []
    ) {
    }

    /**
     * @param  $request
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function toResponse($request)
    {
        return new JsonResponse(
            data: $this->toArray(),
            status: $this->status ?: 500,
            headers: $this->headers
        );
    }

    /**
     *
     * @return array
     */
    public function toArray(): array
    {
        $response = ['status' => $this->status ?: 500, 'message' => $this->message];
        if (!is_null($this->exception) && config('app.debug')) {
            $response['data'] = [
                'message' => $this->exception->getMessage(),
                'file' => $this->exception->getFile(),
                'line' => $this->exception->getLine(),
                'trace' => $this->exception->getTraceAsString()
            ];
        }
        return  $response;
    }
}
