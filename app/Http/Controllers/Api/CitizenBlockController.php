<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** حظر/إلغاء حظر مستخدمين من قبل المواطن (لا تظهر نباتات المحظور له). */
class CitizenBlockController extends Controller
{
    /** قائمة من حظرتهم. */
    public function index(Request $request): JsonResponse
    {
        $ids = self::blockedIds($request->user()->id);
        $people = Citizen::whereIn('id', $ids)->get(['id', 'name', 'avatar'])
            ->map(fn (Citizen $c) => ['id' => $c->id, 'name' => $c->name, 'avatar' => $c->avatarUrl()]);

        return response()->json(['data' => $people]);
    }

    public function store(Request $request, Citizen $citizen): JsonResponse
    {
        $me = $request->user()->id;
        if ($citizen->id === $me) {
            return response()->json(['message' => 'لا يمكنك حظر نفسك.'], 422);
        }

        DB::table('citizen_blocks')->updateOrInsert(
            ['blocker_id' => $me, 'blocked_id' => $citizen->id],
            ['created_at' => now(), 'updated_at' => now()],
        );

        return response()->json(['message' => 'تم حظر المستخدم. لن تظهر لك نباتاته بعد الآن.']);
    }

    public function destroy(Request $request, Citizen $citizen): JsonResponse
    {
        DB::table('citizen_blocks')
            ->where('blocker_id', $request->user()->id)
            ->where('blocked_id', $citizen->id)
            ->delete();

        return response()->json(['message' => 'تم إلغاء الحظر.']);
    }

    /** معرّفات من حظرهم المواطن (فارغة لغير المسجّل). */
    public static function blockedIds(?int $citizenId): array
    {
        if (! $citizenId) {
            return [];
        }

        return DB::table('citizen_blocks')->where('blocker_id', $citizenId)->pluck('blocked_id')->all();
    }
}
