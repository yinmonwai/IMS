<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="width: 30%;">
        <div class="modal-content text-center">
            <div class="modal-body">
                <form action="{{ route('itemApprove', $applicationHead) }}" method="GET">
                    @csrf
                    <img src="{{ asset('images/warning.png') }}" alt="" width="100px" height="100px"><br>
                    <label style="font-size: 25px;"> <b>Are you sure ?</b> </label> <br>
                    <span class="mt-5">ခွင့်ပြုမှာသေချာပါသလား</span><br>
                    <div class="mt-4">
                        <button type="button" class="btn btn-secondary me-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="btnApprove" value="1"
                            class="btn bg-success text-white">Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('reject', $applicationHead) }}" method="POST">
                    @csrf
                    {{-- <div class="form-group mb-4">
          <p class="text-danger">* ယခု Case ကို သိမ်းထားမည်လား။</p>
          <input type="radio" id="rejectyes" name="IsRejectSave" value="SaveYes" checked>
          <label for="rejectyes">Yes</label>&nbsp;&nbsp;

          <input type="radio" id="rejectno" name="IsRejectSave" value="SaveNo">
          <label for="rejectno">No</label>
          <br>
        </div> --}}
                    <div class="form-group">
                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
