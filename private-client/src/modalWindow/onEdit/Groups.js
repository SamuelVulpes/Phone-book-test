import { Form, displayForm, hideForm } from '.././Form.js'

async function update(id, data) {
  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Update&entity=Groups&id='+id, content)

  if (!result.ok) {
    throw new Error(`Update failed: ${result.status}`)
  }

  hideForm()
  return result.json().catch(() => null)
}

async function getValues(id) {

  const response = await fetch('http://localhost:8000/api/?action=GetById&entity=Groups&id='+id)
  const data = await response.json();

  if (!response.ok) {
    throw new Error(`Create failed: ${response.status}`)
  }
  
  return data
}

let currentForm
/**
 * @param {Function} [refresh_table] - метод для обновления таблицы после успешного обновления
 * @param {Array} [id] - id редактируемой записи
 */
export async function initiate(refresh_table, id) {

  const data = {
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
      await update(id, payload)
      refresh_table?.()
    },
    root: '#form-container',
  }

  // Получение данных через API для отображения в select
  let values = await getValues(id)
  
  currentForm?.destroy()
  currentForm = new Form('Редактирование группы', data, options)
  currentForm.render()
  currentForm.setValues(values)
  displayForm()
}