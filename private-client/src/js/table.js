// import { randomInt } from 'node:crypto';
import { icons,has_class,add_class,remove_class,replace_class } from './main.js';

export class Table {
    /**
     * @param {String} root_id - id контейнера куда рендерить
     * @param {Object} data - ответ API (data или data.grid)
     * @param {Object} [options] - привязка методов к внутренним функциям таблицы
     * @param {Function} [options.onEdit]
     * @param {Function} [options.onHide] - спрятать запись
     * @param {Function} [options.onDelete] - удаление записи
     * @param {Function} [options.onAdd] - создание записи
     * @param {Function} [options.onUpdate]
     * @param {Function} [options.onFilter] - отмена фильтрации
     * @param {HTMLElement|string} [options.root='#content'] - контейнер, куда рендерить
     */
    constructor(data, options = {}) {
        this.data = data;
        this.options = options;
        this.root = typeof options.root === 'string'
            ? document.querySelector(options.root)
            : (options.root ?? document.getElementById('content'));

        this.model = null;
        this._filters = {};
    }

    /* ---------- Публичный API ---------- */

    render() {
        if (!this.root) return;

        const grid = this.data?.grid ?? this.data;
        if (!grid || !Array.isArray(grid.columns) || grid.columns.length === 0) {
            this.root.innerHTML = '<h1>Группы</h1><p>Нет данных</p>';
            return this;
        }

        this.model = this.buildTableModel(grid);

        this.root.innerHTML = `
            <h1>${this.escapeHtml(grid.title ?? 'Группы')}</h1>
            <div id="catalog">
                <div id="catalog-control">
                    <button class="icon-container before-icon" data-action="add" before-img="plus">
                    </button>
                    <div class="flex-row gap-10">
                        <button class="icon-container before-icon" data-action="update" before-img="update">
                        </button>
                        <button class="icon-container before-icon" data-action="filter" before-img="filter_off">
                        </button>
                    </div>
                </div>
                <table style="${this.model.styleVars}">
                    <thead style="display: grid;">
                        <tr style="display: flex;">
                            <th class="col-redact"></th>
                            ${this.model.columns.map(col => `
                                <th class="input-container ${col.className}"
                                    data-field="${this.escapeHtml(col.field)}"
                                    style="width:calc(${col.width}*1px);min-width:max(calc(${col.width}*1px),40px);flex:${col.width} 0 auto;">
                                    <div><h3>${this.escapeHtml(col.name)}</h3></div>
                                    <div class="flex-row">
                                        <input type="text"
                                               name="${this.escapeHtml(col.field)}"
                                               autocomplete="off"
                                               placeholder="Фильтр"
                                               data-filter-field="${this.escapeHtml(col.field)}">
                                        <button class="icon-container before-icon close" type="button" before-img="close">
                                        </button>
                                    </div>
                                </th>
                            `).join('')}
                            <!--- <th class="col-hide"></th> --->
                            <th class="col-delete"></th>
                        </tr>
                    </thead>
                    <tbody style="display: grid;">
                        ${this.model.rows.map(row => this.renderRow(row, this.model.columns)).join('')}
                    </tbody>
                    <tfoot></tfoot>
                </table>
            </div>
        `;

        // Внешние хелперы из main.js
        this.process_icons();
        if (typeof process_inputs === 'function') process_inputs();

        this.bindTableActions();
        return this;
    }

    /* ---------- Модель ---------- */

    buildTableModel(grid) {
        const columns = grid.columns.map(col => {
            const width = Number.isInteger(col.width) && col.width > 0 ? col.width : 180;
            const field = String(col.field ?? col.name ?? '');
            return {
                name: String(col.name ?? ''),
                field,
                type: col.type ?? 'string',
                width,
                className: `col-${field || this.slugify(col.name)}`,
                values: Array.isArray(col.values) ? col.values : [],
                cssVar: `--col-${field || this.slugify(col.name)}-size`
            };
        });

        const styleVars = [
            '--fixed-side: 56;',
            ...columns.map(c => `${c.cssVar}: ${c.width};`)
        ].join(' ');

        const rowCount = Array.isArray(grid.rows) && grid.rows.length
            ? grid.rows.length
            : (columns[0]?.values.length ?? 0);

        const rows = Array.from({ length: rowCount }, (_, i) => {
            const data = {};
            columns.forEach(c => { data[c.field] = c.values[i]; });
            return {
                id: grid.rows?.[i]?.id ?? i,
                data
            };
        });

        return { columns, rows, styleVars };
    }

    /* ---------- Рендер строки ---------- */

    renderRow(row, columns) {
        const cells = columns.map(col => {
            const raw = row.data[col.field];
            return `<td class="${col.className}" style="width:calc(${col.width}*1px);min-width:max(calc(${col.width}*1px),40px);flex:${col.width} 0 auto;">${this.formatCell(raw, col.type)}</td>`;
        }).join('');

        return `
            <tr data-row-id="${this.escapeHtml(String(row.id))}">
                <td class="col-redact">
                    <button class="icon-container close" type="button" data-action="edit">
                        <div class="before-icon blue" before-img="redact"></div>
                    </button>
                </td>
                ${cells}
                <!--- <td class="col-hide">
                    <button class="icon-container close" type="button" data-action="hide">
                        <div class="before-icon blue" before-img="eye"></div>
                    </button>
                </td> --->
                <td class="col-delete">
                    <button class="icon-container close" type="button" data-action="delete">
                        <div class="before-icon blue" before-img="delete"></div>
                    </button>
                </td>
            </tr>
        `;
    }

    /* ---------- Форматирование значения ---------- */

