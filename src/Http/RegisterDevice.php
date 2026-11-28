<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\Enums\Platform;
use FirstlightUI\ChatProtocol\Support\Field;

/** `PUT /devices/{token}` request */
final readonly class RegisterDevice
{
    public function __construct(public Platform $platform, public string $appVersion, public string $locale) {}

    public static function fromArray(array $data): self
    {
        return new self(
            Field::enum($data, 'platform', Platform::class),
            Field::string($data, 'app_version'),
            Field::string($data, 'locale'),
        );
    }

    public function toArray(): array
    {
        return ['platform' => $this->platform->value, 'app_version' => $this->appVersion, 'locale' => $this->locale];
    }
}
