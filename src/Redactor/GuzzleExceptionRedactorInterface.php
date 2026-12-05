<?php

declare(strict_types=1);

namespace ChristianBrown\ApiClient\Redactor;

use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TooManyRedirectsException;
use Psr\Http\Client\NetworkExceptionInterface;

/**
 * Rebuilds a Guzzle exception around a redacted copy of its request. The original exception holds
 * the request exactly as it was sent, credentials included, so it must never end up in the
 * `getPrevious()` chain of an exception this library throws. The rebuilt exception keeps the
 * message and, for the exceptions that carry one, the response. It drops its own previous exception,
 * which could hold the request as well, and anything specific to one Guzzle major version (the
 * handler context of Guzzle 7, for example), so the same code serves Guzzle 7 and 8.
 */
interface GuzzleExceptionRedactorInterface
{
    /**
     * @param BadResponseException $exception The exception Guzzle threw
     */
    public function redactBadResponseException(BadResponseException $exception): BadResponseException;

    /**
     * @param ConnectException $exception The exception Guzzle threw
     */
    public function redactConnectException(ConnectException $exception): ConnectException;

    /**
     * Guzzle 8 raises no-response network failures that are not connection failures, such as a
     * timeout before any response header arrives. They share the PSR-18 network interface with
     * `ConnectException`, which is the one type Guzzle 7 and 8 have in common.
     *
     * @param NetworkExceptionInterface $exception The no-response network failure Guzzle threw
     */
    public function redactNetworkException(NetworkExceptionInterface $exception): ConnectException;

    /**
     * @param RequestException $exception The exception Guzzle threw
     */
    public function redactRequestException(RequestException $exception): RequestException;

    /**
     * @param TooManyRedirectsException $exception The exception Guzzle threw
     */
    public function redactTooManyRedirectsException(TooManyRedirectsException $exception): TooManyRedirectsException;
}