    formatCell(value, type) {
        if (value === undefined || value === null) return '';

        switch (type) {
            case 'bool':
                return value ? 'Да' : 'Нет';

            case 'array': {
                if (!Array.isArray(value)) return this.escapeHtml(String(value));

                return value.map(item => {
                    // Элемент — объект {code, label, color?}
                    if (item && typeof item === 'object' && !Array.isArray(item)) {
                        const label = item.label ?? item.code ?? '';
                        const color = item.color
                            ? ` style="background:${this.escapeHtml(String(item.color))}"`
                            : '';
                        const title = item.code
                            ? ` title="${this.escapeHtml(String(item.code))}"`
                            : '';
                        return `<span class="badge"${color}${title}>${this.escapeHtml(String(label))}</span>`;
                    }
                    // Элемент — примитив
                    return `<span class="badge">${this.escapeHtml(String(item))}</span>`;
                }).join(' ');
            }

            case 'number': {
                const n = Number(value);
                if (Number.isNaN(n)) return this.escapeHtml(String(value));
                return this.escapeHtml(n.toLocaleString('ru-RU'));
            }

            case 'date': {
                const d = new Date(value);
                if (Number.isNaN(d.getTime())) return this.escapeHtml(String(value));
                return this.escapeHtml(d.toLocaleDateString('ru-RU'));
            }

            case 'enum': {
                const code = typeof value === 'object' ? value.code : value;
                const label = typeof value === 'object' ? value.label : value;
                const color = typeof value === 'object' ? value.color : null;
                const style = color ? ` style="background:${this.escapeHtml(String(color))}"` : '';
                const title = code && code !== label
                    ? ` title="${this.escapeHtml(String(code))}"`
                    : '';
                return `<span class="badge"${style}${title}>${this.escapeHtml(String(label))}</span>`;
            }

            case 'image': {
                const src = String(value);
                return `<img src="${this.escapeHtml(src)}" alt="" class="cell-image" loading="lazy">`;
            }

            case 'link': {
                const href = String(value);
                return `<a href="${this.escapeHtml(href)}" class="cell-link">${this.escapeHtml(href)}</a>`;
            }

            case 'string':
            default:
                return this.escapeHtml(String(value));
        }
    }

    /* ---------- События ---------- */

    bindTableActions() {
        const tbody = this.root.querySelector('tbody');
        const control = this.root.querySelector('#catalog-control');

        tbody?.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;

            const tr = btn.closest('tr');
            const rowId = tr?.getAttribute('data-row-id');
            const action = btn.getAttribute('data-action');
            const row = this.model.rows.find(r => String(r.id) === String(rowId));
            if (!row) return;

            const handler = {
                edit:   this.options.onEdit,
                // hide:   this.options.onHide,
                delete: this.options.onDelete
            }[action];

            if (typeof handler === 'function') {
                handler(row.id, { ...row.data });
            }
        });

        control?.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;
            const action = btn.getAttribute('data-action');
            const map = {
                add:    this.options.onAdd,
                update: this.options.onUpdate,
                filter: this.options.onFilter
            };
            if (typeof map[action] === 'function') map[action]();
        });

        this.root.querySelectorAll('thead input[data-filter-field]').forEach(input => {
            input.addEventListener('input', () => this.applyFilters());
        });

        this.root.querySelectorAll('thead .input-container .close').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.closest('.input-container')?.querySelector('input');
                if (input) {
                    input.value = '';
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        });
    }

    /* ---------- Фильтрация ---------- */

    applyFilters() {
        const filters = {};
        this.root.querySelectorAll('thead input[data-filter-field]').forEach(inp => {
            const v = inp.value.trim().toLowerCase();
            if (v) filters[inp.getAttribute('data-filter-field')] = v;
        });
        this._filters = filters;

        this.root.querySelectorAll('tbody tr').forEach(tr => {
            const rowId = tr.getAttribute('data-row-id');
            const row = this.model.rows.find(r => String(r.id) === String(rowId));
            if (!row) return;

            const matches = Object.entries(filters).every(([field, needle]) => {
                const val = row.data[field];
                return this._valueMatches(val, needle);
            });

            tr.style.display = matches ? '' : 'none';
        });
    }

    /* ---------- Утилиты ---------- */

    _valueMatches(val, needle) {
        if (Array.isArray(val)) {
            return val.some(item => {
                if (item && typeof item === 'object') {
                    // ищем и по label, и по code
                    return [item.label, item.code]
                        .filter(Boolean)
                        .some(v => String(v).toLowerCase().includes(needle));
                }
                return String(item).toLowerCase().includes(needle);
            });
        }
        if (val && typeof val === 'object') {
            return [val.label, val.code]
                .filter(Boolean)
                .some(v => String(v).toLowerCase().includes(needle));
        }
        return String(val ?? '').toLowerCase().includes(needle);
    }


  slugify(str) {
    return String(str)
      .toLowerCase()
      .replace(/[^a-z0-9а-яё]+/gi, '-')
      .replace(/^-+|-+$/g, '') || 'col';
  }

    
  /**
   * Установка иконок в таблице.
   */
  process_icons() {
    let img_widgets = this.root.querySelectorAll('*')
    img_widgets.forEach(img_widget => {
      let sides = [] 
      if (img_widget.getAttribute('before-img')) sides.push('before')
      if (img_widget.getAttribute('after-img')) sides.push('after')
      if (sides.length < 1) return

      let style = ""
      sides.map(side => {
        let icon = img_widget.getAttribute(`${side}-img`);
        if (!icon) return;
        
        const url = icons[icon];
        if (!url) return;
        style = style + `--${side}-icon-url: url("${url}");`
      })
      img_widget.setAttribute('style', style);
    });
  }

  escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
}