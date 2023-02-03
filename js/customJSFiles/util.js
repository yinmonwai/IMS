/**
 *
 * @param {number} year
 * @param {number} month
 * @param {number} day
 */
function formatPeriod(year, month, day) {
    const date = { year, month, day };
    return Object.entries(units)
        .map(([k, v]) => `<span class="${k}">${formatDate(date, v)}</span>`)
        .join("");
}

const units = {
    mm: { year: "နှစ်", month: "လ", day: "ရက်", sep: "၊ ", plural: "" },
    en: { year: "year", month: "month", day: "day", sep: ", ", plural: "s" },
};

/**
 *
 * @param {{ year: number, month: number, day: number }} date
 */
function formatDate(date, units) {
    return Object.entries(date)
        .flatMap(([k, v]) =>
            +v ? v + " " + units[k] + (v > 1 ? units.plural : "") : []
        )
        .join(units.sep);
}

