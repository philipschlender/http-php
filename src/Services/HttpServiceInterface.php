<?php

namespace Http\Services;

use Http\Enumerations\HttpHeader;
use Http\Enumerations\HttpResponseStatusCode;

interface HttpServiceInterface
{
    public function sendStatusLine(HttpResponseStatusCode $httpResponseStatusCode): void;

    public function sendHeader(HttpHeader $httpHeader, string $value): void;

    public function redirect(string $url): void;
}
