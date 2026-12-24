<?php

namespace App\Http\Controllers;

use App\Billing\SubscriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

final class CheckoutController extends Controller
{
    public function __construct(private readonly SubscriptionService $subscriptions) {}

    public function show(Request $request, string $plan): View
    {
        $config = config('sannara.plans.'.$plan);

        abort_if($config === null || $plan === 'free', 404);

        return view('checkout', [
            'plan' => $plan,
            'config' => $config,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request, string $plan): RedirectResponse
    {
        abort_if(config('sannara.plans.'.$plan) === null || $plan === 'free', 404);

        try {
            $this->subscriptions->subscribe($request->user(), $plan);
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['plan' => $exception->getMessage()]);
        }

        return redirect()
            ->route('downloads.index')
            ->with('status', 'اشتراكك اتفعّل. أهلاً بيك في الخطة المدفوعة.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $this->subscriptions->cancel($request->user());

        return redirect()
            ->route('downloads.index')
            ->with('status', 'اتلغى التجديد. اشتراكك شغّال لحد آخر اليوم اللي دفعته.');
    }
}
