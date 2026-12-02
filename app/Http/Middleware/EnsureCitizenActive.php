<?php

namespace App\Http\Middleware;

use App\Models\Citizen;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * إذا حظرت الإدارة حساب المواطن: تُنهى جلسته (يُحذف التوكن الحالي)
 * ويُرجع 403 مع code=account_blocked حتى يسجّل التطبيق الخروج ويعرض تنبيه الحظر.
 */
class EnsureCitizenActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof Citizen && $user->status === 'blocked') {
            $user->currentAccessToken()?->delete();

            return response()->json([
                'message' => 'تم حظر حسابك من قبل الإدارة. تواصل معنا إذا كنت تعتقد أن هذا خطأ.',
                'code' => 'account_blocked',
            ], 403);
        }

        return $next($request);
    }
}
