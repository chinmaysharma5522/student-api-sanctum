<?php

namespace App\Providers;

use App\Events\StudentCreated;
use App\Listeners\LogStudentCreated;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(
            StudentCreated::class,
            LogStudentCreated::class,
        );
    }
}