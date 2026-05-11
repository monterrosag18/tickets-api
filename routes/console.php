<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:api', function () {
    $this->info('Tickets API lista para trabajar.');
});
