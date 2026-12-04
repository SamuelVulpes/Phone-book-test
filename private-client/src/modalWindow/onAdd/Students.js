import { Form, displayForm, hideForm } from '.././Form.js'


async function create(data) {
  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Create&entity=Students', content)

  if (!result.ok) {
    throw new Error(`Create failed: ${result.status}`)
  }

  hideForm()
  return result.json().catch(() => null)
}

async function getGroups() {
    const result = await fetch('http://localhost:8000/api/?action=GetAll&entity=Groups')
    
    return result.json()
}

let currentForm
/**
 * @param {Function} [refresh_table] - метод для обновления таблицы после успешного создания
 */
export async function initiate(refresh_table) {

  const data = {
    url: 'http://localhost:8000/api/?action=Create&entity=Students',
    method: 'POST',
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
      await create(payload)
      refresh_table?.()
    },
    root: '#form-container',
  }
  
  currentForm?.destroy()
  currentForm = new Form('Создание студента', data, options)
  currentForm.render()
  
  displayForm()
}