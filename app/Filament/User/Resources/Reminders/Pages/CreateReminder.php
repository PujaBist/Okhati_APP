<?php

namespace App\Filament\User\Resources\Reminders\Pages;

use App\Filament\User\Resources\Reminders\ReminderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReminder extends CreateRecord
{
    protected static string $resource = ReminderResource::class;
}
