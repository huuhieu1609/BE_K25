<?php

namespace App\Http\Middleware;

use App\Models\NhanVien;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminCheckMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof NhanVien) {
            return $next($request);
        } else {
            return response()->json([
                'status'=> 0,
                'message'=> 'Bạn không có quyền truy cập.'
            ],401);
        }
    }
}
