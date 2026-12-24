<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sannara:prune')->everyMinute()->withoutOverlapping();
