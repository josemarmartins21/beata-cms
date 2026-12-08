import { el } from "../utils/dom.js";

/**
 * Tabela declarativa.
 * columns: [{ key, label, render?(row) -> Node|string, align? }]
 * rows: array
 */
export function dataTable(columns, rows, { empty = null } = {}) {
    if (!rows || rows.length === 0) {
        return empty || el("p", { class: "table-empty", text: "Sem registos para apresentar." });
    }
    const thead = el(
        "thead",
        {},
        el("tr", {}, columns.map((c) =>
            el("th", { class: c.align === "right" ? "th--right" : "", text: c.label })
        )),
    );
    const tbody = el(
        "tbody",
        {},
        rows.map((row) =>
            el(
                "tr",
                {},
                columns.map((c) => {
                    const content = c.render ? c.render(row) : row[c.key];
                    return el("td", { class: c.align === "right" ? "td--right" : "" }, content ?? "—");
                }),
            )
        ),
    );
    return el("div", { class: "table-wrapper" }, el("table", { class: "data-table" }, thead, tbody));
}
