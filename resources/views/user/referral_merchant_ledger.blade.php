@extends('user.layout.NewUser')

@section('css')
<style>
    .referral-ledger-page { padding: 1.5rem; color: #1F2937; }
    .referral-ledger-page .card,
    .referral-ledger-page .card-body { color: #1F2937 !important; }
    .referral-ledger-page .table th { border-color: rgba(22, 163, 74, 0.2); color: #374151 !important; }
    .referral-ledger-page .table td { border-color: rgba(22, 163, 74, 0.12); color: #1F2937 !important; }
    .referral-ledger-page .text-muted { color: #6B7280 !important; }
    .back-link { color: #16A34A !important; font-weight: 600; margin-bottom: 1rem; display: inline-block; }
</style>
@endsection

@section('content')
<div class="referral-ledger-page page-content">
    <a href="{{ url('/user/referral-merchants') }}" class="back-link">&larr; Back to Referral Merchants</a>
    <h5 class="page-title">{{ $title }}</h5>

    <div class="pro-card card">
        <div class="card-header">Successful transactions only (PayIn)</div>
        <div class="card-body">
            @if($list->isEmpty())
                <p class="text-muted mb-0">No successful transactions yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover pro-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>UTR / Ref</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($list as $index => $row)
                            <tr>
                                <td>{{ $list->firstItem() + $index }}</td>
                                <td>{{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('M d, Y H:i') : '-' }}</td>
                                <td>{{ $row->transaction_id ?? '-' }}</td>
                                <td>₹ {{ number_format((float)($row->amount ?? 0), 2) }}</td>
                                <td>{{ $row->data1 ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $list->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
