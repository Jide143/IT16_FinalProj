<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Reservation;
use Carbon\Carbon;

$res = Reservation::find(20);
$in = Carbon::parse($res->check_in);
$out = Carbon::parse($res->check_out);

echo "Check In: " . $res->check_in . "\n";
echo "Check Out: " . $res->check_out . "\n";

$diff1 = $out->diff($in)->days;
echo "Using diff()->days: " . $diff1 . "\n";

$diff2 = $out->diffInDays($in);
echo "Using diffInDays: " . $diff2 . "\n";

$diff3 = abs($out->diff($in)->days);
echo "Using abs(diff()->days): " . $diff3 . "\n";

$diff4 = abs($out->diffInDays($in));
echo "Using abs(diffInDays): " . $diff4 . "\n";

echo "Room Rate Stored: " . $res->room_rate . "\n";
echo "Expected (4500 * " . $diff4 . "): " . (4500 * $diff4) . "\n";
