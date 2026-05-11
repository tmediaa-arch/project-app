<?php

namespace App\Filament\Resources\SignupRequests\Pages;

use App\Filament\Resources\SignupRequests\SignupRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListSignupRequests extends ListRecords
{
    protected static string $resource = SignupRequestResource::class;
}
