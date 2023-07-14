export function landrenttable(landRents, profileStatus) {
    let rows = "";
    $.each(landRents, (key, item) => {
        let landInform = "";
        let period = formatPeriod(...item.leasePeriod.split(","));

        switch (item.information) {
            case 0:
                landInform =
                    '<td><span class="mm">မူလ</span><span class="en">As Per Proposal</span></td>';
                break;

            case 1:
                landInform =
                    '<td><span class="mm">ပထမအကြိမ်</span><span class="en">First Time Extenstion</span></td>';
                break;

            case 2:
                landInform =
                    '<td><span class="mm">ဒုတိယအကြိမ်</span><span class="en">Second Times Extenstion</span></td>';
                break;

            case 3:
                landInform =
                    '<td><span class="mm">ထပ်တိုး</span><span class="en">Another Extension</span></td>';
                break;
        }

        let landRentData =
            "<tr>" +
            landInform +
            "<td>" +
            item.leaseStartDate +
            "</td>\
                              <td>" +
            item.leaseEndDate +
            "</td>\
                              <td>" +
            period +
            "</td>";
        if (profileStatus != 2) {
            landRentData +=
                '<td><button data-show-modal="LandRentModal" id="viewLandRentBtn" class="btn btn-warning btn-sm btn-sm" type="button" value="' +
                item.id +
                '" >\
              <i class="fas fa-edit"></i></button>&nbsp;&nbsp;<button class="btn btn-danger delete_landRent btn-sm" type="button" value="' +
                item.id +
                '" >\
              <i class="far fa-trash-alt"></i></button></td></tr>';
        } else {
            landRentData += "</tr>";
        }
        rows += landRentData;
    });
    return rows;
}
