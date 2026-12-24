<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

final class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('email', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->withCount('downloads')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', ['users' => $users, 'search' => $search]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(config('sannara.plans')))],
            'days' => ['nullable', 'integer', 'min:0', 'max:3650'],
        ]);

        $old = ['plan' => $user->plan, 'ends_at' => $user->subscription_ends_at?->toIso8601String()];

        $endsAt = $data['plan'] === 'free'
            ? null
            : ($user->subscription_ends_at?->isFuture() ? $user->subscription_ends_at->copy() : Carbon::now())->addDays((int) ($data['days'] ?? 30));

        $user->forceFill([
            'plan' => $data['plan'],
            'subscription_ends_at' => $endsAt,
            'subscription_renews_at' => $data['plan'] === 'free' ? null : $endsAt,
        ])->save();

        $this->audit($request, 'user.plan', $user, $old, [
            'plan' => $user->plan,
            'ends_at' => $user->subscription_ends_at?->toIso8601String(),
        ]);

        return back()->with('status', 'خطة '.$user->email.' بقت '.$user->plan.'.');
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 403, 'مش تقدر توقف حسابك.');

        $user->forceFill([
            'is_blocked' => ! $user->is_blocked,
            'blocked_at' => $user->is_blocked ? null : Carbon::now(),
        ])->save();

        $this->audit($request, $user->is_blocked ? 'user.blocked' : 'user.unblocked', $user, [], [
            'is_blocked' => $user->is_blocked,
        ]);

        return back()->with('status', $user->is_blocked ? 'الحساب اتوقف.' : 'الحساب رجع شغّال.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 403, 'مش تقدر تحذف حسابك.');

        $this->audit($request, 'user.deleted', $user, ['email' => $user->email], []);

        $user->delete();

        return back()->with('status', 'الحساب اتحذف.');
    }

    /**
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     */
    private function audit(Request $request, string $action, User $subject, array $old, array $new): void
    {
        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => User::class,
            'subject_id' => (string) $subject->id,
            'old_value' => json_encode($old),
            'new_value' => json_encode($new),
            'ip' => $request->ip(),
            'created_at' => Carbon::now(),
        ]);
    }
}
