<?php

namespace Http\Enumerations;

enum HttpResponseStatusCode: int
{
    case Continue = 100;
    case SwitchingProtocols = 101;
    case Processing = 102;
    case EarlyHints = 103;
    case Ok = 200;
    case Created = 201;
    case Accepted = 202;
    case NonAuthoritativeInformation = 203;
    case NoContent = 204;
    case ResetContent = 205;
    case PartialContent = 206;
    case MultiStatus = 207;
    case AlreadyReported = 208;
    case ImUsed = 226;
    case MultipleChoices = 300;
    case MovedPermanently = 301;
    case Found = 302;
    case SeeOther = 303;
    case NotModified = 304;
    case UseProxy = 305;
    case TemporaryRedirect = 307;
    case PermanentRedirect = 308;
    case BadRequest = 400;
    case Unauthorized = 401;
    case PaymentRequired = 402;
    case Forbidden = 403;
    case NotFound = 404;
    case MethodNotAllowed = 405;
    case NotAcceptable = 406;
    case ProxyAuthenticationRequired = 407;
    case RequestTimeout = 408;
    case Conflict = 409;
    case Gone = 410;
    case LengthRequired = 411;
    case PreconditionFailed = 412;
    case ContentTooLarge = 413;
    case UriTooLong = 414;
    case UnsupportedMediaType = 415;
    case RangeNotSatisfiable = 416;
    case ExpectationFailed = 417;
    case ImATeapot = 418;
    case MisdirectedRequest = 421;
    case UnprocessableContent = 422;
    case Locked = 423;
    case FailedDependency = 424;
    case TooEarly = 425;
    case UpgradeRequired = 426;
    case PreconditionRequired = 428;
    case TooManyRequests = 429;
    case RequestHeaderFieldsTooLarge = 431;
    case UnavailableForLegalReasons = 451;
    case InternalServerError = 500;
    case NotImplemented = 501;
    case BadGateway = 502;
    case ServiceUnavailable = 503;
    case GatewayTimeout = 504;
    case HttpVersionNotSupported = 505;
    case VariantAlsoNegotiates = 506;
    case InsufficientStorage = 507;
    case LoopDetected = 508;
    case NotExtended = 510;
    case NetworkAuthenticationRequired = 511;

    public function reasonPhrase(): string
    {
        return match ($this) {
            static::Continue => 'Continue',
            static::SwitchingProtocols => 'Switching Protocols',
            static::Processing => 'Processing',
            static::EarlyHints => 'Early Hints',
            static::Ok => 'OK',
            static::Created => 'Created',
            static::Accepted => 'Accepted',
            static::NonAuthoritativeInformation => 'Non-Authoritative Information',
            static::NoContent => 'No Content',
            static::ResetContent => 'Reset Content',
            static::PartialContent => 'Partial Content',
            static::MultiStatus => 'Multi-Status',
            static::AlreadyReported => 'Already Reported',
            static::ImUsed => 'IM Used',
            static::MultipleChoices => 'Multiple Choices',
            static::MovedPermanently => 'Moved Permanently',
            static::Found => 'Found',
            static::SeeOther => 'See Other',
            static::NotModified => 'Not Modified',
            static::UseProxy => 'Use Proxy',
            static::TemporaryRedirect => 'Temporary Redirect',
            static::PermanentRedirect => 'Permanent Redirect',
            static::BadRequest => 'Bad Request',
            static::Unauthorized => 'Unauthorized',
            static::PaymentRequired => 'Payment Required',
            static::Forbidden => 'Forbidden',
            static::NotFound => 'Not Found',
            static::MethodNotAllowed => 'Method Not Allowed',
            static::NotAcceptable => 'Not Acceptable',
            static::ProxyAuthenticationRequired => 'Proxy Authentication Required',
            static::RequestTimeout => 'Request Timeout',
            static::Conflict => 'Conflict',
            static::Gone => 'Gone',
            static::LengthRequired => 'Length Required',
            static::PreconditionFailed => 'Precondition Failed',
            static::ContentTooLarge => 'Content Too Large',
            static::UriTooLong => 'URI Too Long',
            static::UnsupportedMediaType => 'Unsupported Media Type',
            static::RangeNotSatisfiable => 'Range Not Satisfiable',
            static::ExpectationFailed => 'Expectation Failed',
            static::ImATeapot => "I'm a teapot",
            static::MisdirectedRequest => 'Misdirected Request',
            static::UnprocessableContent => 'Unprocessable Content',
            static::Locked => 'Locked',
            static::FailedDependency => 'Failed Dependency',
            static::TooEarly => 'Too Early',
            static::UpgradeRequired => 'Upgrade Required',
            static::PreconditionRequired => 'Precondition Required',
            static::TooManyRequests => 'Too Many Requests',
            static::RequestHeaderFieldsTooLarge => 'Request Header Fields Too Large',
            static::UnavailableForLegalReasons => 'Unavailable For Legal Reasons',
            static::InternalServerError => 'Internal Server Error',
            static::NotImplemented => 'Not Implemented',
            static::BadGateway => 'Bad Gateway',
            static::ServiceUnavailable => 'Service Unavailable',
            static::GatewayTimeout => 'Gateway Timeout',
            static::HttpVersionNotSupported => 'HTTP Version Not Supported',
            static::VariantAlsoNegotiates => 'Variant Also Negotiates',
            static::InsufficientStorage => 'Insufficient Storage',
            static::LoopDetected => 'Loop Detected',
            static::NotExtended => 'Not Extended',
            static::NetworkAuthenticationRequired => 'Network Authentication Required',
        };
    }
}
