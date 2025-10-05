@extends('layouts.app')

@section('page_title', 'Finance Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <select id="reportType" class="form-select" style="width: 180px;">
            <option value="profit" selected>Profit</option>
            <option value="neraca">Neraca</option>
        </select>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-funnel me-1"></i> Filter by
        </button>
        <button class="btn btn-primary">
            <i class="bi bi-download me-1"></i> Export to CSV
        </button>
    </div>
</div>

{{-- Profit & Loss Section --}}
<div id="profitSection">
    <h5 class="fw-bold mb-3">Profit and Loss Statement</h5>
    <table class="table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-end">Total Amount (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Income</td>
                <td class="text-end">-</td>
            </tr>
            <tr>
                <td>Operational Costs</td>
                <td class="text-end">55,000</td>
            </tr>
            <tr class="fw-bold">
                <td>Profit (Loss)</td>
                <td class="text-end">(55,000)</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- Neraca Section --}}
<div id="neracaSection" style="display: none;">
    <h5 class="fw-bold mb-3">Neraca</h5>

    <h6 class="fw-bold">Assets</h6>
    <table class="table mb-4">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-end">Total Amount (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Cash</td>
                <td class="text-end">773,000</td>
            </tr>
            <tr>
                <td>Inventory</td>
                <td class="text-end">718,000</td>
            </tr>
            <tr class="fw-bold">
                <td>Total Assets</td>
                <td class="text-end">(718,000)</td>
            </tr>
        </tbody>
    </table>

    <h6 class="fw-bold">Equity</h6>
    <table class="table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-end">Total Amount (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Initial Capital</td>
                <td class="text-end">773,000</td>
            </tr>
            <tr>
                <td>Less Current Year Losses</td>
                <td class="text-end">55,000</td>
            </tr>
            <tr class="fw-bold">
                <td>Total Equity</td>
                <td class="text-end">(718,000)</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    const reportType = document.getElementById('reportType');
    const profitSection = document.getElementById('profitSection');
    const neracaSection = document.getElementById('neracaSection');

    reportType.addEventListener('change', () => {
        if (reportType.value === 'neraca') {
            profitSection.style.display = 'none';
            neracaSection.style.display = 'block';
        } else {
            profitSection.style.display = 'block';
            neracaSection.style.display = 'none';
        }
    });
</script>
@endsection
