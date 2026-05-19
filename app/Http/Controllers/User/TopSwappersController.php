<?php

namespace app\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TopSwappersController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // All users ranked by accepted swaps (exclude blocked)
        $topSwappers = User::withCount([
                'sentRequests as accepted_count' => function ($q) {
                    $q->where('status', 'accepted');
                },
                'skills',
            ])
            ->where('role', 'user')
            ->where('is_blocked', false)
            ->orderByDesc('accepted_count')
            ->take(20)
            ->get();

        // Current user's accepted swap count
        $mySwapCount = SkillRequest::where('sender_id', $user->id)
            ->where('status', 'accepted')
            ->count();

        // Current user's skill count
        $mySkillCount = Skill::where('user_id', $user->id)->count();

        // Determine current user's rank
        $myRank = null;
        foreach ($topSwappers as $i => $swapper) {
            if ($swapper->id === $user->id) {
                $myRank = $i + 1;
                break;
            }
        }

        // If user not in top 20, calculate their true rank
        if ($myRank === null && $mySwapCount > 0) {
            $myRank = User::withCount([
                    'sentRequests as accepted_count' => fn($q) => $q->where('status', 'accepted'),
                ])
                ->where('role', 'user')
                ->where('is_blocked', false)
                ->having('accepted_count', '>', $mySwapCount)
                ->count() + 1;
        }

        // Platform-wide stats
        $totalAcceptedSwaps = SkillRequest::where('status', 'accepted')->count();
        $totalSkills        = Skill::count();
        $totalSwappers      = User::where('role', 'user')
            ->where('is_blocked', false)
            ->count();

        return view('user.top-swappers', compact(
            'topSwappers',
            'mySwapCount',
            'mySkillCount',
            'myRank',
            'totalAcceptedSwaps',
            'totalSkills',
            'totalSwappers'
        ));
    }
}
