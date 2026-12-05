<?php

declare(strict_types=1);

namespace ChristianBrown\ApiClient\Tests\Redactor;

use ChristianBrown\ApiClient\ApiRequestSenderInterface;
use ChristianBrown\ApiClient\Redactor\GuzzleExceptionRedactor;
use ChristianBrown\ApiClient\Redactor\RequestRedactorInterface;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\TooManyRedirectsException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use RuntimeException;

#[CoversClass(GuzzleExceptionRedactor::class)]
final class GuzzleExceptionRedactorTest extends TestCase
{
    /**
     * @throws Exception
     */
    public function testRedactBadResponseException(): void
    {
        $request = self::createSentRequest();
        $redactedRequest = self::createRedactedRequest();
        $response = new Response(401);
        $exception = new BadResponseException('test-message', $request, $response, new RuntimeException());

        $redactor = new GuzzleExceptionRedactor($this->createRequestRedactor($request, $redactedRequest));
        $actual = $redactor->redactBadResponseException($exception);

        self::assertSame('test-message', $actual->getMessage());
        self::assertSame($redactedRequest, $actual->getRequest());
        self::assertSame($response, $actual->getResponse());
        self::assertNull($actual->getPrevious());
    }

    /**
     * @throws Exception
     */
    public function testRedactConnectException(): void
    {
        $request = self::createSentRequest();
        $redactedRequest = self::createRedactedRequest();
        $exception = new ConnectException('test-message', $request, new RuntimeException());

        $redactor = new GuzzleExceptionRedactor($this->createRequestRedactor($request, $redactedRequest));
        $actual = $redactor->redactConnectException($exception);

        self::assertSame('test-message', $actual->getMessage());
        self::assertSame($redactedRequest, $actual->getRequest());
        self::assertNull($actual->getPrevious());
    }

    /**
     * @throws Exception
     */
    public function testRedactRequestException(): void
    {
        $request = self::createSentRequest();
        $redactedRequest = self::createRedactedRequest();
        $exception = new RequestException('test-message', $request);

        $redactor = new GuzzleExceptionRedactor($this->createRequestRedactor($request, $redactedRequest));
        $actual = $redactor->redactRequestException($exception);

        self::assertSame('test-message', $actual->getMessage());
        self::assertSame($redactedRequest, $actual->getRequest());
        self::assertNull($actual->getPrevious());
    }

    /**
     * @throws Exception
     */
    public function testRedactTooManyRedirectsException(): void
    {
        $request = self::createSentRequest();
        $redactedRequest = self::createRedactedRequest();
        $response = new Response(302);
        $exception = new TooManyRedirectsException('test-message', $request, $response, new RuntimeException());

        $redactor = new GuzzleExceptionRedactor($this->createRequestRedactor($request, $redactedRequest));
        $actual = $redactor->redactTooManyRedirectsException($exception);

        self::assertSame('test-message', $actual->getMessage());
        self::assertSame($redactedRequest, $actual->getRequest());
        self::assertSame($response, $actual->getResponse());
        self::assertNull($actual->getPrevious());
    }

    /**
     * @throws Exception
     */
    public function testRedactNetworkException(): void
    {
        $request = self::createSentRequest();
        $redactedRequest = self::createRedactedRequest();
        $exception = new class('test-message', $request) extends RuntimeException implements NetworkExceptionInterface {
            public function __construct(string $message, private readonly RequestInterface $request)
            {
                parent::__construct($message, 0, new RuntimeException());
            }

            public function getRequest(): RequestInterface
            {
                return $this->request;
            }
        };

        $redactor = new GuzzleExceptionRedactor($this->createRequestRedactor($request, $redactedRequest));
        $actual = $redactor->redactNetworkException($exception);

        self::assertSame('test-message', $actual->getMessage());
        self::assertSame($redactedRequest, $actual->getRequest());
        self::assertNull($actual->getPrevious());
    }

    private static function createRedactedRequest(): RequestInterface
    {
        return new Request(ApiRequestSenderInterface::METHOD_GET, 'test-url');
    }

    /**
     * @param RequestInterface $request         The request the redactor should be handed
     * @param RequestInterface $redactedRequest The request the redactor returns
     *
     * @throws Exception
     */
    private function createRequestRedactor(RequestInterface $request, RequestInterface $redactedRequest): RequestRedactorInterface
    {
        $requestRedactor = $this->createMock(RequestRedactorInterface::class);
        $requestRedactor->expects(self::once())
            ->method('redact')
            ->with($request)
            ->willReturn($redactedRequest);

        return $requestRedactor;
    }

    private static function createSentRequest(): RequestInterface
    {
        return new Request(ApiRequestSenderInterface::METHOD_GET, 'test-url', [ApiRequestSenderInterface::HEADER_AUTHORIZATION => 'Bearer secret']);
    }
}
