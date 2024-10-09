@include('layouts.master')
<div class="content-wrapper" style="min-height: 185px;">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">កែប្រែទិន្នន័យថ្មី</h1>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-6">
            <form>
              <div class="form-group">
                <label for="disabledTextInput">គោត្តនាម.នាម </label>
                <input type="text" class="form-control"  id="disabledInput" name="disabledInput" aria-describedby="disabledTextInput"disabled readonly
                  value="កេត សាវឿន">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">ភេទ</label>
                <select class="form-select form-control" id="inputGroupSelect02">
                  <option selected>ប្រុស</option>
                  <option value="ប្រុស">ប្រុស</option>
                  <option value="2">ស្រី</option>
    
                </select>
              </div>
              <div class="form-group">
                <label for="disabledTextInput">លេខទូរស័ព្ទ </label>
                <input type="text" class="form-control"  id="disabledInput" name="disabledInput" aria-describedby="disabledTextInput" disabled readonly
                  value="0908778976">
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">ឆ្នាំកំណើត</label>
                <input type="date" class="form-control" id="" placeholder="1994-02-21" value="2004-02-05">
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">ឆ្នាំចូលបម្រើការងារ </label>
                <input type="date" class="form-control" id="" placeholder="2004-02-05" value="2004-02-05">
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">ឋានន្តរសក្តិ</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="ឋានន្តរសក្តិ">
              </div>
              <div class="form-group">
                <label for="disabledTextInput">មុខដំណែង </label>
                <input type="text" class="form-control" id="disabledTextInput" placeholder="មុខដំណែង">
              </div>
    
              <div class="form-group">
                <label for="exampleFormControlFile1">ជ្រើសរើសរូបភាព</label>
                <input type="file" name="image" id="file" style="cursor: pointer;" class="form-control-file"
                  onchange="loadFile(event)" style="display: none;">
              </div><br>
              {{-- <p><img id="output" width="200" /></p> --}}
              <div class="form-group">
                <label for="exampleFormControlFile1">ជ្រើសរើសរូបភាព</label>
                <input type="file" name="image1" id="file" style="cursor: pointer;" class="form-control-file"
                  onchange="loadFile1(event)" style="display: none;">
              </div><br>
             
    
              <a href="/">
                <button type="button" onclick="history.back()" class="btn btn-dark">បោះបង់</button>
    
              </a>
              <button type="submit" class="btn btn-dark">យលព្រម</button>
    
          </div>
          <div class="col-6">
            <div class="view_img" name="image" id="file">
              <img src="/images/userinfo.png" id="output" />
            </div>
            <div class="view_img" name="image1" id="file">
              <img src="/images/userinfo.png" id="output1" />
            </div>
          </div>
        </div>
      </form>

      </div>
    </div>

  </div>
  <script>
    var loadFile = function(event) {
      var image = document.getElementById('output');
      image.src = URL.createObjectURL(event.target.files[0]);
    };
    var loadFile1 = function(event) {
      var image1 = document.getElementById('output1');
      image1.src = URL.createObjectURL(event.target.files[0]);
    };
    </script> 