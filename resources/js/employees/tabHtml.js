module.exports = (id) => {
    return `
    <div id="tab-${id}" style="min-width: 120px; height:30px;" class="ms-2 bg-green d-flex flex-nowrap align-items-center justify-content-around">
        <span id='tab-name-${id}' class="text-white">Form ${id}</span>
        <i id="tab-close-btn-${id}" class="fas fa-times fa-sm text-white"></i>
    </div>
    `;
};
