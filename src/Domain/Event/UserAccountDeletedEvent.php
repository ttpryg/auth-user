<?php

declare(strict_types=1);

namespace Ttpryg\AuthUser\Domain\Event;

use Ttpryg\AuthUser\Domain\Entity\User;

class UserAccountDeletedEvent
{
    public function __construct(
        public readonly User $user,
        public readonly bool $softDeleted = true
    ) {}
}
