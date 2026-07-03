<?php

namespace App\Listeners;

use App\Events\StudentCreated;
use Illuminate\Support\Facades\Log;

class LogStudentCreated
{
    public function handle(StudentCreated $event): void
    {
        Log::info('New student created: ' . $event->student->name);
    }
}