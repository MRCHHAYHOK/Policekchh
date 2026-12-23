<div class="modal fade" id="modal-delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background-color: #e06666;">
          <h5 class="modal-title" id="exampleModalLabel" style="color: white">បញ្ចាក់ការលុប</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="" method="POST" id="form-delete">
          @csrf
          @method('DELETE')
          <div class="modal-body">
            លោកអ្នក​ ពិតជាចង់លុបទិន្នន័យនេះមែនទេ?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-sm close_modal"  data-dismiss="modal">បោះបង់</button>
            <button type="submit" class="btn btn-primary btn-sm" id="confirm-delete">បាទ/ចាស</button>
          </div>
        </form>
      </div>
    </div>
  </div>
