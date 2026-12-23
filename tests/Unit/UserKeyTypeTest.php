<?php

declare(strict_types=1);

use WeArePixel\Inlay\Enums\UserKeyType;

it('names the accepted values when user_key_type is not one of them', function () {
    config(['inlay.user_key_type' => 'uiid']);

    UserKeyType::configured();
})->throws(InvalidArgumentException::class, 'inlay.user_key_type must be one of int, uuid, ulid, string, [uiid] given.');
