/**
 * Класс для вывода всплывающих сообщений в правом верхнем углу экрана.
 * Стили подключаются отдельно (см. toast.css).
 */
export class Toast {
  /**
   * @param {Object} options
   * @param {number} [options.duration=3000] - время до удаления в мс
   * @param {number} [options.gap=10] - расстояние между сообщениями в px
   * @param {number} [options.offset=20] - отступ от края экрана в px
   * @param {number} [options.maxMessages=5] - максимальное количество сообщений
   * @param {number} [options.maxWidth=340] - максимальная ширина сообщения в px
   * @param {number} [options.maxHeight=120] - максимальная высота одного сообщения в px
   */
  constructor(options = {}) {
    this.options = {
      duration:     3000,
      gap:          10,
      offset:       20,
      maxMessages:  5,
      maxWidth:     340,
      maxHeight:    120,
      ...options,
    };

    // Массив активных сообщений (в порядке добавления: новые в начале)
    this.messages = [];

    this.container = document.createElement('div');
    this.container.className = 'toast-container';

    // CSS-переменные для контейнера — стили читают их из toast.css
    this.container.style.setProperty('--toast-gap', `${this.options.gap}px`);
    this.container.style.setProperty('--toast-offset', `${this.options.offset}px`);

    this.render();
    this._updateContainerHeight();
  }

  render() {
    document.body.appendChild(this.container);
  }

  /**
   * Пересчёт максимальной высоты контейнера на основании лимита сообщений.
   * Берём худший случай: каждое сообщение по maxHeight.
   */
  _updateContainerHeight() {
    const n = this.options.maxMessages;
    const h = this.options.maxHeight;
    const gap = this.options.gap;
    // n сообщений + (n - 1) промежутков между ними
    const maxHeight = n * h + Math.max(0, n - 1) * gap;
    this.container.style.setProperty('--toast-container-max-height', `${maxHeight}px`);
  }

  /**
   * Показать сообщение.
   * @param {string} message - текст
   * @param {'info'|'success'|'error'|'warning'} type - тип
   */
  show(message, type = 'info') {
    const el = document.createElement('div');
    el.className = `toast-item toast-${type}`;
    el.textContent = message;

    // Лимиты одного сообщения — тоже через CSS-переменные
    el.style.setProperty('--toast-max-width', `${this.options.maxWidth}px`);
    el.style.setProperty('--toast-max-height', `${this.options.maxHeight}px`);

    el.addEventListener('click', () => this._dismiss(el));

    // Новые — сверху
    this.container.prepend(el);
    this.messages.unshift(el);

    // Автоудаление
    const timer = setTimeout(() => this._dismiss(el), this.options.duration);
    el._toastTimer = timer;

    // Если превышен лимит — удаляем самые старые (в конце списка)
    while (this.messages.length > this.options.maxMessages) {
      const oldest = this.messages.pop();
      this._dismiss(oldest);
    }

    return el;
  }

  info(msg)    { return this.show(msg, 'info'); }
  success(msg) { return this.show(msg, 'success'); }
  error(msg)   { return this.show(msg, 'error'); }
  warning(msg) { return this.show(msg, 'warning'); }

  _dismiss(el) {
    if (!el || el._removed) return;
    el._removed = true;

    clearTimeout(el._toastTimer);

    // Убираем из массива активных
    const idx = this.messages.indexOf(el);
    if (idx !== -1) this.messages.splice(idx, 1);

    el.classList.add('toast-hide');
    el.addEventListener('animationend', () => el.remove(), { once: true });

    // Страховка, если animationend не сработает
    setTimeout(() => el.remove(), 300);
  }
}