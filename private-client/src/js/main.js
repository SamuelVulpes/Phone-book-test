
import { isAuth, accountExit } from './Account.js';
import { Table } from './table.js';
import { Toast } from './Toast.js';
import { LeftMenu } from './left-menu.js';
// import { Data } from './contract.js';
import { initiate as GroupCreateInitiate } from '.././modalWindow/onAdd/Groups.js';
import { initiate as StudentCreateInitiate } from '.././modalWindow/onAdd/Students.js';
import { initiate as GroupEditInitiate } from '.././modalWindow/onEdit/Groups.js';
import { initiate as StudentEditInitiate } from '.././modalWindow/onEdit/Students.js';


// ПамЯтка
// window.location.origin — протокол, домен и порт (https://example.com).
// window.location.pathname — путь после домена (/path).
// window.location.search — строка запроса с параметрами (?query=1).
// window.location.hash — якорь после решётки (#hash).
// window.location.hostname — только домен без порта (example.com).

const currentUrl = window.location.pathname;

export let icons = {
  'plus': "/images/RiAddFill.svg",
  'redact': "/images/RiPencilFill.svg",
  'update': "/images/RiRepeat2Fill.svg",
  'fulter_on': "/images/RiFilter2Fill.svg",
  'filter_off': "/images/RiFilterOffFill.svg",
  'close': "/images/RiCloseFill.svg",
  'delete': "/images/RiDeleteBin7Fill.svg",
  'eye': "/images/RiEyeFill.svg",
  'eye_off': "/images/RiEyeOffFill.svg",
  'chevron_down': "/images/BiChevronDown.svg",
  'chevron_up': "/images/BiChevronUp.svg",
  'handbook': "/images/RiMenuAddFill.svg",
  'menu_left': "/images/RiMenuFoldLine.svg",
  'menu_right': "/images/RiMenuUnfoldLine.svg",

  'groups': '/images/RiParentFill.svg',
  'users': '/images/RiContactsFill.svg',
}

export function has_class(html_el, target) {
  let classes = html_el.getAttribute('class').split(" ")
  let target_index = classes.indexOf(target)
  if (target_index !== -1) {
    return true;
  }
  return false;
}
export function add_class(html_el, new_class) {
  let classes = html_el.getAttribute('class').split(" ")
  classes.push(new_class)
  html_el.setAttribute('class',classes.join(' '))
}
export function remove_class(html_el, removed_class) {
  let classes = html_el.getAttribute('class').split(" ")
  classes = classes.filter(item => item !== removed_class);
  html_el.setAttribute('class',classes.join(' '));
}
export function replace_class(html_el, target, value) {
  let classes = html_el.getAttribute('class').split(" ")
  let target_index = classes.indexOf(target)
  if (target_index !== -1) {
    classes[target_index] = value;
  }
  html_el.setAttribute('class',classes.join(' '));
}

export function replace_image(html_el, target, value) {
  let style = html_el.getAttribute('style')
  let newStyle = style.replace(target,value)
  html_el.setAttribute('style',newStyle)
}

function bindHeaderActions() {
  function collapseLeftMenu (btn) {
    const collapsed_menu = document.getElementById('left-menu');
    if (has_class(collapsed_menu, 'collapsed')) {
      replace_class(collapsed_menu,'collapsed','open')
      replace_image(btn, icons['menu_right'],icons['menu_left'])
    }
    else if (has_class(collapsed_menu, 'open')) {
      replace_class(collapsed_menu,'open','collapsed')
      replace_image(btn, icons['menu_left'],icons['menu_right'])
    }
  }

  const header = document.querySelector('header')

  header?.addEventListener('click', (e)=>{
    const btn = e.target.closest('button[data-action]');
    if (!btn) return;
    const action = btn.getAttribute('data-action');

    const map = {
        collapselm: () => collapseLeftMenu(btn),
        exit:       () => accountExit(render_page)
    };
    if (typeof map[action] === 'function') map[action]();
  })
}


