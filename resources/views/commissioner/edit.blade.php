@include('layouts.master')

<div class="content-wrapper officer-form-page">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 officer-form-title">កែប្រែទិន្នន័យថ្នាក់ស្នងការ</h1>
      <div class="officer-form-subtitle">កែប្រែព័ត៌មានមន្ត្រីថ្នាក់ស្នងការ</div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card officer-form-card">
        <div class="card-header">
          <div class="d-flex align-items-center">
            <span class="officer-section-icon"><i class="fas fa-user-edit"></i></span>
            <strong>ព័ត៌មានថ្នាក់ស្នងការ</strong>
          </div>
        </div>
        <div class="card-body">
          <form id="commissionerDemoEditForm" method="POST" action="#" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
              <div class="col-lg-8">
                <div class="row">
                  <div class="col-md-12 form-group">
                    <label for="commissionerName">គោត្តនាម និងនាម</label>
                    <input type="text" id="commissionerName" name="name" class="form-control" value="កេត សាវឿន">
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerGender">ភេទ</label>
                    <select id="commissionerGender" name="gender" class="custom-select">
                      <option value="male" selected>ប្រុស</option>
                      <option value="female">ស្រី</option>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerPhone">លេខទូរស័ព្ទ</label>
                    <input type="tel" id="commissionerPhone" name="phone" class="form-control" value="0908778976">
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerDob">ថ្ងៃខែឆ្នាំកំណើត</label>
                    <input type="date" id="commissionerDob" name="dob" class="form-control" value="1992-01-01">
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerStart">ថ្ងៃចូលបម្រើការងារ</label>
                    <input type="date" id="commissionerStart" name="created_at" class="form-control" value="2004-01-01">
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerLevel">ឋានន្តរសក្តិ</label>
                    <input type="text" id="commissionerLevel" name="lavels" class="form-control" value="កេត">
                  </div>
                  <div class="col-md-6 form-group">
                    <label for="commissionerPosition">មុខដំណែង</label>
                    <input type="text" id="commissionerPosition" name="position" class="form-control" value="រួចរាល">
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="officer-photo-card">
                  <label for="commissionerPhoto" class="officer-photo-preview-label">
                    <img id="commissionerPhotoPreview" src="{{ asset('images/userinfo.png') }}" alt="រូបភាព">
                  </label>
                  <div class="officer-photo-upload">
                    <label for="commissionerPhoto" class="btn btn-outline-secondary btn-sm">
                      <i class="fas fa-camera mr-1"></i> ប្តូររូបភាព
                    </label>
                    <input type="file" id="commissionerPhoto" name="photo" accept="image/jpeg,image/png,image/jpg"
                      class="officer-file-input" onchange="previewCommissionerPhoto(event)">
                  </div>
                </div>
              </div>
            </div>
            <div class="officer-form-actions">
              <button type="button" onclick="history.back()" class="btn btn-light officer-cancel-btn">
                <i class="fas fa-times mr-1"></i> បោះបង់
              </button>
              <button type="submit" class="btn btn-primary officer-save-btn">
                <i class="fas fa-save mr-1"></i> កែប្រែទិន្នន័យ
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  function previewCommissionerPhoto(event) {
    if (!event.target.files || !event.target.files[0]) return;
    document.getElementById('commissionerPhotoPreview').src = URL.createObjectURL(event.target.files[0]);
  }

  $(document).ready(function () {
    var params = new URLSearchParams(window.location.search);
    var demoIndex = params.get('demo');
    var records = JSON.parse(sessionStorage.getItem('demoCommissioners') || '[]');
    if (demoIndex === null || !records[parseInt(demoIndex, 10)]) return;

    var record = records[parseInt(demoIndex, 10)];
    $('#commissionerName').val(record.name || '');
    $('#commissionerPhone').val(record.phone || '');
    $('#commissionerLevel').val(record.level === '-' ? '' : (record.level || ''));
    $('#commissionerPosition').val(record.position === '-' ? '' : (record.position || ''));
    $('#commissionerGender').val(record.gender === 'ស្រី' ? 'female' : 'male');

    $('#commissionerDemoEditForm').on('submit', function (event) {
      event.preventDefault();
      records[parseInt(demoIndex, 10)] = {
        name: $('#commissionerName').val(),
        phone: $('#commissionerPhone').val() || '-',
        gender: $('#commissionerGender').val() === 'female' ? 'ស្រី' : 'ប្រុស',
        dob: $('#commissionerDob').val() ? $('#commissionerDob').val().slice(0, 4) : '',
        startDate: $('#commissionerStart').val() ? $('#commissionerStart').val().slice(0, 4) : '',
        level: $('#commissionerLevel').val() || '-',
        position: $('#commissionerPosition').val() || '-'
      };
      sessionStorage.setItem('demoCommissioners', JSON.stringify(records));
      window.location.href = '{{ route("commissioner.index") }}';
    });
  });
</script>
