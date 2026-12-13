@php
    $attempts = $serviceRequest->dispatchAttempts->sortBy('id')->values();
    $acceptedOffer = $attempts->last(fn ($attempt) => $attempt->status === 'accepted');
    $currentOffer = $attempts->last(fn ($attempt) => $attempt->status === 'offered' && $attempt->expires_at?->isFuture());
    $shopName = fn ($attempt) => $attempt?->mechanic?->mechanicProfile?->shop_name ?? 'Mechanic shop unavailable';
    $statusText = [
        'offered' => 'Awaiting response', 'accepted' => 'Accepted',
        'declined' => 'Declined', 'expired' => 'No response', 'cancelled' => 'Cancelled',
    ];
@endphp
<style>
.fm-dispatch-history {margin:20px 0;padding:18px;border:1px solid #e5e7eb;border-radius:14px;background:#fff;min-width:0}
.fm-dispatch-history h3 {margin:0 0 5px;font-size:17px;font-weight:750}
.fm-dispatch-history p,.fm-dispatch-history small {color:#64748b;font-size:12px;line-height:1.6}
.fm-dispatch-current {padding:12px;background:#f8fafc;border-radius:10px;margin:14px 0;overflow-wrap:anywhere}
.fm-dispatch-current strong,.fm-dispatch-current small {display:block}
.fm-dispatch-list {list-style:none;padding:0;margin:14px 0}
.fm-dispatch-item {display:flex;align-items:flex-start;gap:10px;padding:12px 0;border-bottom:1px solid #e5e7eb}
.fm-dispatch-number {display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#f1f5f9;flex:none;font-size:12px;font-weight:700}
.fm-dispatch-info {flex:1;min-width:0;overflow-wrap:anywhere}
.fm-dispatch-info strong,.fm-dispatch-info small {display:block}
.fm-dispatch-state {font-size:11px;font-weight:700;border-radius:20px;padding:5px 8px;background:#f1f5f9;color:#475569;text-align:center}
.fm-dispatch-state.accepted {background:#dcfce7;color:#166534}
.fm-dispatch-state.declined {background:#fee2e2;color:#991b1b}
.fm-dispatch-state.offered {background:#fef3c7;color:#92400e}
.fm-dispatch-retry {padding:16px;border:1px solid #fecaca;background:#fffafa;border-radius:12px}
.fm-dispatch-actions {display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
@@media(max-width:600px){.fm-dispatch-history{padding:12px}.fm-dispatch-item{flex-wrap:wrap}.fm-dispatch-actions .btn{width:100%;justify-content:center}}
</style>
<section class="fm-dispatch-history" aria-label="Dispatch tracking">
    <h3>Dispatch Tracking</h3>
    <p>See which mechanic shops received your request.</p>
    <div class="fm-dispatch-current">
        @if($acceptedOffer)
            <small>Accepted by</small>
            <strong>{{ $shopName($acceptedOffer) }}</strong>
        @elseif($isWaiting && !$isExpired && $currentOffer)
            <small>Currently contacted shop</small>
            <strong>{{ $shopName($currentOffer) }}</strong>
            <small>Waiting for shop response</small>
        @elseif($isWaiting && !$isExpired)
            <strong>Searching for another qualified shop</strong>
        @elseif($isExpired)
            <strong>Search ended without an accepted offer</strong>
        @elseif($serviceRequest->mechanic_id)
            <small>Assigned shop</small>
            <strong>{{ $serviceRequest->mechanic?->mechanicProfile?->shop_name ?? 'Assigned mechanic shop' }}</strong>
        @else
            <strong>Search is no longer active</strong>
        @endif
    </div>
    <strong>Shop Transfer History</strong>
    <ol class="fm-dispatch-list">
        @forelse($attempts as $attempt)
            @php
                $state = $attempt->status;
                if ($state === 'offered' && ($isExpired || !$attempt->expires_at || $attempt->expires_at->lte(now()))) {
                    $state = 'expired';
                }
            @endphp
            <li class="fm-dispatch-item">
                <span class="fm-dispatch-number">{{ $loop->iteration }}</span>
                <div class="fm-dispatch-info">
                    <strong>{{ $shopName($attempt) }}</strong>
                    <small>{{ $loop->first ? 'Request sent' : 'Request transferred' }}: {{ $attempt->created_at?->timezone('Asia/Manila')->format('M d, h:i:s A') }}</small>
                    @if($attempt->responded_at)
                        <small>Responded: {{ $attempt->responded_at->timezone('Asia/Manila')->format('M d, h:i:s A') }}</small>
                    @endif
                    @if($attempt->distance_km !== null)
                        <small>{{ number_format((float) $attempt->distance_km, 2) }} km away</small>
                    @endif
                </div>
                <span class="fm-dispatch-state {{ $state }}">{{ $statusText[$state] ?? ucfirst($state) }}</span>
            </li>
        @empty
            <li><p>No shops contacted yet.</p></li>
        @endforelse
    </ol>
    <small>{{ $attempts->pluck('mechanic_id')->unique()->count() }} mechanic shop(s) contacted</small>
</section>
