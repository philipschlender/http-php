<?php

namespace Http\Services;

use Http\Enumerations\HttpHeader;
use Http\Enumerations\HttpResponseStatusCode;

class HttpService implements HttpServiceInterface
{
    public function sendStatusLine(HttpResponseStatusCode $httpResponseStatusCode): void
    {
        $protocol = is_string($_SERVER['SERVER_PROTOCOL'] ?? null) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0';

        header(sprintf('%s %d %s', $protocol, $httpResponseStatusCode->value, $httpResponseStatusCode->reasonPhrase()));
    }

    public function sendHeader(HttpHeader $httpHeader, string $value): void
    {
        header(sprintf('%s: %s', $httpHeader->value, $value));
    }

    public function redirect(string $url): void
    {
        $this->sendHeader(HttpHeader::Location, $url);

        exit;
    }
}
