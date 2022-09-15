const regionSelect = document.getElementById("region-select");
const districtSelect = document.getElementById("district-select");
const townshipSelect = document.getElementById("township-select");

function createOptionTag(value, text) {
    return `<option value='${value}'>${text}</option>`;
}

function regionRelatedDistrict(discticts) {
    districtSelect.innerHTML = "<option value=''>Select</option>";
    for (var d of discticts) {
        districtSelect.insertAdjacentHTML(
            "beforeend",
            createOptionTag(d.id, d.name)
        );
    }
}

function districtRelatedTownship(townships) {
    townshipSelect.innerHTML = "<option value=''>Select</option>";
    for (var t of townships) {
        townshipSelect.insertAdjacentHTML(
            "beforeend",
            createOptionTag(t.id, t.name)
        );
    }
}

regionSelect.addEventListener("change", (e) => {
    if (e.target.value === "") {
        districtSelect.innerHTML = "<option value=''>Select</option>";
        townshipSelect.innerHTML = "<option value=''>Select</option>";
        districtSelect.disabled = true;
        townshipSelect.disabled = true;
    } else {
        districtSelect.disabled = false;
        regionRelatedDistrict(
            REGION_DISTRICT_TOWNSHIP.find((i) => i.id === e.target.value)
                .districts
        );
    }
});

districtSelect.addEventListener("change", (e) => {
    if (e.target.value === "" || regionSelect.id === "") {
        townshipSelect.innerHTML = "<option value=''>Select</option>";
        townshipSelect.disabled = true;
    } else {
        townshipSelect.disabled = false;
        const { districts } = REGION_DISTRICT_TOWNSHIP.find(
            (i) => i.id === regionSelect.value
        );

        districtRelatedTownship(
            districts.find((i) => i.id === e.target.value).townships
        );
    }
});
