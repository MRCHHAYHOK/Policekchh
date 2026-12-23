@include('layouts.master')

<div class="content-wrapper commissioner-page">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 commissioner-title">ថ្នាក់ការិយាល័យបុគ្គលិក</h1>
          <div class="commissioner-subtitle mt-1">ព័ត៌មាននិងបញ្ជីមន្ត្រីការិយាល័យបុគ្គលិក</div>
        </div>
        <div class="col-sm-6 text-right">
          <a href="{{ route('officer.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus mr-1"></i> បញ្ចូលទិន្នន័យ
          </a>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card commissioner-card">
        <div class="card-header d-flex align-items-center">
          <div class="d-flex align-items-center">
            <strong>បញ្ជីមន្ត្រីបុគ្គលិក</strong>
            <span class="badge badge-light border ml-2">0 នាក់</span>
          </div>
        </div>

        <div class="card-body">
          <div class="search-panel mb-3">
            <form id="officerSearch" action="{{ route('officer.index') }}" method="GET">
              <div class="form-row align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">គោត្តនាម និងនាម</label>
                  <input type="text" id="officerSearchName" class="form-control" name="name"
                    value="{{ request('name') }}" placeholder="ស្វែងរកតាមឈ្មោះ">
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">លេខទូរស័ព្ទ</label>
                  <input type="text" id="officerSearchPhone" class="form-control" name="phone"
                    value="{{ request('phone') }}" placeholder="លេខទូរស័ព្ទ">
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">មុខដំណែង</label>
                  <input type="text" id="officerSearchPosition" class="form-control" name="position"
                    value="{{ request('position') }}" placeholder="មុខដំណែង">
                </div>
                <div class="col-md-2">
                  <button type="submit" class="btn btn-primary search-button w-100">
                    <i class="fas fa-search mr-1"></i> ស្វែងរក
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div class="table-responsive">
            <table class="table table-hover commissioner-table" id="officerTable">
              <thead>
                <tr>
                  <th class="text-center" width="60">ល.រ</th>
                  <th>គោត្តនាម.នាម</th>
                  <th class="text-center">លេខទូរស័ព្ទ</th>
                  <th class="text-center">ភេទ</th>
                  <th class="text-center">ឆ្នាំកំណើត</th>
                  <th class="text-center">ឆ្នាំចូលបម្រើការងារ</th>
                  <th>ឋានន្តរសក្តិ</th>
                  <th>មុខដំណែង</th>
                  <th class="text-center" width="110">សកម្មភាព</th>
                </tr>
              </thead>
              <tbody class="text-center">
              </tbody>
            </table>
          </div>

          <div class="table-footer d-flex justify-content-between align-items-center">
            <span>បង្ហាញ 0 នាក់</span>
            <span><i class="fas fa-shield-alt mr-1"></i> ទិន្នន័យសុវត្ថិភាព</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@include('layouts.comfirm-delete')

<script>
  $(document).ready(function () {
    var demoRecords = JSON.parse(sessionStorage.getItem('demoOfficers') || '[]');
    var $tbody = $('#officerTable tbody');
    var startingNumber = $tbody.children('tr').length;

    demoRecords.forEach(function (record, index) {
      var number = String(startingNumber + index + 1).padStart(2, '0');
      $tbody.append(
        '<tr>' +
          '<td><span class="serial-badge">' + number + '</span></td>' +
          '<td class="text-left person-name"></td><td></td>' +
          '<td><span class="gender-badge"></span></td>' +
          '<td></td><td></td><td class="text-left"></td><td class="text-left"></td>' +
          '<td>' +
            '<a href="{{ route("officer.edit", 1) }}?demo=' + index + '" class="action-btn action-edit" title="កែប្រែ"><i class="fas fa-pencil-alt"></i></a>' +
            '<a href="{{ route("officer.show", 1) }}?demo=' + index + '" class="action-btn action-view" title="មើល"><i class="fas fa-eye"></i></a>' +
            '<button type="button" class="action-btn action-delete demo-delete" data-demo-index="' + index + '" data-toggle="modal" data-target="#modal-delete" title="លុប"><i class="fas fa-trash-alt"></i></button>' +
          '</td>' +
        '</tr>'
      );
      var $row = $tbody.children('tr').last();
      $row.find('.person-name').text(record.name);
      $row.find('.gender-badge').text(record.gender);
      var $cells = $row.children('td');
      $cells.eq(2).text(record.phone);
      $cells.eq(4).text(record.dob);
      $cells.eq(5).text(record.startDate);
      $cells.eq(6).text(record.level);
      $cells.eq(7).text(record.position);
    });

    var total = startingNumber + demoRecords.length;
    $('.commissioner-card .card-header .badge').text(total + ' នាក់');
    $('.table-footer span').first().text('បង្ហាញ 1-' + total + ' នៃ ' + total + ' នាក់');

    var pendingOfficerIndex = null;

    $(document).on('click', '.demo-delete', function () {
      pendingOfficerIndex = parseInt($(this).data('demo-index'), 10);
    });

    $('#form-delete').on('submit', function (event) {
      event.preventDefault();

      if (pendingOfficerIndex === null) {
        return;
      }

      var records = JSON.parse(sessionStorage.getItem('demoOfficers') || '[]');
      records.splice(pendingOfficerIndex, 1);
      sessionStorage.setItem('demoOfficers', JSON.stringify(records));
      pendingOfficerIndex = null;
      window.location.reload();
    });

    $(document).on('click', '.delete-current-row', function () {
      $(this).closest('tr').remove();
      var remaining = $('#officerTable tbody tr').length;
      $('.commissioner-card .card-header .badge').text(remaining + ' នាក់');
      $('.table-footer span').first().text('បង្ហាញ 1-' + remaining + ' នៃ ' + remaining + ' នាក់');
    });

    $('#officerSearch').on('submit', function (event) {
      event.preventDefault();

      var name = $('#officerSearchName').val().trim().toLowerCase();
      var phone = $('#officerSearchPhone').val().trim().toLowerCase();
      var position = $('#officerSearchPosition').val().trim().toLowerCase();

      $('#officerTable tbody tr').each(function () {
        var text = $(this).text().toLowerCase();
        $(this).toggle(
          (!name || text.indexOf(name) !== -1) &&
          (!phone || text.indexOf(phone) !== -1) &&
          (!position || text.indexOf(position) !== -1)
        );
      });
    });
  });
</script>
