@include('layouts.master')

<div class="content-wrapper officer-form-page">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0 officer-form-title">ព័ត៌មានមន្ត្រីបុគ្គលិក</h1>
      <div class="officer-form-subtitle">ព័ត៌មានលម្អិតនៃមន្ត្រីការិយាល័យបុគ្គលិក</div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card officer-form-card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <span class="officer-section-icon"><i class="fas fa-id-card"></i></span>
            <strong>ព័ត៌មានលម្អិត</strong>
          </div>
          <a id="officerDemoEditLink" href="{{ route('officer.edit', 1) }}" class="btn btn-primary btn-sm" style="border-radius:8px">
            <i class="fas fa-pencil-alt mr-1"></i> កែប្រែ
          </a>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-8">
              <div class="row">
                <div class="col-md-12 mb-3"><small class="text-muted d-block">គោត្តនាម និងនាម</small><strong class="h5" id="officerDemoName">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">ភេទ</small><strong id="officerDemoGender">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">លេខទូរស័ព្ទ</small><strong id="officerDemoPhone">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">ថ្ងៃខែឆ្នាំកំណើត</small><strong id="officerDemoDob">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">ឆ្នាំចូលបម្រើការងារ</small><strong id="officerDemoStart">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">ឋានន្តរសក្តិ</small><strong id="officerDemoLevel">-</strong></div>
                <div class="col-md-6 mb-3"><small class="text-muted d-block">មុខដំណែង</small><strong id="officerDemoPosition">-</strong></div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="officer-photo-card">
                <img src="{{ asset('images/userinfo.png') }}" alt="រូបភាពមន្ត្រី"
                  style="width:150px;height:150px;border-radius:50%;object-fit:cover">
                <small class="text-muted mt-3">រូបភាពបុគ្គលិក</small>
              </div>
            </div>
          </div>
          <div class="officer-form-actions">
            <button type="button" onclick="history.back()" class="btn btn-light officer-cancel-btn">
              <i class="fas fa-arrow-left mr-1"></i> ត្រឡប់ក្រោយ
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  $(document).ready(function () {
    var params = new URLSearchParams(window.location.search);
    var demoIndex = params.get('demo');
    var records = JSON.parse(sessionStorage.getItem('demoOfficers') || '[]');
    if (demoIndex === null || !records[parseInt(demoIndex, 10)]) return;

    var record = records[parseInt(demoIndex, 10)];
    $('#officerDemoName').text(record.name || '-');
    $('#officerDemoGender').text(record.gender || '-');
    $('#officerDemoPhone').text(record.phone || '-');
    $('#officerDemoDob').text(record.dob || '-');
    $('#officerDemoStart').text(record.startDate || '-');
    $('#officerDemoLevel').text(record.level || '-');
    $('#officerDemoPosition').text(record.position || '-');
    $('#officerDemoEditLink').attr('href', '{{ route("officer.edit", 1) }}?demo=' + demoIndex);
  });
</script>
