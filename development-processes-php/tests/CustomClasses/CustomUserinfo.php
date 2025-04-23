<?php

namespace App\Tests\CustomClasses;

class CustomUserinfo
{
    private string $email;
    private ?string $givenName;
    private ?string $familyName;

    public function __construct(string $email, ?string $givenName, ?string $familyName)
    {
        $this->email = $email;
        $this->givenName = $givenName;
        $this->familyName = $familyName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getGivenName(): ?string
    {
        return $this->givenName;
    }

    public function getFamilyName(): ?string
    {
        return $this->familyName;
    }
}
