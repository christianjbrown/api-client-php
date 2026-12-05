<?php

declare(strict_types=1);

namespace ChristianBrown\ApiClient\Exception\Response;

use GuzzleHttp\Exception\TooManyRedirectsException as GuzzleTooManyRedirectsException;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

use function sprintf;

final class TooManyRedirectsException extends AbstractResponseException implements TooManyRedirectsExceptionInterface
{
    public function __construct(RequestInterface $request, GuzzleTooManyRedirectsException $exception)
    {
        $response = self::responseOrDefault($exception->getResponse());
        $message = sprintf(self::MESSAGE, $request->getUri()->__toString());
        parent::__construct($request, $response, $message, $exception);
    }

    /**
     * Guzzle 7 can raise this exception without a response, Guzzle 8 always has one.
     */
    private static function responseOrDefault(?ResponseInterface $response): ResponseInterface
    {
        return $response ?? new Response(self::STATUS_CODE_TOO_MANY_REDIRECTS);
    }
}
