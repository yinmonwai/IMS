module.exports = (formID) => {
    return `
        <div id="${formID}" class="py-5 mb-5 mx-auto d-none flex-column align-items-start" style="width: 90%;">
   
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <label for="">Employee Name</label><br>
                    <input class="mt-2" name="employee_name[]" type="text">
                </div>
                <div>
                    <label for="">Passport No</label><br>
                    <input class="mt-2" name="passport_no[]" type="text">
                </div>
                <div>
                    <label for="">Citizenship</label><br>
                    <input class="mt-2" name="citizenship[]" type="text">
                </div>
                <div>
                    <label for="">Telephone</label><br>
                    <input class="mt-2" name="telephone[]" type="tel">
                </div>
            </div>
           
            <div class="mt-5">
                <label for="">Email</label><br>
                <input class="mt-2" name="passport_no[]" type="email">
            </div>
       
            <div class="mt-5 w-100">
                <label for="">Residence address (Foregin)</label><br>
                <textarea name="address[]" class="w-100 mt-2" rows="5"></textarea>
            </div>
         
            <div class="mt-5 w-75 d-flex justify-content-between">
                <div>
                    <p>Worked in Myanmar before ?</p>
                    <div>
                        <input type="radio" id="yes" name="work_before[]" value="Yes">
                        <label class="ms-2" for="yes">Yes</label><br>
                        <input class="mt-2" type="radio" id="no" name="work_before[]" value="No">
                        <label class="ms-2" for="no">No</label><br>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <label class="col-lg" style="text-align: end">Name of previous Company: </label>
                        <div class="col-xl"><input style="width: 300px;" type="text"></div>
                    </div>
                    <div class="row mt-3">
                        <label class="col-lg" style="text-align: end">Position: </label>
                        <div class="col-xl"><input style="width: 300px;" type="text"></div>
                    </div>
                    <div class="row mt-3">
                        <label class="col-lg" style="text-align: end">Salary/Wage: </label>
                        <div class="col-xl"><input style="width: 300px;" type="text"></div>
                    </div>
                    <div class="row mt-3">
                        <label class="col-lg" style="text-align: end">Term: </label>
                        <div class="col-xl"><input style="width: 300px;" type="text"></div>
                    </div>
                    
                </div>
            </div>
     
            <div class="mt-5 w-75">
                <h5 class="text-secondary">Attachments</h5>
                <div class="mt-3 d-flex justify-content-between">
                    <div>
                        <label for="">Passport Copy</label><br>
                        <input class="mt-3 border" style="width: 400px;" type="file" name="passport_copy[]">
                    </div>
                    <div>
                        <label for="">Degree or Certificate</label><br>
                        <input class="mt-3 border" style="width: 400px;" type="file" name="degree_certificate[]">
                    </div>
                </div>
                <div class="d-flex mt-5 justify-content-between">
                    <div>
                        <label for="">Air Ticket or Commission Permit</label><br>
                        <input class="mt-3 border" style="width: 400px;" type="file" name="passport_copy[]">
                    </div>
                    <div>
                        <label for="">CV</label><br>
                        <button class="mt-3 btn btn-outline-green" style="width:400px;">Add CV</button>
                    </div>
                </div>
            </div>
        </div>

    `;
};
