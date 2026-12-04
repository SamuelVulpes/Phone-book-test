

export class Form {
  /**
   * @param {String} name - заголовок формы
   * @param {Object} data - объект с информацией об элементах формы
   * @param {String} [data.url] - ссылка для отправки запроса
   * @param {String} [data.method] - метод отправки запроса
   * @param {Array} data.inputs - описание полей
   * @param {Object} [options]
   * @param {Function} [options.onSave] - функция сохранения записи
   * @param {Function} [options.onCancel] - функция отмены
   * @param {HTMLElement|string} [options.root='#form-container'] - контейнер для рендера
   */
  constructor(name, data, options = {}) {
    this.data = data
    this.name = name
    this.options = options
    this.root = typeof options.root === 'string'
      ? document.querySelector(options.root)
      : (options.root ?? document.getElementById('form-container'))
    this.model = {}
  }

  setOptions(options) {
    this.options = options
  }

  render() {
    if (!this.root) return

    this.bindModel()

    this.root.innerHTML = `
      <form>
        <h1>${this.name}</h1>
        <div id="form-inputs">
          ${this.model.inputs.map(input => `${input}`).join('')}
        </div>
        <div id="form-actions">
          <button type="button" id="cancel" data-action="cancel" class="button red-button-stroke">Отмена</button>
          <button type="submit" id="submit" data-action="submit" class="button blue-button">Сохранить</button>
        </div>
      </form>
    `

    this.bindActions()
  }

  bindModel() {
    this.model.inputs = []

    this.data.inputs.forEach(input => {
      switch (input.type) {
        case 'text':
          this.model.inputs.push(`
            <input
              type="text"
              autocomplete="off"
              name="${input.name}"
              placeholder="${input.placeholder ?? ''}"
              ${input.require ? 'required' : ''}
            >
          `)
          break
        case 'char':
          this.model.inputs.push(`
            <textarea
              name="${input.name}"
              placeholder="${input.placeholder ?? ''}"
              ${input.require ? 'required' : ''}
            ></textarea>
          `)
          break
        case 'select':
          this.model.inputs.push(`
            <select name="${input.name}" ${input.require ? 'required' : ''}>
              ${(input.selectVariants ?? [])
                .map(v => `<option value="${v.id}">${v.placeholder}</option>`)
                .join('')}
            </select>
          `)
          break
        case 'phoneNumber':
          this.model.inputs.push(`
            <input
              type="tel"
              name="${input.name}"
              placeholder="${input.placeholder ?? ''}"
              ${input.require ? 'required' : ''}
            >
          `)
          break
      }
    })
  }

  bindActions() {
    // снимаем предыдущий, если был
    this.unbindActions()

    this._onClick = (e) => {
      const btn = e.target.closest('button[data-action]')
      if (!btn) return

      const action = btn.getAttribute('data-action')
      const handlers = {
        cancel: () => this.options.onCancel?.(),
        submit: (event) => this.submit(event),
      }
      const handler = handlers[action]
      if (typeof handler === 'function') handler(e)
    }

    this.root?.addEventListener('click', this._onClick)
  }

  async submit(event) {
    event.preventDefault()

    const form = this.root.querySelector('form')
    if (!form) return

    // Встроенная валидация HTML5
    if (!form.reportValidity()) return

    const formData = new FormData(form)
    const payload = Object.fromEntries(formData.entries())

    // Используем url/method из data, с дефолтами
    const url = this.data.url ?? '/api/contact'
    const method = this.data.method ?? 'POST'

    try {
      if (typeof this.options.onSave === 'function') {
        // Делегируем сохранение наружу — create() сам сделает запрос
        await this.options.onSave(payload)
      } else {
        // Fallback: сами отправляем запрос
        const response = await fetch(url, {
          method,
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        })

        if (!response.ok) {
          throw new Error(`Request failed: ${response.status}`)
        }
        
      }
    } catch (err) {
      console.error('Form submit error:', err)
    }
  }

  /**
   * @param {Array} [data] - данные записи
   */
  setValues (data) {
    const root = this.root
    Object.entries(data).forEach(([key,value]) => {
      const itemWidget = root.querySelector(`[name="${key}"]`)
      this.setValue(itemWidget, value)
    })
  }
  setValue(itemWidget, value) {
    if (!itemWidget) return
    itemWidget.value = value
  }

  unbindActions() {
    if (this._onClick) {
      this.root?.removeEventListener('click', this._onClick)
      this._onClick = null
    }
  }

  destroy() {
    this.unbindActions()
  }
}

export function displayForm() {
  const form = document.getElementById('form-container')
  if (form) {
    form.style.display = 'flex'
  }
}
export function hideForm(currentForm) {
  const form_container = document.getElementById('form-container')
  if (form_container) {
    form_container.style.display = 'none'
    const form = form_container.querySelector('form')
    form?.remove()
  }
  currentForm?.destroy()
  currentForm = null
}