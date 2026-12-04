
import { Table } from './table.js';
import { LeftMenu } from './left-menu.js';
// import { Data } from './contract.js';
import { initiate as GroupCreateInitiate } from '.././modalWindow/onAdd/Groups.js';
import { initiate as StudentCreateInitiate } from '.././modalWindow/onAdd/Students.js';
import { initiate as GroupEditInitiate } from '.././modalWindow/onEdit/Groups.js';
import { initiate as StudentEditInitiate } from '.././modalWindow/onEdit/Students.js';


let leftMenu = new LeftMenu('left-menu')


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

function process_collapse_btn() {
    const button = document.getElementById('collapse-btn');
    const collapsed_menu = document.getElementById('left-menu');
    
    button.addEventListener('click', function() {
        if (has_class(collapsed_menu, 'collapsed')) {
            replace_class(collapsed_menu,'collapsed','open')
        }
        else if (has_class(collapsed_menu, 'open')) {
            replace_class(collapsed_menu,'open','collapsed')
        }
    })
}

// /**
//  * Установка иконок по всему документу.
//  */
// function  process_icons() {
//     let img_widgets = document.querySelectorAll('div')
//     img_widgets.forEach(img_widget => {
//       let sides = [] 
//       if (img_widget.getAttribute('before-img')) sides.push('before')
//       if (img_widget.getAttribute('after-img')) sides.push('after')
//       if (sides.length < 1) return

//       sides.map(side => {
//         let icon = img_widget.getAttribute(`${side}-img`);
//         if (!icon) return;
        
//         const url = icons[icon];
//         if (!url) return;
//         img_widget.setAttribute('style', `--${side}-icon-url: url("${url}");`);
//       })
//     });
//   }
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
    console.log(id);
    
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


function main () {
    leftMenu.api_get()


    process_collapse_btn()
    // process_icons()
    process_inputs()

    getGrid()
}


// Загрузка при открытии страницы
document.addEventListener('DOMContentLoaded', main);