<?php

if (!function_exists('number_to_uuid')) {
    function combine_permissions(\App\Enums\Model $model, \App\Enums\Action $action): string
    {
        return "{$model->value} {$action->value}";
    }
}
