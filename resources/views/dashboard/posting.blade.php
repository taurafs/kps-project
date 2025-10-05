@extends('layouts.app')

@section('page_title', 'Posting')

@section('content')
<div class="d-flex">
  {{-- Sidebar --}}
  @include('components.sidebar')

  {{-- Main Content --}}
  <div class="flex-grow-1 p-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold mb-0">Posting</h4>
      <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
          <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            All Categories
          </button>
          <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
            <li><a class="dropdown-item" href="#">All Categories</a></li>
            <li><a class="dropdown-item" href="#">Cash Account</a></li>
            <li><a class="dropdown-item" href="#">Inventory Account</a></li>
          </ul>
        </div>

        <button class="btn btn-outline-secondary">
          <i class="bi bi-funnel"></i> Filter by
        </button>
        <button class="btn btn-primary">
          Export to CSV
        </button>   
      </div>
    </div>

    {{-- Cash Account Ledger --}}
    <div class="mb-5">
      <h6 class="fw-bold">
        <i class="bi bi-journal-text me-1"></i> Cash Account Ledger - 411
      </h6>
      <table class="table table-sm align-middle mt-2">
        <thead class="table-light">
          <tr>
            <th style="width: 15%">Date</th>
            <th style="width: 35%">Description</th>
            <th style="width: 15%">Debit (Rp)</th>
            <th style="width: 15%">Credit (Rp)</th>
            <th style="width: 20%">Balance (Rp)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>23-Mar-2020</td>
            <td>Building Material</td>
            <td>-</td>
            <td>530,000</td>
            <td>530,000</td>
          </tr>
          <tr>
            <td>23-Mar-2020</td>
            <td>Inventory Supplies</td>
            <td>-</td>
            <td>18,000</td>
            <td>548,000</td>
          </tr>
          <tr>
            <td>10-Apr-2020</td>
            <td>Inventory Supplies</td>
            <td>-</td>
            <td>25,000</td>
            <td>573,000</td>
          </tr>
          <tr>
            <td>12-May-2020</td>
            <td>Operating Costs</td>
            <td>-</td>
            <td>200,000</td>
            <td>773,000</td>
          </tr>
        </tbody>
      </table>
    </div>

    {{-- Inventory Account Ledger --}}
    <div>
      <h6 class="fw-bold">
        <i class="bi bi-journal-text me-1"></i> Inventory Account Ledger - 511
      </h6>
      <table class="table table-sm align-middle mt-2">
        <thead class="table-light">
          <tr>
            <th style="width: 15%">Date</th>
            <th style="width: 35%">Description</th>
            <th style="width: 15%">Debit (Rp)</th>
            <th style="width: 15%">Credit (Rp)</th>
            <th style="width: 20%">Balance (Rp)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>23-Mar-2020</td>
            <td>Purchase Inventory</td>
            <td>530,000</td>
            <td>-</td>
            <td>530,000</td>
          </tr>
          <tr>
            <td>23-Mar-2020</td>
            <td>Use of Inventory</td>
            <td>18,000</td>
            <td>-</td>
            <td>548,000</td>
          </tr>
          <tr>
            <td>08-May-2020</td>
            <td>Purchase Inventory</td>
            <td>-</td>
            <td>30,000</td>
            <td>518,000</td>
          </tr>
          <tr>
            <td>12-May-2020</td>
            <td>Purchase Inventory</td>
            <td>200,000</td>
            <td>-</td>
            <td>718,000</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
