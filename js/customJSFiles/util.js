const units = { year: "နှစ်", month: "လ", day: "ရက်", sep: "၊ " };
/**
 *
 * @param {{ year: number, month: number, day: number }} date
 */
function formatDateMM(date) {
    return Object.entries(date)
        .flatMap(([k, v]) => (+v ? v + " " + units[k] : []))
        .join(units.sep);
}
