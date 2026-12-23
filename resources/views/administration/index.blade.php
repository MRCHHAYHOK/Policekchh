@include('layouts.master')

<div class="content-wrapper commissioner-page">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-8">
          <h1 class="m-0 commissioner-title">ផ្នែករដ្ឋបាលសរុប</h1>
          <div class="commissioner-subtitle mt-1">ស្កែន QR និងស្វែងរកព័ត៌មានមន្ត្រី</div>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card commissioner-card">
        <div class="card-header d-flex align-items-center">
          <strong>សំណុំបុគ្គលិក</strong>
        </div>
        <div class="card-body">
          <div class="search-panel mb-3">
            <div class="form-row align-items-center">
              <div class="col-md-9 mb-2 mb-md-0">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                  </div>
                  <input type="text" class="form-control border-left-0" placeholder="ស្វែងរកឈ្មោះ ឬលេខសម្គាល់">
                </div>
              </div>
              <div class="col-md-3 text-right">
                <input type="file" id="administrationQrUpload" accept="image/*" capture="environment" class="officer-file-input">
                <label for="administrationQrUpload" class="btn btn-primary mb-0" style="border-radius:8px">
                  <i class="fas fa-qrcode mr-1"></i> ស្កែន QR
                </label>
              </div>
            </div>
          </div>

          <div class="list-group">
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-toggle="modal" data-target="#exampleModal">
              <div class="text-left">
                <strong>ឈុន សុផា</strong>
                <div class="small text-muted">ប្រុស · 12-11-2024 · 20 ឆ្នាំ · មនុស្សវ័យចាស់</div>
              </div>
              <i class="fas fa-chevron-right text-muted"></i>
            </button>
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
              <div class="text-left">
                <strong>ឈុន សុផា</strong>
                <div class="small text-muted">ប្រុស · 12-11-2024 · 20 ឆ្នាំ · មនុស្សវ័យចាស់</div>
              </div>
              <i class="fas fa-chevron-right text-muted"></i>
            </button>
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
              <div class="text-left">
                <strong>ឈុន សុផា</strong>
                <div class="small text-muted">ប្រុស · 12-11-2024 · 20 ឆ្នាំ · មនុស្សវ័យចាស់</div>
              </div>
              <i class="fas fa-chevron-right text-muted"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0" style="border-radius:12px">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">ជ្រើសរើសថ្នាក់</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <button class="btn btn-light btn-block mb-2">ថ្នាក់ទី២</button>
        <button class="btn btn-light btn-block mb-2">ថ្នាក់ទី៣</button>
        <button class="btn btn-light btn-block">ថ្នាក់ទី៤</button>
      </div>
    </div>
  </div>
</div>
