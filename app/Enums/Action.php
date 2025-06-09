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
}
