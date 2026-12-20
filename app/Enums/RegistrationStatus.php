<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case New = 'neu';
    case Accepted = 'zugesagt';
    case Declined = 'abgesagt';
}
