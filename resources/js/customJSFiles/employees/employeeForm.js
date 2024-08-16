/**
 * Created By Mg Zwe Mann Linn (Front-end Developer)
 * @copyright All Right Reserved
 */

const arrivalDateInputField = document.getElementById("arrivalDate");
const previousCompanyName = document.getElementById("nameOfPreviousCompany");
const previousSalary = document.getElementById("previousSalary");
const previousPosition = document.getElementById("previousPosition");
const previousTerm = document.getElementById("previousTerm");
const appointedLetterAttach = document.getElementById(
  "appointed-letter-attach",
);
const resignedLetterAttach = document.getElementById("resigned-letter-attach");
const radioBtnYes = document.getElementById("yes");
const radioBtnNo = document.getElementById("no");
const inputsDiv = document.getElementById("ifyes");
const positionBoxSelectOption = document.getElementById("if-no-default");
const employeeForm = document.getElementById("employee-form");

/**
 * Function to set or remove require from fields
 * @param {boolean} r - true or false for require
 */
function setRequired(r) {
  previousSalary.required = r;
  previousTerm.required = r;
  previousCompanyName.required = r;
  previousPosition.required = r;
  appointedLetterAttach.required = r;
  resignedLetterAttach.required = r;
}

/**
 * Function to clear all input values when user check "no" radio button
 */
// function clearValues() {
//     previousSalary.value = "";
//     previousTerm.value = "";
//     positionBoxSelectOption.selected = true;
//     previousCompanyName.value = "";
//     appointedLetterAttach.value = "";
//     resignedLetterAttach.value = "";
// }

radioBtnYes.addEventListener("click", function () {
  inputsDiv.style.display = "block";
  setRequired(true);
});

radioBtnNo.addEventListener("click", function () {
  inputsDiv.style.display = "none";
  setRequired(false);
  // clearValues();
});

/**
 * Education Form Dynamic
 */
