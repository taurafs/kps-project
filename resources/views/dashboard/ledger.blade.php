@extends('layouts.app')

@section('page_title', 'Account Ledger')


@section('content')
<div class="container py-4">

    {{-- HEADER + FILTER BAR --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <select class="form-select" style="width: 180px;">
                <option selected>All Categories</option>
                <option>Building Material</option>
                <option>Operational Costs</option>
                <option>Inventory Supplies</option>
                <option>Cash</option>
            </select>
        </div>

        <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary">
            <i class="bi bi-funnel me-1"></i> Filter by
        </button>
        <button class="btn btn-primary">
            <i class="bi bi-download me-1"></i> Export to CSV
        </button>
    </div>
    </div>

    {{-- TABLE --}}
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Account Code</th>
                    <th>Account Name</th>
                    <th>Debit (Rp)</th>
                    <th>Credit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>23-Mar-2020</td>
                    <td>511</td>
                    <td>Building Material</td>
                    <td>530,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>23-Mar-2020</td>
                    <td>414</td>
                    <td>Cash</td>
                    <td>-</td>
                    <td>530,000</td>
                </tr>
                <tr>
                    <td>23-Mar-2020</td>
                    <td>113</td>
                    <td>Inventory Supplies</td>
                    <td>18,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>23-Mar-2020</td>
                    <td>414</td>
                    <td>Cash</td>
                    <td>-</td>
                    <td>18,000</td>
                </tr>
                <tr>
                    <td>10-Apr-2020</td>
                    <td>512</td>
                    <td>Operating Costs</td>
                    <td>25,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>10-Apr-2020</td>
                    <td>414</td>
                    <td>Cash</td>
                    <td>-</td>
                    <td>25,000</td>
                </tr>
                <tr>
                    <td>08-May-2020</td>
                    <td>311</td>
                    <td>Operating Costs</td>
                    <td>30,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>08-May-2020</td>
                    <td>113</td>
                    <td>Inventory Supplies</td>
                    <td>-</td>
                    <td>30,000</td>
                </tr>
                <tr>
                    <td>12-May-2020</td>
                    <td>113</td>
                    <td>Inventory Supplies</td>
                    <td>200,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>12-May-2020</td>
                    <td>414</td>
                    <td>Cash</td>
                    <td>-</td>
                    <td>200,000</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="small text-muted">Showing 1 to 10 of 97</div>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>

</div>

@push('styles')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .table thead th {
        font-weight: 600;
    }
</style>
@endpush
@endsection