<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Creator;
use App\Models\CreatorIdentityMapping;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 100), 1), 100);

        $query = Payout::with('creator:id,creator_id,name')
            ->latest('id');

        if ($request->filled('creator_id')) {
            $query->where('creator_id', $request->query('creator_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $payouts = $query->paginate($perPage);

        return response()->json([
            'data' => $payouts->items(),
            'meta' => [
                'current_page' => $payouts->currentPage(),
                'last_page' => $payouts->lastPage(),
                'per_page' => $payouts->perPage(),
                'total' => $payouts->total(),
                'min_amount' => Payout::MIN_AMOUNT,
                'max_amount' => Payout::MAX_AMOUNT,
            ],
        ]);
    }

    // Menampilkan riwayat pencairan milik Creator yang sedang login (read-only).
    public function mine(Request $request)
    {
        $subject = $request->attributes->get('jwt_subject');

        if (! is_string($subject) || trim($subject) === '') {
            return response()->json([
                'type' => 'https://example.com/problems/invalid-subject',
                'title' => 'Identitas tidak valid',
                'status' => 401,
                'detail' => 'Identitas Creator tidak ditemukan.',
            ], 401, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        $creatorId = CreatorIdentityMapping::query()
            ->where('keycloak_sub', $subject)
            ->value('creator_id');

        if (! is_string($creatorId)) {
            return response()->json([
                'type' => 'https://example.com/problems/creator-identity-not-mapped',
                'title' => 'Identitas Creator belum terdaftar',
                'status' => 403,
                'detail' => 'Akun Creator belum terhubung dengan identitas internal.',
            ], 403, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        $baseQuery = Payout::query()->where('creator_id', $creatorId);

        $payouts = (clone $baseQuery)
            ->orderByDesc('id')
            ->paginate($perPage);

        $totalPaid = (int) (clone $baseQuery)
            ->where('status', 'paid')
            ->sum('amount');

        $pendingCount = (int) (clone $baseQuery)
            ->where('status', 'pending')
            ->count();

        return response()->json([
            'data' => $payouts->getCollection()
                ->map(fn (Payout $payout) => [
                    'payout_id' => $payout->payout_id,
                    'amount' => $payout->amount,
                    'payment_method' => $payout->payment_method,
                    'status' => $payout->status,
                    'notes' => $payout->notes,
                    'paid_at' => $payout->paid_at?->toIso8601String(),
                    'created_at' => $payout->created_at?->toIso8601String(),
                ])
                ->values(),
            'meta' => [
                'current_page' => $payouts->currentPage(),
                'last_page' => $payouts->lastPage(),
                'per_page' => $payouts->perPage(),
                'total' => $payouts->total(),
                'total_paid' => $totalPaid,
                'pending_count' => $pendingCount,
                'min_amount' => Payout::MIN_AMOUNT,
                'max_amount' => Payout::MAX_AMOUNT,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'creator_id' => [
                'required',
                'string',
                'max:100',
                Rule::exists(Creator::class, 'creator_id'),
            ],
            'amount' => [
                'required',
                'integer',
                'min:' . Payout::MIN_AMOUNT,
                'max:' . Payout::MAX_AMOUNT,
            ],
            'payment_method' => ['required', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['pending', 'paid', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'amount.min' => 'Nominal pencairan minimal Rp ' . number_format(Payout::MIN_AMOUNT, 0, ',', '.') . '.',
            'amount.max' => 'Nominal pencairan maksimal Rp ' . number_format(Payout::MAX_AMOUNT, 0, ',', '.') . ' per transaksi.',
        ]);

        $status = $validated['status'] ?? 'pending';

        $payout = Payout::create([
            'payout_id' => 'PAY-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
            'creator_id' => $validated['creator_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
            'paid_at' => $status === 'paid' ? now() : null,
        ]);

        $payout->load('creator:id,creator_id,name');

        return response()->json([
            'message' => 'Pencairan dana berhasil dicatat.',
            'data' => $payout,
        ], 201);
    }

    public function show(string $payoutId)
    {
        $payout = Payout::with('creator:id,creator_id,name')
            ->where('payout_id', $payoutId)
            ->firstOrFail();

        return response()->json([
            'data' => $payout,
        ]);
    }

    public function update(Request $request, string $payoutId)
    {
        $payout = Payout::where('payout_id', $payoutId)->firstOrFail();

        $validated = $request->validate([
            'amount' => [
                'sometimes',
                'integer',
                'min:' . Payout::MIN_AMOUNT,
                'max:' . Payout::MAX_AMOUNT,
            ],
            'payment_method' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['pending', 'paid', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'amount.min' => 'Nominal pencairan minimal Rp ' . number_format(Payout::MIN_AMOUNT, 0, ',', '.') . '.',
            'amount.max' => 'Nominal pencairan maksimal Rp ' . number_format(Payout::MAX_AMOUNT, 0, ',', '.') . ' per transaksi.',
        ]);

        if (array_key_exists('status', $validated)) {
            $validated['paid_at'] = $validated['status'] === 'paid'
                ? ($payout->paid_at ?? now())
                : null;
        }

        $payout->update($validated);
        $payout->load('creator:id,creator_id,name');

        return response()->json([
            'message' => 'Data pencairan dana berhasil diperbarui.',
            'data' => $payout,
        ]);
    }
}