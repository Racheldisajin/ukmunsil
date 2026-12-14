<?php

namespace App\Http\Controllers;

use App\Models\UkmVirtualAccount;
use App\Models\User;
use App\Services\QrisService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class VirtualAccountQrisController extends Controller
{
    /**
     * Download the QRIS SVG code for a Rectorate Virtual Account.
     */
    public function __invoke(UkmVirtualAccount $virtualAccount, QrisService $qrisService): Response
    {
        /** @var User $user */
        $user = Auth::user();

        $allowed = $user->isUniversityStaff()
            || ($user->isLecturer() && $user->advisedUkms()->where('ukms.id', $virtualAccount->ukm_id)->exists())
            || ($user->isLecturer() && $virtualAccount->ukm?->advisor_id === $user->id)
            || ($user->isStudent() && $user->accessibleUkm()?->id === $virtualAccount->ukm_id);

        if (! $allowed) {
            abort(403, 'Akses QRIS Virtual Account ditolak.');
        }

        $svg = $qrisService->renderVaQrisSvg($virtualAccount, 360);
        $filename = "QRIS-VA-{$virtualAccount->va_number}.svg";

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
