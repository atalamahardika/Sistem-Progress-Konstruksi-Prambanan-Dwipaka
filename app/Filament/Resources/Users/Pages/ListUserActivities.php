<?php

namespace App\Filament\Resources\Users\Pages;

use pxlrbt\FilamentActivityLog\Pages\ListActivitiesBySubject;
use App\Filament\Resources\Users\UserResource;

class ListUserActivities extends ListActivitiesBySubject
{
    protected static string $resource = UserResource::class;
}