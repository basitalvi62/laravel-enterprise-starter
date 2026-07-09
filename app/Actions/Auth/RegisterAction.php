<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Services\AuthService;

final readonly class RegisterAction
{
    public function __construct(
        private AuthService $authService,
    ) {}

    public function __invoke(array $data): array
    {
        return $this->authService->register($data);
    }
}
