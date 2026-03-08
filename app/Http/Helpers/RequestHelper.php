<?php


namespace App\Http\Helpers;

use App\Models\Category;
use Illuminate\Http\Request;

class RequestHelper
{
    public static function limit(Request $request, int $default = 50): int
    {
        return min((int) $request->input('limit', $default), 100);
    }
}
