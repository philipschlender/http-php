<?php

namespace Http\Enumerations;

enum HttpHeader: string
{
    case CacheControl = 'Cache-Control';
    case ContentLength = 'Content-Length';
    case ContentSecurityPolicy = 'Content-Security-Policy';
    case ContentType = 'Content-Type';
    case Location = 'Location';
    case ReferrerPolicy = 'Referrer-Policy';
    case StrictTransportSecurity = 'Strict-Transport-Security';
    case XContentTypeOptions = 'X-Content-Type-Options';
    case XFrameOptions = 'X-Frame-Options';
}
