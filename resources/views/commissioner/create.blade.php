@include('layouts.master')
{{-- @include('layouts.adminlte') --}}
<div class="content-wrapper" style="min-height: 185px;">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">បង្កើតទិន្នន័យថ្មី</h1>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="card">

      <div class="card-body">
        <form>
          <div class="form-group">
            <label for="exampleInputEmail1">គោត្តនាម.នាម </label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
              placeholder="គោត្តនាម.នាម">
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1">ភេទ</label>
            <select class="form-select form-control" id="inputGroupSelect02">
              <option selected>ជ្រើសរើស...</option>
              <option value="1">ប្រុស</option>
              <option value="2">ស្រី</option>

            </select>
          </div>
          <div class="form-group">
            <label for="disabledTextInput">លេខទូរស័ព្ទ </label>
            <input type="text" class="form-control"  id="disabledInput" name="disabledInput" placeholder="លេខទូរស័ព្ទ"
             >
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">ឆ្នាំកំណើត</label>
            <input type="date" class="form-control" id="exampleInputPassword1" placeholder="ឆ្នាំកំណើត">
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">ឆ្នាំចូលបម្រើការងារ </label>
            <input type="date" class="form-control" id="exampleInputPassword1" placeholder="ឆ្នាំចូលបម្រើការងារ	">
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">ឋានន្តរសក្តិ</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="ឋានន្តរសក្តិ">
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">មុខដំណែង </label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="មុខដំណែង">
          </div>
          <form>
            <div class="form-group">
              <label for="exampleFormControlFile1">ជ្រើសរើសរូបភាព</label>
              <input type="file" name="image" id="file" style="cursor: pointer;" class="form-control-file"  onchange="loadFile(event)" style="display: none;">
            </div>
            <p><img id="output" width="200" /></p>

          </form>
          {{-- <p><input type="file"  accept="images/userexp.png" name="image" id="file"  onchange="loadFile(event)" style="display: none;"></p>
          <p><label for="file" style="cursor: pointer;">Upload Image</label></p>
          <p><img id="output" width="200" /></p> --}}
          <a href="/">
            <button type="button" onclick="history.back()" class="btn btn-dark">បោះបង់</button>

          </a>
          <button type="submit" class="btn btn-dark">យលព្រម</button>

        </form>
      </div>
    </div>

  </div>
  <script>
    var loadFile = function(event) {
      var image = document.getElementById('output');
      image.src = URL.createObjectURL(event.target.files[0]);
    };
    </script> 