$(document).ready(function () {
  var i = EDUCATION_LENGTH;

  $("#add").click(function () {
    i++;

    $("#dynamicForm").append(`
                    <div id="education-form-${i}" class="px-3 py-4 mt-4 rounded" id="education-container" style="background-color: rgb(241, 241, 241);">
                    <div class="row">
                            <div class="col-md-6 mt-4">
                                <label class="required" for="eduBackground"><span class="en">Educational Background </span><span class="mm">ပညာအရည်အချင်း </span></label>
                                <select class="form-control mt-3" required name="eduBackground[]" id="eduBackground${i}">
                                <option value="">Select an option</option>
                                ${
                                    edubgjson.map(edubackground => `
                                        <option value="${edubackground.id}">${edubackground.edubackground}</option>
                                    `).join('')
                                }
                                </select>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="required" for="degreeName"><span class="en">Degree Name</span><span
                                        class="mm">ဘွဲ့အမည်</span></label>
                                <input required type="text" name="degreeName[]" class="mt-3 form-control"
                                    value="" id="degreeName${i}">
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="required" for="certificateNumber"><span class="en">Certificate Number</span><span
                                        class="mm">ဘွဲ့လက်မှတ်အမှတ်စဉ်</span></label>
                                <input required type="text" name="certificateNumber[]" class="mt-3 form-control"
                                    value="" id="certificateNumber${i}">
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="required" for="major"><span class="en">Major</span><span
                                        class="mm">အထူးပြုဘာသာရပ်</span></label>
                                <input required type="text" name="major[]" class="mt-3 form-control"
                                    value="" id="major${i}">
                            </div>
                            <div class="col-md-6 mt-4">
                                <label for="certificateNo"><span class="en">Teacher Training Certificate (If it is an education service business)</span><span
                                        class="mm">ဆရာအတတ်သင်လက်မှတ် (ပညာရေး၀န်ဆောင်မှုလုပ်ငန်းဖြစ်ပါက)</span></label>
                                <input required type="text" name="certificateNo[]" class="mt-3 form-control"
                                    value="" id="certificateNo${i}">
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="required" for="institutionName"><span class="en">Institution Name </span><span
                                        class="mm">တက္ကသိုလ်/အစိုးရအဖွဲ့အစည်းအမည် </span></label>
                                <input required type="text" name="institutionName[]" class="mt-3 form-control"
                                    value="" id="institutionName${i}">
                            </div>
                        </div>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <label class="required" for="courseStartDate"><span class="en">Start Date (Fill the closest date) </span><span
                            class="mm">တက်ရောက်ခဲ့သည့်ကာလ(မှ) <span style="color: red;">(အနီးစပ်ဆုံးရွေးချယ်ဖြည့်သွင်းရန်)</span> </span></label>
                            <input required type="date" class="mt-3 form-control" name="courseStartDate[]" id="startdate${i}">
                        </div>

                        <div class="col-md-6">
                            <label class="required" for="courseEndDate"><span class="en">End Date </span><span class="mm">
                            တက်ရောက်ခဲ့သည့်ကာလ(အထိ) </span></label>
                            <input style="background-color:var(--bs-form-control-disabled-bg); opacity:1;" required type="date" class="mt-3 form-control" name="courseEndDate[]" id="enddate${i}">
                        </div>

                        <div class="col-md-4 mt-3">
                            <label><span class="mm"></span><span class="en">Year</span><span class="mm">နှစ်</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduYear" id="year${i}">
                        </div>

                        <div class="col-md-4 mt-3">
                            <label><span class="mm"></span><span class="en">Month</span><span class="mm">လ</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduMonth" id="month${i}">
                        </div>
                        <div class="col-md-4 mt-3">
                            <label><span class="mm">ရက်</span><span class="en">Day</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduDay" id="day${i}">
                        </div>
                    </div>
                    <div class="d-flex mt-3 pe-3 justify-content-end">
                        <button type="button" data-id="${i}" class="btn btn-danger remove"><i data-id="${i}" class="far fa-trash-alt text-white remove"></i></button></td></tr>
                    </div>
                 </div>
             `);

    $(`#startdate${i}, #year${i}, #month${i}, #day${i}`).on(
      "input",
      function () {
        var year = parseInt(document.getElementById(`year${i}`).value) || 0;
        var month = parseInt(document.getElementById(`month${i}`).value) || 0;
        var day = parseInt(document.getElementById(`day${i}`).value) || 0;
        if (year || month || day) {
          var noOfmonths = year * 12 + month;
          dt = new Date(document.getElementById(`startdate${i}`).value);
          dt.setMonth(dt.getMonth() + noOfmonths);
          dt.setDate(dt.getDate() + day);
          dt.setDate(dt.getDate() - 1);
          $(`#enddate${i}`).val(dt.toISOString().split("T")[0]);
        } else {
          $(`#enddate${i}`).val("");
        }
      },
    );
  });

  document.addEventListener("click", (e) => {
    if (e.target.classList.contains("remove")) {
      var formID = e.target.dataset.id;
      document
        .getElementById("dynamicForm")
        .removeChild(
          document.getElementById(`education-form-${formID}`),
        );
    }
  });
});

/**
 * Check Arrival Date before form submission
 */
employeeForm.addEventListener("submit", (e) => {
  let _apply_date = $('#apply_date').val();
  const apply_date = _apply_date ? new Date(JSON.parse(_apply_date)) : null;

  if (IS_OPENING) return true;
  const arrivalDate = new Date(arrivalDateInputField.value);
  const todayDate = apply_date ? apply_date : new Date();
  const lastDate = new Date(
    arrivalDate.getFullYear(),
    arrivalDate.getMonth() + 1,
    arrivalDate.getDate() + 1,
  );

  // IF "Yes" radio btn is checked don't check anything.
  if (radioBtnYes.checked) return true;

  if (radioBtnNo.checked && todayDate < lastDate) {
    return true;
  } else {
    e.preventDefault();
    arrivalDateInputField.insertAdjacentHTML(
      "afterend",
      "<span class='text-danger'>Need to be more than 1 month.</span>",
    );
    arrivalDateInputField.scrollIntoView();
    arrivalDateInputField.focus();
  }
});
