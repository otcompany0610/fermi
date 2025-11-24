<?php

namespace Domain\Enums;

enum CustomerTypeEnum: int
{
    case SENDER = 1;

    case BUYER = 2;
}