/**
 * Установка иконок в таблице.
 */
function process_icons() {
  let img_widgets = document.querySelectorAll('*')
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

/**
 * Установка интерактивности для input в table.
 */
function process_inputs() {
  const divs = document.querySelectorAll('.input-container');

  divs.forEach(div => {
    let input = div.querySelector('input')
    input.addEventListener('focus', ()=>{
      add_class(div,'targeted')
    })
    input.addEventListener('blur', ()=>{
      remove_class(div,'targeted')
    })

    let close_btn = div.querySelector('.close')
    close_btn.addEventListener('click', ()=>{
      input.value = ''
    })
  });
}

const methods = {
  tables: [
    '/students',
    '/groups'
  ],
  getGrid: {
    '/students': 'api/?action=GetGrid&entity=Students',
    '/groups': 'api/?action=GetGrid&entity=Groups',
  },
  delete: {
    '/students': 'api/?action=Delete&entity=Students',
    '/groups': 'api/?action=Delete&entity=Groups',
  }
}

async function deleteRow(id) {
  if (!(methods.tables.includes(currentUrl))) return
  let formData = new FormData()
  formData.append('id', id)
  console.log(formData);

  const a = {id: id}

  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(a),
  }

  const response = await fetch(`http://localhost:8000/` + methods.delete[currentUrl], content);
  const data = await response.json();
  
  if (!response.ok){
    showError('Не удалось загрузить контакты');
  }

  getGrid()
}

async function getGrid() {
  if (!(methods.tables.includes(currentUrl))) return

  try {
    const response = await fetch(`http://localhost:8000/` + methods.getGrid[currentUrl]);
    const data = await response.json();
    
    if (!response.ok){
      showError('Не удалось загрузить контакты');
    }

    
    const options = {
      onAdd: () => {
        switch(currentUrl) {
          case '/students':
            StudentCreateInitiate(getGrid)
            break
          case '/groups':
            GroupCreateInitiate(getGrid)
            break
        }
      },
      onDelete: deleteRow,
      onUpdate: getGrid,
      onEdit: (id) => {
        switch(currentUrl) {
          case '/students':
            StudentEditInitiate(getGrid, id)
            break
          case '/groups':
            GroupEditInitiate(getGrid, id)
            break
        }
      },
    }
    let table = new Table(data,options)
    table.render()
  } 
  catch (error) {
    console.error('Error:', error);
  }
}

export const toast = new Toast({ duration: 3000, gap: 10, offset: 20, maxWidth: 340, maxHeight: 300 });

async function render_page() {

  function renderAdminPages() {
    document.body.innerHTML = `
    <header class="menu">
      <div class="flex flex-row gap-18">
        <button id="collapse-btn" class="before-icon" before-img="menu_left" type="button" data-action="collapselm"></button>
        <div id="project-logo">
          <img src="/images/logo.png" alt="Логотип" width="40" height="40">
          <p class="logo">Телефонный справочник</p>
        </div>
      </div>
      <div>
        <button id="exit-btn" class="red-button-stroke" data-action="exit">Выйти</button>
      </div>
    </header>

    <div id="main">
      <div id="left-menu" class="open menu">
        <!-- Кнопки получаются по запросу api -->
      </div>
      <div id="content">
        <!-- Контент получается по запросу api -->
      </div>
    </div>
    <div id="form-container" style="display: none;"></div>
    `

    let leftMenu = new LeftMenu('left-menu')

    leftMenu.api_get()
    bindHeaderActions()
    process_inputs()
    process_icons()
    getGrid()
  }
  const auth = await isAuth(renderAdminPages)
  toast.render()
  
  if (!auth) return
  renderAdminPages()
  toast.render()

}

// Загрузка при открытии страницы
document.addEventListener('DOMContentLoaded', render_page);