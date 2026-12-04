import { icons,has_class,add_class,remove_class,replace_class } from './main.js';

export class LeftMenu {
  
  /**
   * @param {String} root_id - id контейнера куда рендерить
   */ 
  constructor (root_id) {
    this.root = document.getElementById(root_id);
  }

  async api_get () {
    try {
      const response = await fetch(`http://localhost:8000/api/?action=GetSections`);
      const data = await response.json();

      if (response.ok) {
          this.render(data);
      } else {
          showError('Не удалось загрузить контакты');
      }
    }
    catch (error) {
      console.error('Error:', error);
    }
  }

  render(data) {
    if (!this.root) return;

    this.root.innerHTML = data['sections'].map(item => {
      return this.format(item)
    }).join('')

    this.process_icons()
    this.process_accordions()
    // this.process_links()
  }

  format(element) {
    const currentUrl = window.location.pathname;
    if ('sections' in element) {
      // console.log();
      let sections = element.sections.map(section => {
        return this.format(section)
      }).join('')

      let open = "";
      if (sections.includes(`href="${currentUrl}"`)) open = "open"
      
      
      return `
      <div class="accordion ${open}" >
        <div 
          class="accordion-header before-icon after-icon" 
          before-img="${element.icon}" 
          after-img="chevron_down">
            ${element.placeholder}
        </div>
        <div class="accordion-content">${sections}</div>
      </div>
      `
    }
    let active = ""
    if (`/${element.name}` == currentUrl) active = 'active'
    let a = `
    <a href="/${element.name}" class="before-icon ${active  }" before-img="${element.icon}">
      ${element.placeholder}
    </a>
    `

    return a
  }


  /**
   * Установка иконок в левом меню.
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

  process_accordions() {
    let accordions = this.root.querySelectorAll('.accordion')
    
    accordions.forEach(accordion => {
      let header = accordion.querySelector('.accordion-header')
      header.addEventListener('click', ()=>{
        if (has_class(accordion,'open')) remove_class(accordion,'open')
        else add_class(accordion,'open')
      })
    })
  }
}