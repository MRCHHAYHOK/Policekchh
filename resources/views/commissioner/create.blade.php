@include('layouts.master')

<div class="content-wrapper officer-form-page">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 officer-form-title">បញ្ចូលទិន្នន័យថ្នាក់ស្នងការ</h1>
      <div class="officer-form-subtitle">បំពេញព័ត៌មានមន្ត្រីថ្នាក់ស្នងការ</div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card officer-form-card">
        <div class="card-header">
          <div class="d-flex align-items-center">
            <span class="officer-section-icon"><i class="fas fa-user-tie"></i></span>
            <strong>ព័ត៌មានទូទៅ</strong>
          </div>
        </div>
        <div class="card-body">
          <form id="commissionerDemoForm" method="POST" action="{{ route('commissioner.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col-lg-8">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="name">គោត្តនាម និងនាម <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        id="name" value="{{ old('name') }}" placeholder="បញ្ចូលគោត្តនាម និងនាម" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="gender">ភេទ <span class="text-danger">*</span></label>
                      <select name="gender" id="gender" class="custom-select @error('gender') is-invalid @enderror" required>
                        <option value="">ជ្រើសរើសភេទ</option>
                        <option value="male" @selected(old('gender') === 'male')>ប្រុស</option>
                        <option value="female" @selected(old('gender') === 'female')>ស្រី</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="dob">ថ្ងៃខែឆ្នាំកំណើត <span class="text-danger">*</span></label>
                      <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror"
                        id="dob" value="{{ old('dob') }}" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="created_at">ឆ្នាំចូលបម្រើការងារ</label>
                      <input type="date" name="created_at" class="form-control" id="created_at" value="{{ old('created_at') }}">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="levels">ឋានន្តរសក្តិ</label>
                      <input type="text" name="lavels" class="form-control" id="levels"
                        value="{{ old('lavels') }}" placeholder="ឧ. នាយឧត្តមសេនីយ៍">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="position">មុខដំណែង</label>
                      <input type="text" name="position" class="form-control" id="position"
                        value="{{ old('position') }}" placeholder="បញ្ចូលមុខដំណែង">
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="officer-photo-card">
                  <div id="photoPlaceholder" class="officer-photo-placeholder"><i class="fas fa-user"></i></div>
                  <label for="photo" class="officer-photo-preview-label">
                    <img id="photoPreview" src="#" alt="រូបភាព" style="display:none;">
                  </label>
                  <div class="officer-photo-upload">
                    <label for="photo" class="btn btn-outline-secondary btn-sm mb-2">
                      <i class="fas fa-camera mr-1"></i> ជ្រើសរើសរូបភាព
                    </label>
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/jpg"
                      class="officer-file-input @error('photo') is-invalid @enderror" onchange="previewPhoto(event)">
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
  function previewPhoto(event) {
    if (!event.target.files || !event.target.files[0]) return;
    var preview = document.getElementById('photoPreview');
    var placeholder = document.getElementById('photoPlaceholder');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
    placeholder.style.display = 'none';
  }

  document.getElementById('commissionerDemoForm').addEventListener('submit', function (event) {
    event.preventDefault();
    event.stopImmediatePropagation();

    var form = event.currentTarget;
    var data = new FormData(form);
    var record = {
      name: data.get('name'),
      gender: data.get('gender') === 'female' ? 'ស្រី' : 'ប្រុស',
      dob: data.get('dob') ? data.get('dob').slice(0, 4) : '',
      startDate: data.get('created_at') ? data.get('created_at').slice(0, 4) : '',
      level: data.get('lavels') || '-',
      position: data.get('position') || '-'
    };

    var records = JSON.parse(sessionStorage.getItem('demoCommissioners') || '[]');
    records.push(record);
    sessionStorage.setItem('demoCommissioners', JSON.stringify(records));
    window.location.href = '{{ route("commissioner.index") }}';
  });
</script>
