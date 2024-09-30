/**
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
 * @param {{ year: number, month: number, day: number }} date
 */
function formatDate(date, units) {
  return Object.entries(date)
    .flatMap(([k, v]) =>
      +v ? v + " " + units[k] + (v > 1 ? units.plural : "") : []
    )
    .join(units.sep);
}

function en2mm_date(dateString) {
    if (!dateString) return '';

    // Create a new Date object
    const date = new Date(dateString);

    // Use Intl.DateTimeFormat to get the day, month, and year separately
    const day = new Intl.DateTimeFormat('my-MM', { day: '2-digit' }).format(date);
    const month = new Intl.DateTimeFormat('my-MM', { month: '2-digit' }).format(date);
    const year = new Intl.DateTimeFormat('my-MM', { year: 'numeric' }).format(date);

    // Combine them with '-' separator
    return `${day}-${month}-${year}`;
}
