@extends('layouts.app')

@section('page_title', 'Account Code Recommender')

@section('content')
<div class="container py-4">

    {{-- STEP INDICATOR --}}
    <div class="steps mb-5 d-flex justify-content-center gap-4">
        <div class="text-center">
            <div class="step-number {{ $step == 1 ? 'bg-primary text-white' : 'bg-light text-secondary' }}">
                1
            </div>
            <div class="small mt-2 {{ $step == 1 ? 'fw-bold text-primary' : 'text-muted' }}">Upload File</div>
        </div>
        <div class="text-center">
            <div class="step-number {{ $step == 2 ? 'bg-primary text-white' : 'bg-light text-secondary' }}">
                2
            </div>
            <div class="small mt-2 {{ $step == 2 ? 'fw-bold text-primary' : 'text-muted' }}">Processing</div>
        </div>
        <div class="text-center">
            <div class="step-number {{ $step == 3 ? 'bg-primary text-white' : 'bg-light text-secondary' }}">
                3
            </div>
            <div class="small mt-2 {{ $step == 3 ? 'fw-bold text-primary' : 'text-muted' }}">Result</div>
        </div>
    </div>

    {{-- SECTION 1 --}}
    @if($step == 1)
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cloud-arrow-up fs-1 text-secondary mb-3"></i>
                <p class="mb-1">Drop your document here, or <a href="#">click to browse</a></p>
                <small class="text-secondary d-block mb-3">Support: .jpg, .png | Max 10 MB</small>
                <a href="{{ route('account-code-recommender.show', 2) }}" class="btn btn-primary">
                    Upload
                </a>
            </div>
        </div>
    @endif

    {{-- SECTION 2 --}}
    @if($step == 2)
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="card-title mb-2">Processing File</h5>
                <p class="text-muted mb-3">Extracting in Progress...</p>
                <a href="{{ route('account-code-recommender.show', 3) }}" class="btn btn-primary">
                    Next
                </a>
            </div>
        </div>
    @endif

    {{-- SECTION 3 --}}
    @if($step == 3)
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
            <div>
                <h6 class="mb-0"><strong>Budi Jaya's Receipt.jpg</strong></h6>
            </div>
            <div class="btn-group" role="group">
                <button type="button" onclick="showResult()" id="btnResult" class="btn btn-primary btn-sm px-4">Result</button>
                <button type="button" onclick="showTable()" id="btnTable" class="btn btn-outline-secondary btn-sm px-4">View Table</button>
            </div>
        </div>

        <div class="card-body">
            {{-- PANEL RESULT --}}
            <div id="resultPanel">
                <div class="row">
                    {{-- LEFT IMAGE --}}
                    <div class="col-md-5 mb-4 mb-md-0">
                        <h6 class="mb-3"><strong>Source</strong></h6>
                        <div class="text-center">
                            <img src="https://via.placeholder.com/300x400?text=Uploaded+Receipt"
                                 alt="Source" class="img-fluid rounded border shadow-sm">
                        </div>
                    </div>

                    {{-- RIGHT RECOMMENDATION --}}
                    <div class="col-md-7">
                        <h6 class="mb-3"><strong>Caption</strong></h6>
                        <p class="mb-4">
                            The purchase transaction was made on March 23, 2020 with a total of Rp. 530,000
                        </p>

                        <h6 class="mb-2"><strong>Recommendation</strong></h6>
                        <p class="text-muted small mb-3">*Please select the correct account number.</p>
                        
                        <div class="d-flex flex-column gap-2 mb-4">
                            <label class="btn btn-outline-success d-flex justify-content-between align-items-center text-start" style="border: 2px solid #198754;">
                                <div>
                                    <input class="form-check-input me-3" type="radio" name="recommendation" checked>
                                    <span class="me-2">511</span>
                                    <span>Building Material</span>
                                </div>
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </label>
                            <label class="btn btn-outline-secondary d-flex justify-content-between align-items-center text-start">
                                <div>
                                    <input class="form-check-input me-3" type="radio" name="recommendation">
                                    <span class="me-2">512</span>
                                    <span>Operational Costs</span>
                                </div>
                                <i class="bi bi-circle text-muted"></i>
                            </label>
                            <label class="btn btn-outline-secondary d-flex justify-content-between align-items-center text-start">
                                <div>
                                    <input class="form-check-input me-3" type="radio" name="recommendation">
                                    <span class="me-2">113</span>
                                    <span>Inventory Supplies</span>
                                </div>
                                <i class="bi bi-circle text-muted"></i>
                            </label>
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('account-code-recommender.show', 1) }}" class="btn btn-outline-secondary px-4 me-2">Cancel</a>
                            <button type="button" class="btn btn-primary px-4">Save</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL TABLE --}}
            <div id="tablePanel" class="d-none">
                <div class="row">
                    {{-- LEFT IMAGE --}}
                    <div class="col-md-5 mb-4 mb-md-0">
                        <h6 class="mb-3"><strong>Source</strong></h6>
                        <div class="text-center">
                            <img src="https://via.placeholder.com/300x400?text=Uploaded+Receipt"
                                 alt="Source" class="img-fluid rounded border shadow-sm">
                        </div>
                    </div>

                    {{-- RIGHT TABLE --}}
                    <div class="col-md-7">
                        <h6 class="mb-3"><strong>Budi Jaya's Receipt.jpg</strong></h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Semen Gresik 40 kg</td>
                                        <td>1</td>
                                        <td>57,000</td>
                                        <td>57,000</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Knee Pipa PVC 3/4</td>
                                        <td>2</td>
                                        <td>9,000</td>
                                        <td>18,000</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Sok Drat PVC 3/4</td>
                                        <td>1</td>
                                        <td>10,000</td>
                                        <td>20,000</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Pasir Hitam Cor 25 Kg</td>
                                        <td>5</td>
                                        <td>25,000</td>
                                        <td>125,000</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Kayu Meranti 5 × 7</td>
                                        <td>3</td>
                                        <td>85,000</td>
                                        <td>255,000</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>Seal Tape Drat Pipa</td>
                                        <td>2</td>
                                        <td>15,000</td>
                                        <td>30,000</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>Isorplas</td>
                                        <td>1</td>
                                        <td>25,000</td>
                                        <td>25,000</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Total</strong></td>
                                        <td><strong>Rp530,000</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('account-code-recommender.show', 1) }}" class="btn btn-outline-secondary px-4 me-2">Cancel</a>
                            <button type="button" class="btn btn-primary px-4">Save</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @endif

