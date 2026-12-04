import { Form, displayForm, hideForm } from '.././Form.js'


async function update(id, data) {
  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Update&entity=Students&id='+id, content)

  if (!result.ok) {
    throw new Error(`Update failed: ${result.status}`)
  }

  hideForm()
  return result.json().catch(() => null)
}

async function getValues(id) {

  const response = await fetch('http://localhost:8000/api/?action=GetById&entity=Students&id='+id)
  const data = await response.json();

  if (!response.ok) {
    throw new Error(`Create failed: ${response.status}`)
  }
  
  return data
}

async function getGroups() {
    const result = await fetch('http://localhost:8000/api/?action=GetAll&entity=Groups')
    
    return result.json()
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
        name: 'surname',
        placeholder: 'Фамилия',
        require: true,
        type: 'text',
      },
      {
        name: 'name',
        placeholder: 'Имя',
        require: true,
        type: 'text',
      },
      {
        name: 'patronymic',
        placeholder: 'Отчество',
        require: false,
        type: 'text',
      },
      {
        name: 'phone_number',
        placeholder: 'Телефон',
        require: false,
        type: 'text',
      },
      {
        name: 'group_id',
        placeholder: 'ID группы',
        require: true,
        type: 'select',
        selectVariants: [
          { id: '', placeholder: 'Выберите группу', selected: true, disabled: true },
        ],
      }
    ],
  }

  const groups = await getGroups()
  groups.forEach(group => {
    data.inputs[4].selectVariants.push({ id: group.id, placeholder: group.name })
  })

  const options = {
    onCancel: () => hideForm(currentForm),
    onSave: async (payload) => {
      await update(id, payload)
      refresh_table?.()
    },
    root: '#form-container',
  }

  // Получение данных через API для корректного
  let values = await getValues(id)
  
  currentForm?.destroy()
  currentForm = new Form('Редактирование студента', data, options)
  currentForm.render()
  currentForm.setValues(values)
  
  displayForm()
}