<?php

declare(strict_types=1);

namespace Ttpryg\AuthUser\Domain\Event;

use Ttpryg\AuthUser\Domain\Entity\User;

class UserProfileUpdatedEvent
{
    /**
     * @param  array<string, mixed>  $previousAttributes
     * @param  array<string, mixed>  $changedAttributes
     */
    public function __construct(
        public readonly User $user,
        public readonly array $previousAttributes = [],
        public readonly array $changedAttributes = []
    ) {}
}
