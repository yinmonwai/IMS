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
    "appointed-letter-attach"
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
                    <div class="col-md-12 mt-3">
                        <label for="eduBackground"><span class="eng">Educational Background</span></label>
                        <input required type="text" name="eduBackground[]" class="mt-3 form-control" value="">
                    </div>
 
                     <div class="col-md-12 mt-3">
                         <label for="institutionName">Institution Name</label>
                         <input required type="text" name="institutionName[]" class="form-control">
                     </div>
 
                     <div class="row mt-4">
                        <div class="col-md-6">
                            <label for="courseStartDate"><span class="eng">Start Date</span></label>
                            <input required type="date" class="mt-3 form-control" name="courseStartDate[]" id="startdate${i}">
                        </div>
                
                        <div class="col-md-6">
                            <label for="courseEndDate"><span class="eng">End Date</span></label>
                            <input required type="date" class="mt-3 form-control" name="courseEndDate[]" id="enddate${i}">
                        </div>

                        <div class="col-md-4 mt-3">
                            <label><span class="mm"></span><span class="eng">Year</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduYear" id="year${i}">
                        </div>

                        <div class="col-md-4 mt-3">
                            <label><span class="mm"></span><span class="eng">Month</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduMonth" id="month${i}">
                        </div>
                        <div class="col-md-4 mt-3">
                            <label><span class="mm"></span><span class="eng">Day</span></label>
                            <input type="number" class="mt-1 form-control" name="impeduDay" id="day${i}">
                        </div>
                     
                     </div>

 
                     <div class="d-flex mt-3 pe-3 justify-content-end">
                         <button type="button" data-id="${i}" class="btn btn-danger remove"><i data-id="${i}" class="far fa-trash-alt text-white remove"></i></button></td></tr>
                     </div>
 
                 </div>
             `);
        $(`#year${i}`).val(0);
        $(`#month${i}`).val(0);
        $(`#day${i}`).val(0);
        $(`#startdate${i}, #year${i}, #month${i}, #day${i}`).change(
            function () {
                var year = parseInt(document.getElementById(`year${i}`).value);
                var month = parseInt(
                    document.getElementById(`month${i}`).value
                );
                var day = parseInt(document.getElementById(`day${i}`).value);
                var noOfmonths = year * 12 + month;
                dt = new Date(document.getElementById(`startdate${i}`).value);
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                $(`#enddate${i}`).val(dt.toISOString().split("T")[0]);
            }
        );
    });

    document.addEventListener("click", (e) => {
        if (e.target.classList.contains("remove")) {
            var formID = e.target.dataset.id;
            document
                .getElementById("dynamicForm")
                .removeChild(
                    document.getElementById(`education-form-${formID}`)
                );
        }
    });
});

/**
 * Check Arrival Date before form submission
 */
employeeForm.addEventListener("submit", (e) => {
    if (IS_OPENING) return true;
    const arrivalDate = new Date(arrivalDateInputField.value);
    const todayDate = new Date();
    const lastDate = new Date(
        arrivalDate.getFullYear(),
        arrivalDate.getMonth() + 1,

        arrivalDate.getDate() + 1
    );

    // IF "Yes" radio btn is checked don't check anything.
    if (radioBtnYes.checked) return true;

    if (radioBtnNo.checked && todayDate < lastDate) {
        return true;
    } else {
        e.preventDefault();
        arrivalDateInputField.insertAdjacentHTML(
            "afterend",
            "<span class='text-danger'>No more than 1 month.</span>"
        );
        arrivalDateInputField.scrollIntoView();
        arrivalDateInputField.focus();
    }
});
