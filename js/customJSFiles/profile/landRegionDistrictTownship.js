const regionSelectLand = document.getElementById("regionLandSelect");
const districtSelectLand = document.getElementById("districtLandSelect");
const townshipSelectLand = document.getElementById("townshipLandSelect");

function createOptionTagLand(value, text) {
    return `<option value='${value}'>${text}</option>`;
}

function regionLandDistrict(discticts) {
    districtSelectLand.innerHTML = "<option value=''>Select</option>";
    for (var d of discticts) {
        districtSelectLand.insertAdjacentHTML(
            "beforeend",
            createOptionTagLand(d.id, d.name)
        );
    }
}

function LanddistrictRelatedTownship(townships) {
    townshipSelectLand.innerHTML = "<option value=''>Select</option>";
    for (var t of townships) {
        townshipSelectLand.insertAdjacentHTML(
            "beforeend",
            createOptionTagLand(t.id, t.name)
        );
    }
}

regionSelectLand.addEventListener("change", (e) => {
    if (e.target.value === "") {
        districtSelectLand.innerHTML = "<option value=''>Select</option>";
        townshipSelectLand.innerHTML = "<option value=''>Select</option>";
        districtSelectLand.disabled = true;
        townshipSelectLand.disabled = true;
    } else {
        districtSelectLand.disabled = false;
        regionLandDistrict(
            REGION_DISTRICT_TOWNSHIP.find((i) => i.id === e.target.value)
                .districts
        );
    }
});

districtSelectLand.addEventListener("change", (e) => {
    if (e.target.value === "" || regionSelectLand.id === "") {
        townshipSelectLand.innerHTML = "<option value=''>Select</option>";
        townshipSelectLand.disabled = true;
    } else {
        townshipSelectLand.disabled = false;
        const { districts } = REGION_DISTRICT_TOWNSHIP.find(
            (i) => i.id === regionSelectLand.value
        );

        LanddistrictRelatedTownship(
            districts.find((i) => i.id === e.target.value).townships
        );
    }
});
