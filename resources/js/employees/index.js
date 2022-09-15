const formHtml = require("./formHtml");
const tabHtml = require("./tabHtml");

const formsArea = document.querySelector("#forms-area");
const tabsArea = document.querySelector("#tabs-area");
const addTab = document.querySelector("#add-tab");

let totalForms = 1;

function resetTabNumbers(removedID) {
    for (let tab of tabsArea.childNodes) {
        if (
            tab.id &&
            tab.id.includes("tab-") &&
            parseInt(tab.id.split("-").at(-1)) > removedID
        ) {
            id = parseInt(tab.id.split("-").at(-1));
            tab.id = `tab-${id - 1}`;
            const tabName = document.querySelector(`#tab-name-${id}`);
            const closeTabBtn = document.querySelector(`#tab-close-btn-${id}`);
            tabName.textContent = `Form ${id - 1}`;
            tabName.id = `tab-name-${id - 1}`;
            closeTabBtn.id = `tab-close-btn-${id - 1}`;
        }
    }
}

addTab.addEventListener("click", () => {
    totalForms++;
    tabsArea.insertAdjacentHTML("beforeend", tabHtml(totalForms));
    formsArea.insertAdjacentHTML("beforeend", formHtml(totalForms));
});

tabsArea.addEventListener("click", (e) => {
    const id = e.target.id;
    if (id.includes("tab-close-btn-")) {
        const formID = id.split("-").at(-1);
        for (let node of tabsArea.childNodes) {
            if (node.id === `tab-${formID}`) {
                tabsArea.removeChild(node);
                totalForms--;
            }
        }
        resetTabNumbers(formID);
    }
});
