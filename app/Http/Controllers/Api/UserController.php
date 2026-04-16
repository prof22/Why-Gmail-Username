<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function testSpeed(Request $request)
    {
        $username = strtolower($request->input('username'));
        //basic Validation
        if(!$username || !is_string($username) || strlen($username) < 3 || strlen($username) > 20) {
            return response()->json(
                [
                'error' => 'Invalid username, must be between 3 and 20 characters',
                 'available' => false
                 ],
                 400);
        }
        $cacheKey = "{username_exists_$username}";
        // check Before Remember and db query
        $wasCached = Cache::has($cacheKey);


        $startTime = microtime(true);

        $exists = Cache::remember($cacheKey, 60, function() use ($username) {
            return DB::table('users')->where('username', $username)->exists();
        });
        $endTime = microtime(true);
        $timeTaken = $endTime - $startTime;
        return response()->json([
            'exists' => !$exists,
            'time_taken_seconds' => $timeTaken,
            'cached' => $wasCached ? "Cache":"Database"
        ], 200);
    }
}

//user99999
