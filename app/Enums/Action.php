<?php

namespace App\Enums;

enum Action: string
{
    CASE VIEW_ANY = 'view-any';

    CASE VIEW = 'view';

    CASE CREATE = 'create';

    CASE UPDATE = 'update';

    CASE DELETE = 'delete';

    CASE RESTORE = 'restore';

    CASE FORCE_DELETE = 'force-delete';

    public function getLabel(): string
    {
        return match ($this) {
            self::VIEW_ANY => __('View Any'),
            self::VIEW => __('View'),
            self::CREATE => __('Create'),
            self::UPDATE => __('Update'),
            self::DELETE => __('Delete'),
            self::RESTORE => __('Restore'),
            self::FORCE_DELETE => __('Force Delete'),
        };
    }
}
