import { Form, displayForm, hideForm } from '.././Form.js'

async function create(data) {
  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Create&entity=Groups', content)

  if (!result.ok) {
    throw new Error(`Create failed: ${result.status}`)
  }

  hideForm()
  return result.json().catch(() => null)
}

// const currentForm = NaN
let currentForm
/**
 * @param {Function} [refresh_table] - метод для обновления таблицы после успешного создания
 */
export function initiate(refresh_table) {
  const data = {
    url: 'http://localhost:8000/api/?action=Create&entity=Groups',
    method: 'POST',
    inputs: [
      {
        name: 'name',
        placeholder: 'Наименование',
        require: true,
        type: 'text',
      },
    ],
  }

  
  const options = {
    onCancel: () => hideForm(currentForm),
    onSave: async (payload) => {
      await create(payload)
      refresh_table?.()
    },
    root: '#form-container',
  }
  
  currentForm?.destroy()
  currentForm = new Form('Создание группы', data, options)
  currentForm.render()
  displayForm()
}