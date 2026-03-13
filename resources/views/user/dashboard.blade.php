@extends('user.layout.NewUser')

@section('css')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    /* Dashboard - Professional light theme */
    .page-content {
        --primary-500: #16A34A;
        --primary-600: #15803D;
        --primary-700: #166534;
        --primary-100: #DCFCE7;
        --primary-orange: #16A34A;
        --white: #FFFFFF;
        --cream: #F0FDF4;
        --text-dark: #1F2937;
        --text-light: #6B7280;
        --border-color: rgba(22, 163, 74, 0.2);
        --card-shadow: 0 2px 8px rgba(0,0,0,0.06), 0 4px 14px rgba(22, 163, 74, 0.06);
    }
    
    .page-content {
        background: #F7FBF8;
        padding: 1.75rem !important;
        min-height: 100vh;
        position: relative;
    }
    .page-content::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 280px;
        background: linear-gradient(180deg, rgba(22, 163, 74, 0.06) 0%, transparent 100%);
        pointer-events: none;
    }
    .page-content > * { position: relative; z-index: 1; }
    
    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        background: var(--white);
        border-radius: 14px;
        padding: 1.25rem;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-500);
        border: 1px solid rgba(22, 163, 74, 0.15);
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(22, 163, 74, 0.2);
        border-color: rgba(22, 163, 74, 0.4);
    }
    
    .stat-card.success { border-left-color: #10B981; }
    .stat-card.danger { border-left-color: #EF4444; }
    .stat-card.warning { border-left-color: #F59E0B; }
    .stat-card.info { border-left-color: var(--primary-500); }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        background: rgba(22, 163, 74, 0.1);
        border: 2px solid var(--primary-500);
    }
    
    .stat-card.success .stat-icon { background: rgba(16, 185, 129, 0.12); border-color: #10B981; }
    .stat-card.danger .stat-icon { background: rgba(239, 68, 68, 0.12); border-color: #EF4444; }
    .stat-card.warning .stat-icon { background: rgba(245, 158, 11, 0.12); border-color: #F59E0B; }
    
    .stat-label {
        font-size: 0.875rem;
        color: var(--text-light);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .stat-value {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.25rem;
    }
    
    .stat-change {
        font-size: 0.75rem;
        color: var(--primary-500);
    }
    
    /* Chart Section - White cards */
    .chart-section .card-body { padding: 1.5rem !important; }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--primary-500);
    }
    
    .chart-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    .chart-container {
        position: relative;
        height: 350px;
    }
    
    /* Wallet Section */
    .wallet-card .card-body { padding: 1.5rem 1.5rem !important; }
    .wallet-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
    }
    
    .wallet-item h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: var(--text-dark);
    }
    
    .wallet-item p {
        font-size: 0.875rem;
        color: var(--text-light);
    }
    
    /* Transaction Table */
    .transactions-card {
        background: var(--white);
        border-radius: 14px;
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        border: 1px solid rgba(22, 163, 74, 0.15);
    }
    
    .transactions-card h5 {
        color: var(--text-dark);
    }
    
    .table-modern {
        font-size: 0.875rem;
        color: var(--text-dark);
    }
    
    .table-modern thead th {
        background: var(--primary-100);
        color: var(--primary-700);
        font-weight: 700;
        padding: 0.75rem;
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table-modern tbody td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-dark);
    }
    
    .badge-success { background: var(--primary-500); color: white; }
    .badge-danger { background: #EF4444; color: white; }
    .badge-warning { background: #F59E0B; color: #1F2937; }
    
    .page-content .btn-primary {
        background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
        border: none;
        box-shadow: 0 2px 10px rgba(22, 163, 74, 0.35);
    }
    .page-content .btn-primary:hover {
        background: linear-gradient(135deg, #15803D 0%, #166534 100%);
        box-shadow: 0 4px 16px rgba(22, 163, 74, 0.4);
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .chart-container {
            height: 250px;
        }
    }
</style>
@endsection

@section('content')
<div class="page-content">

    <!-- Welcome Message -->
    @if (setting('welcome') != '')
    <div class="alert alert-info mb-4">
        <i data-lucide="megaphone" style="width:20px; height:20px; color: var(--primary-600);"></i>
        <strong>{{ setting('welcome') }}</strong>
    </div>
    @endif

    <!-- API Credentials Card -->
    <div class="pro-card card mb-4">
        <div class="card-header d-flex align-items-center">
            <i data-lucide="key" style="width: 22px; height: 22px; color: var(--primary-600); margin-right: 0.5rem;"></i>
            <span>Your API Credentials</span>
        </div>
        <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <!-- User ID -->
            <div class="filter-bar">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                    <label style="font-size: 0.875rem; color: var(--text-light); font-weight: 600;">User ID</label>
                    <button onclick="copyToClipboard('userid', '{{ user('userid') }}')" style="background: transparent; border: none; cursor: pointer; color: var(--primary-600); padding: 0.25rem;">
                        <i data-lucide="copy" style="width: 16px; height: 16px;"></i>
                    </button>
                </div>
                <div style="display: flex; align-items: center;">
                    <input type="text" id="userid" value="{{ user('userid') }}" readonly style="flex: 1; background: white; border: 1px solid rgba(22, 163, 74, 0.25); border-radius: 8px; padding: 0.75rem; color: var(--text-dark); font-weight: 600; font-family: monospace; font-size: 0.95rem;">
                </div>
            </div>

            <!-- API Token -->
            <div class="filter-bar">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                    <label style="font-size: 0.875rem; color: var(--text-light); font-weight: 600;">API Token</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="toggleTokenVisibility()" style="background: transparent; border: none; cursor: pointer; color: var(--primary-600); padding: 0.25rem;">
                            <i data-lucide="eye" id="eye-icon" style="width: 16px; height: 16px;"></i>
                        </button>
                        <button onclick="copyToClipboard('token', '{{ user('token') }}')" style="background: transparent; border: none; cursor: pointer; color: var(--primary-600); padding: 0.25rem;">
                            <i data-lucide="copy" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
                <div style="display: flex; align-items: center;">
                    <input type="password" id="token" value="{{ user('token') }}" readonly style="flex: 1; background: white; border: 1px solid rgba(22, 163, 74, 0.25); border-radius: 8px; padding: 0.75rem; color: var(--text-dark); font-weight: 600; font-family: monospace; font-size: 0.95rem;">
                </div>
            </div>
        </div>

        <!-- Important Note -->
        <div style="background: rgba(22, 163, 74, 0.08); border-left: 4px solid var(--primary-500); padding: 1rem 1.25rem; margin-top: 1.5rem; border-radius: 8px;">
            <div style="display: flex; align-items: start;">
                <i data-lucide="alert-triangle" style="width: 18px; height: 18px; color: var(--primary-600); margin-right: 0.75rem; flex-shrink: 0; margin-top: 0.125rem;"></i>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-dark); line-height: 1.5;">
                    <strong style="color: var(--primary-600);">Security Notice:</strong> Never share your API credentials with anyone. Keep them secure and use them only in your server-side code. View the <a href="/user/pgdocs" style="color: var(--primary-600); text-decoration: underline; font-weight: 600;">API Documentation</a> for integration details.
                </p>
            </div>
        </div>
        </div>
    </div>

    <!-- Wallet Balances Card -->
    <div class="pro-card card wallet-card mb-4">
        <div class="card-header">💰 Your Wallet Balances</div>
        <div class="card-body">
        <div class="wallet-grid">
            <div class="wallet-item">
                <h3>₹{{ number_format($currentPayinWallet ?? 0, 2) }}</h3>
                <p>Pay-in Wallet</p>
                </div>
            <div class="wallet-item">
                <h3>₹{{ number_format($currentPayoutWallet ?? 0, 2) }}</h3>
                <p>Pay-out Wallet</p>
                    </div>
            <div class="wallet-item">
                <h3>₹{{ number_format($currentHoldWallet ?? 0, 2) }}</h3>
                <p>Hold Wallet</p>
            </div>
        </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card success">
            <div class="stat-icon">
                <i data-lucide="trending-up" style="width:24px; height:24px; color: #16A34A;"></i>
                        </div>
            <div class="stat-label">Total Successful Pay-in</div>
            <div class="stat-value">₹{{ number_format($totalPayinSuccess ?? 0, 2) }}</div>
                    </div>
        
        <div class="stat-card info">
            <div class="stat-icon">
                <i data-lucide="arrow-down-circle" style="width:24px; height:24px; color: #16A34A;"></i>
                        </div>
            <div class="stat-label">Total Successful Pay-out</div>
            <div class="stat-value">₹{{ number_format($totalPayoutSuccess ?? 0, 2) }}</div>
                    </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i data-lucide="activity" style="width:24px; height:24px; color: #F59E0B;"></i>
            </div>
            <div class="stat-label">Today's Successful</div>
            <div class="stat-value">{{ $tsuccesscount ?? 0 }}</div>
        </div>

                    <div class="stat-card">
            <div class="stat-icon">
                <i data-lucide="clock" style="width:24px; height:24px; color: #16A34A;"></i>
                        </div>
            <div class="stat-label">Today's Pending</div>
            <div class="stat-value">{{ $tpendingcount ?? 0 }}</div>
                        </div>
                    </div>

    <!-- Payin Analytics Section -->
    <div class="pro-card card chart-section mb-4">
        <div class="card-header">📊 Pay-in Analytics</div>
        <div class="card-body">
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-top: 1rem;">
            <div class="stat-card success">
                <div class="stat-icon">
                    <i data-lucide="calendar" style="width:24px; height:24px; color: #16A34A;"></i>
                </div>
                <div class="stat-label">Today Pay-in</div>
                <div class="stat-value">₹{{ number_format($todayPayin ?? 0, 2) }}</div>
                <div class="stat-change">{{ number_format($todayPayin ?? 0, 0) }}</div>
            </div>
            
            <div class="stat-card info">
                <div class="stat-icon">
                    <i data-lucide="calendar-clock" style="width:24px; height:24px; color: #16A34A;"></i>
                </div>
                <div class="stat-label">Yesterday Pay-in</div>
                <div class="stat-value">₹{{ number_format($yesterdayPayin ?? 0, 2) }}</div>
                <div class="stat-change">{{ number_format($yesterdayPayin ?? 0, 0) }}</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-icon">
                    <i data-lucide="calendar-days" style="width:24px; height:24px; color: #16A34A;"></i>
                </div>
                <div class="stat-label">Weekly Pay-in (7 Days)</div>
                <div class="stat-value">₹{{ number_format($weeklyPayin ?? 0, 2) }}</div>
                <div class="stat-change">{{ number_format($weeklyPayin ?? 0, 0) }}</div>
            </div>
            
            <div class="stat-card info">
                <div class="stat-icon">
                    <i data-lucide="calendar-range" style="width:24px; height:24px; color: #16A34A;"></i>
                </div>
                <div class="stat-label">Monthly Pay-in</div>
                <div class="stat-value">₹{{ number_format($monthlyPayin ?? 0, 2) }}</div>
                <div class="stat-change">{{ number_format($monthlyPayin ?? 0, 0) }}</div>
            </div>
        </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-3">
        <!-- Last 7 Days Trend -->
        <div class="col-md-8">
            <div class="chart-section">
                <div class="chart-header">
                    <h6 class="chart-title">📈 Last 7 Days Transaction Trend</h6>
                </div>
                <div class="chart-container">
                    <canvas id="weeklyTrendChart"></canvas>
                </div>
                        </div>
                    </div>

        <!-- Transaction Distribution -->
        <div class="col-md-4">
            <div class="chart-section">
                <div class="chart-header">
                    <h6 class="chart-title">📊 Transaction Distribution</h6>
                </div>
                <div class="chart-container">
                    <canvas id="distributionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

    <!-- Monthly Volume Chart -->
    <div class="chart-section">
        <div class="chart-header">
            <h6 class="chart-title">💹 Monthly Transaction Volume (Last 6 Months)</h6>
        </div>
        <div class="chart-container">
            <canvas id="monthlyVolumeChart"></canvas>
        </div>
                </div>

    <!-- Recent Transactions Table -->
    <div class="pro-card card transactions-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Recent Transactions</span>
            <a href="/user/payin_report" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
        <div class="table-responsive">
            <table class="table table-modern pro-table table-hover">
                            <thead>
                                <tr>
                        <th>Transaction ID</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                    @forelse($recentTransactions as $txn)
                    <tr>
                        <td><strong>{{ $txn->transaction_id }}</strong></td>
                        <td>
                            <span class="badge {{ $txn->type == 'PayIn' ? 'badge-success' : 'badge-warning' }}">
                                {{ $txn->type }}
                            </span>
                        </td>
                        <td><strong>₹{{ number_format($txn->amount, 2) }}</strong></td>
                        <td>
                            @if($txn->status == 1)
                                <span class="badge badge-success">Success</span>
                            @elseif($txn->status == 2)
                                <span class="badge badge-danger">Failed</span>
                                        @else
                                <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                        <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('M d, Y h:i A') }}</td>
                                </tr>
                                @empty
                                <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i data-lucide="inbox" style="width:48px; height:48px; opacity:0.3;"></i>
                            <p class="mt-2 mb-0">No transactions found</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
        </div>
    </div>

</div>
@endsection

@section('js')
<script>
// Chart data from Laravel
const last7DaysData = @json($last7DaysData);
const monthlyData = @json($monthlyVolumeData);
const monthLabels = @json($months);

// Initialize charts
document.addEventListener('DOMContentLoaded', function() {
    // Weekly Trend Chart (Line)
    const weeklyCtx = document.getElementById('weeklyTrendChart');
    if (weeklyCtx) {
        new Chart(weeklyCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: last7DaysData.dates,
                datasets: [
                    {
                        label: 'Pay-in Success',
                        data: last7DaysData.payinSuccess,
                        borderColor: '#16A34A',
                        backgroundColor: 'rgba(22, 163, 74, 0.2)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    },
                    {
                        label: 'Pay-out Success',
                        data: last7DaysData.payoutSuccess,
                        borderColor: '#A78BFA',
                        backgroundColor: 'rgba(167, 139, 250, 0.2)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#1F2937'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#1F2937',
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        },
                        grid: {
                            color: 'rgba(22, 163, 74, 0.12)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#1F2937'
                        },
                        grid: {
                            color: 'rgba(22, 163, 74, 0.12)'
                        }
                    }
                }
            }
        });
    }

    // Distribution Chart (Doughnut)
    const distCtx = document.getElementById('distributionChart');
    if (distCtx) {
        const totalSuccess = {{ $tsuccesscount ?? 0 }};
        const totalPending = {{ $tpendingcount ?? 0 }};
        const totalFailed = {{ $tfailedcount ?? 0 }};
        
        new Chart(distCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Success', 'Pending', 'Failed'],
                datasets: [{
                    data: [totalSuccess, totalPending, totalFailed],
                    backgroundColor: [
                        '#16A34A',
                        '#A78BFA',
                        '#C4B5FD'
                    ],
                    borderColor: '#1F1F1F',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#1F2937'
                        }
                    }
                }
            }
        });
    }

    // Monthly Volume Chart (Bar)
    const monthlyCtx = document.getElementById('monthlyVolumeChart');
    if (monthlyCtx) {
        const payinData = monthlyData.map(item => item.payin);
        const payoutData = monthlyData.map(item => item.payout);
        
        new Chart(monthlyCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Pay-in',
                        data: payinData,
                        backgroundColor: '#16A34A',
                        borderRadius: 6,
                        borderColor: '#15803D',
                        borderWidth: 1
                    },
                    {
                        label: 'Pay-out',
                        data: payoutData,
                        backgroundColor: '#A78BFA',
                        borderRadius: 6,
                        borderColor: '#16A34A',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#1F2937'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#1F2937',
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        },
                        grid: {
                            color: 'rgba(22, 163, 74, 0.12)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#1F2937'
                        },
                        grid: {
                            color: 'rgba(22, 163, 74, 0.12)'
                        }
                    }
                }
            }
        });
    }

    // API Credentials Functions - Define globally
    window.toggleTokenVisibility = function() {
        const tokenInput = document.getElementById('token');
        const eyeIcon = document.getElementById('eye-icon');
        
        
        if (tokenInput && eyeIcon) {
            if (tokenInput.type === 'password') {
                tokenInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                tokenInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            
            // Re-render icons if lucide is available
            setTimeout(function() {
                if (typeof lucide !== 'undefined' && lucide.createIcons) {
                    lucide.createIcons();
                }
            }, 10);
        }
    }

    window.copyToClipboard = function(fieldId, value) {
        // Create temporary input
        const tempInput = document.createElement('input');
        tempInput.value = value;
        document.body.appendChild(tempInput);
        
        // Select and copy
        tempInput.select();
        tempInput.setSelectionRange(0, 99999); // For mobile devices
        
        try {
            document.execCommand('copy');
            
            // Show success message using SweetAlert if available
            if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
                    text: fieldId === 'userid' ? 'User ID copied to clipboard' : 'API Token copied to clipboard',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'colored-toast'
                    }
                });
            } else {
                alert(fieldId === 'userid' ? 'User ID copied!' : 'API Token copied!');
            }
        } catch (err) {
            console.error('Failed to copy:', err);
            alert('Failed to copy. Please select and copy manually.');
        }
        
        // Remove temporary input
        document.body.removeChild(tempInput);
    }
    });
</script>
@endsection
