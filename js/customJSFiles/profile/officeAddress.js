const regionOffice = document.getElementById("SelectRegionOffice");
const districtOffice = document.getElementById("SelectDistrictOffice");
const townshipOffice = document.getElementById("SelectTownshipOffice");

function createOpTag(value, text) {
    return `<option value='${value}'>${text}</option>`;
}

function regionDistrict(discticts) {
    districtOffice.innerHTML = "<option value=''>Select</option>";
    for (var d of discticts) {
        districtOffice.insertAdjacentHTML(
            "beforeend",
            createOpTag(d.id, d.name)
        );
    }
}

function distRelatedTownship(townships) {
    townshipOffice.innerHTML = "<option value=''>Select</option>";
    for (var t of townships) {
        townshipOffice.insertAdjacentHTML(
            "beforeend",
            createOpTag(t.id, t.name)
        );
    }
}

regionOffice.addEventListener("change", (e) => {
    if (e.target.value === "") {
        districtOffice.innerHTML = "<option value=''>Select</option>";
        townshipOffice.innerHTML = "<option value=''>Select</option>";
        districtOffice.disabled = true;
        townshipOffice.disabled = true;
    } else {
        districtOffice.disabled = false;
        regionDistrict(
            REGION_DISTRICT_TOWNSHIP.find((i) => i.id === e.target.value)
                .districts
        );
    }
});

districtOffice.addEventListener("change", (e) => {
    if (e.target.value === "" || regionOffice.id === "") {
        townshipOffice.innerHTML = "<option value=''>Select</option>";
        townshipOffice.disabled = true;
    } else {
        townshipOffice.disabled = false;
        const { districts } = REGION_DISTRICT_TOWNSHIP.find(
            (i) => i.id === regionOffice.value
        );

        distRelatedTownship(
            districts.find((i) => i.id === e.target.value).townships
        );
    }
});
