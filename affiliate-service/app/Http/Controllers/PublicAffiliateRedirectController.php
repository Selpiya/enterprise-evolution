<?php

namespace App\Http\Controllers;

use App\Events\AffiliateLinkClicked;
use App\Models\AffiliateLink;
use Illuminate\Support\Str;

class PublicAffiliateRedirectController extends Controller
{
    public function redirect(string $code)
    {
        // Mencari affiliate link yang aktif.
        $affiliateLink = AffiliateLink::query()
            ->where('affiliate_code', Str::upper($code))
            ->where('status', 'active')
            ->with('campaign')
            ->first();

        if (! $affiliateLink) {
            abort(404, 'Affiliate link tidak ditemukan atau tidak aktif.');
        }

        $campaign = $affiliateLink->campaign;

        if (! $campaign || blank($campaign->destination_url)) {
            abort(404, 'Destination URL campaign tidak tersedia.');
        }

        $destinationUrl = $campaign->destination_url;

        // Memastikan tujuan redirect menggunakan HTTP/HTTPS.
        $scheme = strtolower(
            (string) parse_url($destinationUrl, PHP_URL_SCHEME)
        );

        if (
            ! filter_var($destinationUrl, FILTER_VALIDATE_URL) ||
            ! in_array($scheme, ['http', 'https'], true)
        ) {
            abort(404, 'Destination URL tidak valid.');
        }

        // Membuat identitas unik setiap klik.
        $clickId = (string) Str::uuid();

        $clickedAt = now()->toIso8601String();

        // Mengirim Click Event ke RabbitMQ.
        AffiliateLinkClicked::dispatch(
            $clickId,
            $affiliateLink->link_id,
            $affiliateLink->affiliate_code,
            $affiliateLink->creator_id,
            $affiliateLink->campaign_id,
            $clickedAt
        );

        // Mengarahkan pengunjung ke Destination URL.
        return redirect()->away($destinationUrl, 302);
    }
}
