<!-- instruction request Modal -->
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="paymentRequestModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">အစည်းအဝေးမှတ်တမ်းဖြည့်သွင်းရန်</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('RequestPaymentAmend', $applicationHead->id) }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span>အစည်းအဝေးကျင်းပသည့်ရက်စွဲ</span></label>
                                <input type="date" class="form-control mt-3" name="meetingDate" required>
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span>အကြိမ်မြောက်</span></label>
                                <input type="text" class="form-control mt-3" name="meetingTimes" required>
                            </fieldset>
                        </div>
                        <div class=" col-12 mt-2">
                            <textarea class="form-control" name="meetingComment" style="height: 200px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                        </div>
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
