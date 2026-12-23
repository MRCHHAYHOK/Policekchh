@include('layouts.master')

<div class="content-wrapper officer-form-page">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 officer-form-title">បញ្ចូលទិន្នន័យបុគ្គលិក</h1>
      <div class="officer-form-subtitle">បំពេញព័ត៌មានមន្រ្តី និងសមាជិកក្នុងការិយាល័យបុគ្គលិក</div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
      @endif

      <div class="card officer-form-card">
        <div class="card-header">
          <div class="d-flex align-items-center">
            <span class="officer-section-icon"><i class="fas fa-user-edit"></i></span>
            <strong>ព័ត៌មានបុគ្គលិក</strong>
          </div>
        </div>

        <div class="card-body">
          <form id="officerDemoForm" method="POST" action="#" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-lg-8">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="officerName">គោត្តនាម និងនាម <span class="text-danger">*</span></label>
                      <input type="text" name="name" id="officerName" class="form-control"
                        value="{{ old('name') }}" placeholder="បញ្ចូលគោត្តនាម និងនាម" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerGender">ភេទ <span class="text-danger">*</span></label>
                      <select name="gender" id="officerGender" class="custom-select" required>
                        <option value="">ជ្រើសរើសភេទ</option>
                        <option value="male" @selected(old('gender') === 'male')>ប្រុស</option>
                        <option value="female" @selected(old('gender') === 'female')>ស្រី</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerPhone">លេខទូរស័ព្ទ</label>
                      <input type="tel" name="phone" id="officerPhone" class="form-control"
                        value="{{ old('phone') }}" placeholder="0xx xxx xxx">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerDob">ថ្ងៃខែឆ្នាំកំណើត <span class="text-danger">*</span></label>
                      <input type="date" name="dob" id="officerDob" class="form-control"
                        value="{{ old('dob') }}" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerStartDate">ថ្ងៃចូលបម្រើការងារ</label>
                      <input type="date" name="start_date" id="officerStartDate" class="form-control"
                        value="{{ old('start_date') }}">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerLevel">ឋានន្តរសក្តិ</label>
                      <input type="text" name="level" id="officerLevel" class="form-control"
                        value="{{ old('level') }}" placeholder="ឧ. ព្រឹទ្ធប៉ូលិស">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="officerPosition">មុខដំណែង</label>
                      <input type="text" name="position" id="officerPosition" class="form-control"
                        value="{{ old('position') }}" placeholder="បញ្ចូលមុខដំណែង">
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="officer-photo-card">
                  <label for="officerPhoto" id="officerPhotoPlaceholder" class="officer-photo-placeholder" title="ជ្រើសរើសរូបភាព">
                    <i class="fas fa-user"></i>
                  </label>
                  <label for="officerPhoto" class="officer-photo-preview-label" title="ជ្រើសរើសរូបភាព">
                    <img id="officerPhotoPreview" src="#" alt="រូបភាពបុគ្គលិក" style="display:none;">
                  </label>
                  <div class="officer-photo-upload">
                    <label for="officerPhoto" class="btn btn-outline-secondary btn-sm">
                      <i class="fas fa-camera mr-1"></i> ជ្រើសរើសរូបភាព
                    </label>
                    <input type="file" name="photo" id="officerPhoto"
                      accept="image/jpeg,image/png,image/jpg" onchange="previewOfficerPhoto(event)"
                      class="officer-file-input">
                  </div>
                  <small class="text-muted">JPG ឬ PNG ទំហំអតិបរមា 2MB</small>
                </div>
              </div>
            </div>

            <div class="officer-form-actions">
              <button type="button" onclick="history.back()" class="btn btn-light officer-cancel-btn">
                <i class="fas fa-times mr-1"></i> បោះបង់
              </button>
              <button type="submit" class="btn btn-primary officer-save-btn">
                <i class="fas fa-save mr-1"></i> រក្សាទុក
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  function previewOfficerPhoto(event) {
    if (!event.target.files || !event.target.files[0]) return;

    var preview = document.getElementById('officerPhotoPreview');
    var placeholder = document.getElementById('officerPhotoPlaceholder');

    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
    placeholder.style.display = 'none';
  }

  document.getElementById('officerDemoForm').addEventListener('submit', function (event) {
    event.preventDefault();

    var form = event.currentTarget;
    var data = new FormData(form);
    var record = {
      name: data.get('name'),
      phone: data.get('phone') || '-',
      gender: data.get('gender') === 'female' ? 'ស្រី' : 'ប្រុស',
      dob: data.get('dob') ? data.get('dob').slice(0, 4) : '',
      startDate: data.get('start_date') ? data.get('start_date').slice(0, 4) : '',
      level: data.get('level') || '-',
      position: data.get('position') || '-'
    };

    var records = JSON.parse(sessionStorage.getItem('demoOfficers') || '[]');
    records.push(record);
    sessionStorage.setItem('demoOfficers', JSON.stringify(records));
    window.location.href = '{{ route("officer.index") }}';
  });
</script>
