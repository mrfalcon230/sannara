<?php

namespace App\Http\Controllers\Admin;

use App\Billing\SubscriptionService;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

final class SubscriptionController extends Controller
{
    public function __construct(private readonly SubscriptionService $subscriptions) {}

    public function index(): View
    {
        return view('admin.subscriptions', [
            'subscriptions' => Subscription::query()->with('user')->latest()->paginate(20),
            'plans' => config('sannara.plans'),
        ]);
    }

    public function grant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'plan' => ['required', Rule::in(array_keys(config('sannara.plans')))],
            'days' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        $user = User::query()->firstWhere('email', $data['email']);

        $this->subscriptions->subscribe($user, $data['plan'], (int) $data['days']);

        $this->audit($request, 'subscription.granted', $user, [], [
            'plan' => $data['plan'],
            'days' => $data['days'],
        ]);

        return back()->with('status', 'الاشتراك اتمنح لـ'.$user->email.'.');
    }

    public function extend(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'days' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        $old = $user->subscription_ends_at?->toIso8601String();

        $this->subscriptions->renew($user);

        $user->forceFill([
            'subscription_ends_at' => ($user->subscription_ends_at ?? Carbon::now())->copy()->addDays((int) $data['days']),
        ])->save();

        $this->audit($request, 'subscription.extended', $user, ['ends_at' => $old], [
            'ends_at' => $user->subscription_ends_at?->toIso8601String(),
        ]);

        return back()->with('status', 'الاشتراك اتمدد.');
    }

    public function cancel(Request $request, User $user): RedirectResponse
    {
        $this->subscriptions->cancel($user);

        $this->audit($request, 'subscription.canceled', $user, [], ['plan' => $user->plan]);

        return back()->with('status', 'التجديد اتلغى.');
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
