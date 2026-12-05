<?php

declare(strict_types=1);

namespace ChristianBrown\ApiClient\Redactor;

use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TooManyRedirectsException;
use Psr\Http\Client\NetworkExceptionInterface;

final class GuzzleExceptionRedactor implements GuzzleExceptionRedactorInterface
{
    private RequestRedactorInterface $requestRedactor;

    public function __construct(RequestRedactorInterface $requestRedactor)
    {
        $this->requestRedactor = $requestRedactor;
    }

    /**
     * @param BadResponseException $exception The exception Guzzle threw
     */
    public function redactBadResponseException(BadResponseException $exception): BadResponseException
    {
        $request = $this->requestRedactor->redact($exception->getRequest());

        return new BadResponseException($exception->getMessage(), $request, $exception->getResponse());
    }

    /**
     * @param ConnectException $exception The exception Guzzle threw
     */
    public function redactConnectException(ConnectException $exception): ConnectException
    {
        $request = $this->requestRedactor->redact($exception->getRequest());

        return new ConnectException($exception->getMessage(), $request);
    }

    /**
     * @param NetworkExceptionInterface $exception The no-response network failure Guzzle threw
     */
    public function redactNetworkException(NetworkExceptionInterface $exception): ConnectException
    {
        $request = $this->requestRedactor->redact($exception->getRequest());

        return new ConnectException($exception->getMessage(), $request);
    }

    /**
     * @param RequestException $exception The exception Guzzle threw
     */
    public function redactRequestException(RequestException $exception): RequestException
    {
        $request = $this->requestRedactor->redact($exception->getRequest());

        return new RequestException($exception->getMessage(), $request);
    }

    /**
     * @param TooManyRedirectsException $exception The exception Guzzle threw
     */
    public function redactTooManyRedirectsException(TooManyRedirectsException $exception): TooManyRedirectsException
    {
        $request = $this->requestRedactor->redact($exception->getRequest());

        return new TooManyRedirectsException($exception->getMessage(), $request, $exception->getResponse());
    }
}
