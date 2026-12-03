<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use App\Support\Membership;
use Illuminate\View\View;

/** The public plans page that the "skip the wait" prompts link to. */
class MembershipController extends Controller
{
    public function index(): View
    {
        $plans = Membership::plans();
        abort_if($plans->isEmpty(), 404);

        return view('membership.index', [
            'plans' => $plans,
            // Paid checkout arrives with the payment gateways (phase 10); until one is on, say so honestly.
            'checkoutOpen' => PaymentGateway::where('is_enabled', true)->exists(),
        ]);
    }
}
