<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Services\AuthService;

final readonly class LoginAction
{
    public function __construct(
        private AuthService $authService,
    ) {}

    /**
     * @param  array<string, mixed>  $credentials
     * @return array<string, mixed>
     */
    public function __invoke(array $credentials): array
    {
        return $this->authService->login($credentials);
    }
}
