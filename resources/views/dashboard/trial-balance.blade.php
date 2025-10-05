@extends('layouts.app')

@section('page_title', 'Trial Balance')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <select class="form-select">
      <option>All Categories</option>
      <!-- Tambahkan kategori lain jika perlu -->
    </select>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-outline-secondary">
      <i class="bi bi-funnel"></i> Filter by
    </button>
    <button class="btn btn-primary">
      Export to CSV
    </button>
  </div>
</div>

<table class="table table-borderless align-middle">
  <thead>
    <tr>
      <th>Account</th>
      <th>Debit (Rp)</th>
      <th>Credit (Rp)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>414</td>
      <td>-</td>
      <td>773,000</td>
    </tr>
    <tr>
      <td>511</td>
      <td>748,000</td>
      <td>30,000</td>
    </tr>
    <tr>
      <td>512</td>
      <td>55,000</td>
      <td>-</td>
    </tr>
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <td>Total</td>
      <td>803,000</td>
      <td>803,000</td>
    </tr>
  </tfoot>
</table>

<div class="d-flex justify-content-between align-items-center mt-3">
  <div>
    <select class="form-select form-select-sm" style="width: 80px;">
      <option>1</option>
      <!-- page options -->
    </select>
  </div>
  <small>Showing 1 to 10 of 97</small>
</div>
@endsection
