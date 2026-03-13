@extends('user.layout.NewUser')

@section('css')
<style>
    .referral-page { padding: 1.5rem; max-width: 900px; margin: 0 auto; }
    .referral-page h4 { color: var(--text-dark); font-weight: 700; }
    .referral-page .referral-mini { font-size: 0.875rem; }
    .referral-page .table { color: var(--text-dark); }
    .referral-page .table th { border-color: rgba(22, 163, 74, 0.2); font-weight: 600; }
    .referral-page .table td { border-color: rgba(22, 163, 74, 0.12); }
    .referral-page .empty-state { text-align: center; padding: 2rem; color: var(--text-light); }
    .referral-page .card-body { color: #1F2937 !important; }
    .referral-page .referral-mini { color: #6B7280 !important; }
    .referral-page .referral-mini strong { color: #1F2937 !important; }
    .referral-page .btn-outline-secondary { color: #374151 !important; border-color: #D1D5DB; }
    .referral-page .btn-outline-secondary:hover { color: #1F2937 !important; background-color: #F3F4F6; }

    /* Action buttons – PayIn / PayOut / Transactions */
    .referral-page .action-btns { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; }
    .referral-page .action-btn {
        display: inline-flex; align-items: center; gap: 0.35rem;
        padding: 0.4rem 0.85rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600;
        text-decoration: none; border: none; transition: transform 0.2s ease, box-shadow 0.2s ease;
        color: #ffffff !important;
    }
    .referral-page .action-btn:hover { transform: translateY(-2px); text-decoration: none; color: #ffffff !important; }
    .referral-page .action-btn.payin-btn {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff !important; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.35);
    }
    .referral-page .action-btn.payin-btn:hover { box-shadow: 0 4px 14px rgba(5, 150, 105, 0.45); color: #ffffff !important; }
    .referral-page .action-btn.payout-btn {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff !important; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
    }
    .referral-page .action-btn.payout-btn:hover { box-shadow: 0 4px 14px rgba(37, 99, 235, 0.45); color: #ffffff !important; }
    .referral-page .action-btn.ledger-btn {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        color: #ffffff !important; box-shadow: 0 2px 8px rgba(22, 163, 74, 0.35);
    }
    .referral-page .action-btn.ledger-btn:hover { box-shadow: 0 4px 14px rgba(22, 163, 74, 0.45); color: #ffffff !important; }
    .referral-page .action-btn .icon,
    .referral-page .action-btn .btn-text { display: inline-flex; flex-shrink: 0; color: #ffffff !important; }
    .referral-page .action-btn svg { stroke: #ffffff; color: #ffffff; }
</style>
@endsection

@section('content')
<div class="referral-page page-content">
    <h5 class="page-title">My referral merchants</h5>

    <div class="pro-card card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
            <h6 class="mb-0" style="color: var(--text-dark); font-weight: 700;">Referred merchants</h6>
            <div class="referral-mini text-muted small d-flex flex-wrap align-items-center">
                <form method="get" action="{{ url('/user/referral-merchants') }}" class="form-inline mr-3 mb-0">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by ID, name, email…" value="{{ old('search', $search ?? '') }}" style="max-width: 200px;">
                    <button type="submit" class="btn btn-sm btn-success ml-1">Search</button>
                </form>
                <span class="mr-2">Code: <strong id="referralCodeDisplay">{{ $referralCode }}</strong></span>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="copyLinkBtn" title="Copy share link" data-share-url="{{ $shareUrl }}">Copy link</button>
            </div>
        </div>
        <div class="card-body">
            @if($list->isEmpty())
                <div class="empty-state">{{ ($search ?? '') !== '' ? 'No referred merchants match your search.' : 'No referred merchants yet.' }}</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover pro-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Merchant ID</th>
                                <th>Name</th>
                                <th>Email / Mobile</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($list as $index => $u)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $u->userid ?? '-' }}</td>
                                <td>{{ $u->name ?? '-' }}</td>
                                <td>{{ $u->email ?? $u->mobile ?? '-' }}</td>
                                <td>{{ $u->created_at ? \Carbon\Carbon::parse($u->created_at)->format('M d, Y') : '-' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ url('/user/referral-merchants/' . urlencode($u->userid) . '/payin-report') }}" class="action-btn payin-btn" title="View PayIn report"><i data-lucide="arrow-down-to-line" class="icon" width="14" height="14"></i><span class="btn-text">PayIn</span></a>
                                        <a href="{{ url('/user/referral-merchants/' . urlencode($u->userid) . '/payout-report') }}" class="action-btn payout-btn" title="View PayOut report"><i data-lucide="arrow-up-from-line" class="icon" width="14" height="14"></i><span class="btn-text">PayOut</span></a>
                                        <a href="{{ url('/user/referral-merchants/' . urlencode($u->userid) . '/ledger') }}" class="action-btn ledger-btn" title="View transactions"><i data-lucide="list-ordered" class="icon" width="14" height="14"></i><span class="btn-text">Transactions</span></a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('copyLinkBtn');
    if (btn) {
        var url = (btn.getAttribute('data-share-url') || '').trim();
        btn.addEventListener('click', function() {
            if (url && navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function() {
                    btn.textContent = 'Copied!';
                    setTimeout(function() { btn.textContent = 'Copy link'; }, 2000);
                });
            }
        });
    }
    if (typeof lucide !== 'undefined') lucide.createIcons();
});
</script>
@endsection
