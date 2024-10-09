    
    <div class="form-row">
        <button type="button" class="btn btn-dark float-left" data-toggle="collapse" data-target="#advancedSearch" id="btnAdvancedSearch">ស្វែងរកលម្អិត</button>
    </div>
    <div class="collapse" id="advancedSearch" >
       <div class="form-row">
    <div class="col-sm-12">
        <div class="form-group ">
            <label for="exampleInputEmail1">គោត្តនាម.នាម</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="គោត្តនាម.នាម">
          </div>
          <div class="form-group ">
            <label for="exampleInputPassword1">ឋានន្តរសក្តិ</label>
            <input type="text" class="form-control" id="exampleInputPassword1" placeholder="ឋានន្តរសក្តិ">
          </div>
          <form class="form-group">
            <label class="my-1 mr-2" for="inlineFormCustomSelectPref">មុខដំណែង</label>
            <select class="custom-select my-1 mr-sm-2" id="inlineFormCustomSelectPref">
              <option selected>Choose...</option>
              <option value="1">One</option>
              <option value="2">Two</option>
              <option value="3">Three</option>
            </select>
          </form>
    </div>     
          <button type="submit" class="btn btn-dark">ស្វែងរក</button>
       </div>  
</div>
<div class="form-row" id="wrap-form-search">
    <div class="form-group col-md-12">
        {{-- @include('layouts.search') --}}
    </div>
</div>
@push('scripts')
<script>
  $(document).ready(function() {
    $('#btnAdvancedSearch').on('click', function () {
      $('#wrap-form-search').toggle();
    })
  })
</script>
@endpush