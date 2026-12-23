@include('layouts.master')

<div class="content-wrapper commissioner-page">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 commissioner-title">ថ្នាក់ស្នងការ</h1>
          <div class="commissioner-subtitle mt-1">ព័ត៌មាននិងបញ្ជីមន្ត្រីថ្នាក់ស្នងការ</div>
        </div>
        <div class="col-sm-6 text-right">
          <a href="{{ route('commissioner.create') }}" class="btn btn-primary-custom">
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
            {{-- <i class="fas fa-list-alt mr-1 text-primary"></i> --}}
            <strong>បញ្ជីទិន្នន័យ</strong>
            <span class="badge badge-light border ml-2">0 នាក់</span>
          </div>
        </div>
        <div class="card-body">
          <div class="search-panel mb-3">
            <form id="commissionerSearch" action="{{ route('commissioner.index') }}" method="GET">
              <div class="form-row align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">គោត្តនាម និងនាម</label>
                  <input type="text" id="searchName" class="form-control" name="name" value="{{ request('name') }}" placeholder="ស្វែងរកតាមឈ្មោះ">
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">ឋានន្តរសក្តិ</label>
                  <input type="text" id="searchRank" class="form-control" name="lavels" value="{{ request('lavels') }}" placeholder="ឋានន្តរសក្តិ">
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                  <label class="small mb-1 text-muted">មុខដំណែង</label>
                  <input type="text" id="searchPosition" class="form-control" name="position" value="{{ request('position') }}" placeholder="មុខដំណែង">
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
            <table class="table table-hover commissioner-table" id="commissionerTable">
              <thead>
                <tr>
                  <th class="text-center" width="60">ល.រ</th>
                  <th>គោត្តនាម.នាម</th>
                  <th class="text-center">ភេទ</th>
                  <th class="text-center">ឆ្នាំកំណើត</th>
                  <th class="text-center">ឆ្នាំចូលបម្រើការងារ</th>
                  <th>ឋានន្តរសក្តិ</th>
                  <th>មុខដំណែង</th>
                  <th class="text-center" width="150">សកម្មភាព</th>
                </tr>
              </thead>
              <tbody class="text-center" id="commissionerTableBody">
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
    var demoRecords = JSON.parse(sessionStorage.getItem('demoCommissioners') || '[]');
    var $tbody = $('#commissionerTableBody');
    var startingNumber = $tbody.children('tr').length;

    demoRecords.forEach(function (record, index) {
      var number = String(startingNumber + index + 1).padStart(2, '0');
      $tbody.append(
        '<tr>' +
          '<td><span class="serial-badge">' + number + '</span></td>' +
          '<td class="text-left person-name"></td>' +
          '<td><span class="gender-badge"></span></td>' +
          '<td></td><td></td><td class="text-left"></td><td class="text-left"></td>' +
          '<td>' +
            '<a href="{{ route("commissioner.edit", 1) }}?demo=' + index + '" class="action-btn action-edit" title="កែប្រែ"><i class="fas fa-pencil-alt"></i></a>' +
            '<a href="{{ route("commissioner.show", 1) }}?demo=' + index + '" class="action-btn action-view" title="មើល"><i class="fas fa-eye"></i></a>' +
            '<button type="button" class="action-btn action-delete demo-delete" data-demo-index="' + index + '" data-toggle="modal" data-target="#modal-delete" title="លុប"><i class="fas fa-trash-alt"></i></button>' +
          '</td>' +
        '</tr>'
      );
      var $row = $tbody.children('tr').last();
      $row.find('.person-name').text(record.name);
      $row.find('.gender-badge').text(record.gender);
      var $cells = $row.children('td');
      $cells.eq(3).text(record.dob);
      $cells.eq(4).text(record.startDate);
      $cells.eq(5).text(record.level);
      $cells.eq(6).text(record.position);
    });

    var total = startingNumber + demoRecords.length;
    $('.commissioner-card .card-header .badge').text(total + ' នាក់');
    $('.table-footer span').first().text('បង្ហាញ 1-' + total + ' នៃ ' + total + ' នាក់');

    var pendingCommissionerIndex = null;

    $(document).on('click', '.demo-delete', function () {
      pendingCommissionerIndex = parseInt($(this).data('demo-index'), 10);
    });

    $('#form-delete').on('submit', function (event) {
      event.preventDefault();

      if (pendingCommissionerIndex === null) {
        return;
      }

      var records = JSON.parse(sessionStorage.getItem('demoCommissioners') || '[]');
      records.splice(pendingCommissionerIndex, 1);
      sessionStorage.setItem('demoCommissioners', JSON.stringify(records));
      pendingCommissionerIndex = null;
      window.location.reload();
    });

    $(document).on('click', '.delete-current-row', function () {
      $(this).closest('tr').remove();
      var remaining = $('#commissionerTableBody tr').length;
      $('.commissioner-card .card-header .badge').text(remaining + ' នាក់');
      $('.table-footer span').first().text('បង្ហាញ 1-' + remaining + ' នៃ ' + remaining + ' នាក់');
    });

    $('.delete-commissioner').on('click', function () {
      $('#form-delete').attr('action', $(this).data('url'));
    });

    $('#commissionerSearch').on('submit', function (event) {
      var name = $('#searchName').val().trim().toLowerCase();
      var rank = $('#searchRank').val().trim().toLowerCase();
      var position = $('#searchPosition').val().trim().toLowerCase();

      $('.commissioner-table tbody tr').each(function () {
        var row = $(this);
        var text = row.text().toLowerCase();
        row.toggle(
          (!name || text.indexOf(name) !== -1) &&
          (!rank || text.indexOf(rank) !== -1) &&
          (!position || text.indexOf(position) !== -1)
        );
      });

      event.preventDefault();
    });
  });
</script>