</div>

@push('styles')
<style>
    .step-number {
        width: 40px;
        height: 40px;
        line-height: 40px;
        border-radius: 50%;
        font-weight: 600;
        display: inline-block;
    }
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-top-left-radius: 0.25rem;
        border-bottom-left-radius: 0.25rem;
    }
    .btn-group .btn:last-child {
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }
</style>
@endpush

@push('scripts')
<script>
    function showResult() {
        document.getElementById('resultPanel').classList.remove('d-none');
        document.getElementById('tablePanel').classList.add('d-none');
        document.getElementById('btnResult').classList.add('btn-primary');
        document.getElementById('btnResult').classList.remove('btn-outline-secondary');
        document.getElementById('btnTable').classList.remove('btn-primary');
        document.getElementById('btnTable').classList.add('btn-outline-secondary');
    }

    function showTable() {
        document.getElementById('resultPanel').classList.add('d-none');
        document.getElementById('tablePanel').classList.remove('d-none');
        document.getElementById('btnTable').classList.add('btn-primary');
        document.getElementById('btnTable').classList.remove('btn-outline-secondary');
        document.getElementById('btnResult').classList.remove('btn-primary');
        document.getElementById('btnResult').classList.add('btn-outline-secondary');
    }
</script>
@endpush
@endsection