<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OperatingHour;

echo 'timezone : '.config('app.timezone').PHP_EOL;
echo 'now      : '.now()->format('Y-m-d H:i:s').' (dayOfWeek='.now()->dayOfWeek.')'.PHP_EOL;
echo 'db       : '.config('database.default').' / '.config('database.connections.mysql.database').PHP_EOL;
echo str_repeat('-', 60).PHP_EOL;

$rows = OperatingHour::orderBy('day_of_week')->get();

echo 'rows in DB: '.$rows->count().PHP_EOL.PHP_EOL;

foreach ($rows as $h) {
    printf(
        "%-8s | open=%-9s | close=%-9s | closed=%-5s | coversNow=%s | %s".PHP_EOL,
        $h->dayName(),
        var_export($h->open_time, true),
        var_export($h->close_time, true),
        var_export((bool) $h->is_closed, true),
        var_export($h->coversNow(), true),
        $h->timeRange()
    );
}

echo str_repeat('-', 60).PHP_EOL;
echo 'isOpenNow(): '.var_export(OperatingHour::isOpenNow(), true).PHP_EOL;
echo 'today()    : '.json_encode(OperatingHour::today(), JSON_UNESCAPED_UNICODE).PHP_EOL;
echo 'nextOpening(): '.json_encode(OperatingHour::nextOpening(), JSON_UNESCAPED_UNICODE).PHP_EOL;

echo PHP_EOL.'week() keys: '.implode(',', array_keys(OperatingHour::week())).PHP_EOL;
