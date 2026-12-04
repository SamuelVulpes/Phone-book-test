import { toast } from './main.js'

async function registrateAdmin(data) {

  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Registrate&entity=Admin', content)
  const json =  await result.json()

  toast.error(json.error);
  
  if (json.token !== undefined) {
    localStorage.setItem('login',data['login'])
    localStorage.setItem('token',json.token)
    return true
  }
  return false
}
async function authorizeAdmin(data) {

  const content = {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  }

  const result = await fetch('http://localhost:8000/api/?action=Authorize&entity=Admin', content)
  const json =  await result.json()

  if (json.error !== undefined) {
    toast.error(json.error);
  }

  if (json.token !== undefined) {
    localStorage.setItem('login',data['login'])
    localStorage.setItem('token',json.token)
    return true
  }
  return false
}

async function validateToken(login, token) {
  const result = await fetch('http://localhost:8000/api/?action=ValidateToken&entity=Admin&token=' + token + '&login=' + login)
  const data = await result.json()

  if (!result.ok) throw new Error(`Ошибка проверки: ${result.status}`)

  return data
}

export async function isAuth(renderAdminPage) {
  // Получение данных о текущем пользователе
  const token = localStorage.getItem('token')
  const login = localStorage.getItem('login')
  
  if (token == null || login == null) {
    renderAuthPage(renderAdminPage)
    return false
  }
  const auth = await validateToken(login, token)
  if (auth.tokenStatus != true) {
    renderAuthPage(renderAdminPage)
    return false
  }
  
  return true
}



function renderAuthPage(renderAdminPage) {

  // Внутренняя функция для отрисовки страницы регистрации
  function renderRegisterPage(updateHistory = true) {
    if (updateHistory && window.location.pathname !== '/registrate') {
      window.history.pushState({ page: 'registrate' }, '', '/registrate');
    }
    document.title = 'Регистрация';

    document.body.innerHTML = `
      <div id="authorize">
        <div class="auth-card">
          <h2>Регистрация</h2>
          <form id="register-form">
            <div class="form-group">
              <label for="login">Логин</label>
              <input type="text" name="login" placeholder="Введите ваше имя" required />
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" name="email" placeholder="example@mail.ru" required />
            </div>
            <div class="form-group">
              <label for="password">Пароль</label>
              <input type="password" name="password" placeholder="Придумайте пароль" required />
            </div>
            <button type="submit" class="btn btn-primary">Создать аккаунт</button>
            <button type="button" id="go-to-login" class="btn btn-secondary">Уже есть аккаунт? Войти</button>
          </form>
        </div>
      </div>
    `;

    // Обработка отправки формы регистрации
    document.getElementById('register-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const form = document.getElementById('register-form')
      if (!form) return

      const formData = new FormData(form)
      const payload = Object.fromEntries(formData.entries())

      if (await registrateAdmin(payload)) renderAdminPage()
      // else toast.error('Ошибка регистрации.');
    });

    // Возврат на страницу авторизации
    document.getElementById('go-to-login').addEventListener('click', () => {
      renderLoginView(true);
    });
  }

  // Внутренняя функция для отрисовки страницы входа
  function renderLoginView(updateHistory = true) {
    if (updateHistory && window.location.pathname !== '/authorize') {
      window.history.pushState({ page: 'authorize' }, '', '/authorize');
    }
    document.title = 'Вход в систему';

    document.body.innerHTML = `
      <div id="authorize">
        <div class="auth-card">
          <h2>Вход в систему</h2>
          <form id="login-form">
            <div class="form-group">
              <label for="login">Логин</label>
              <input type="text" name="login" placeholder="Введите логин" required />
            </div>
            <div class="form-group">
              <label for="password">Пароль</label>
              <input type="password" name="password" placeholder="Введите пароль" required />
            </div>
            <button type="submit" class="btn btn-primary">Войти</button>
            <button type="button" id="go-to-register" class="btn btn-secondary">Зарегистрироваться</button>
          </form>
        </div>
      </div>
    `;

    // Обработка отправки формы входа
    document.getElementById('login-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const form = document.getElementById('login-form')
      if (!form) return

      const formData = new FormData(form)
      const payload = Object.fromEntries(formData.entries())
      
      if (await authorizeAdmin(payload)) renderAdminPage()
    });

    // Переход на страницу регистрации при клике на кнопку
    document.getElementById('go-to-register').addEventListener('click', () => {
      renderRegisterPage(true);
    });
  }

  // Поддержка кнопок "Назад" и "Вперед" в браузере
  window.onpopstate = () => {
    if (window.location.pathname === '/registrate') {
      renderRegisterPage(false);
    } else if (window.location.pathname === '/authorize') {
      renderLoginView(false);
    }
  };

  // Первоначальный запуск: проверяем текущий URL или переводим на /authorize
  if (window.location.pathname === '/registrate') {
    renderRegisterPage(false);
  } else {
    renderLoginView(true);
  }
}


/**
 * @param {Function} render_page - для перезагрузки страницы после того, как из аккаунта удалось выйти 
 * @returns bool
 */
export async function accountExit(render_page) {
  const token = localStorage.getItem('token')
  const login = localStorage.getItem('login')

  const result = await fetch('http://localhost:8000/api/?action=Exit&entity=Admin&token=' + token + '&login=' + login)
  const data = await result.json()

  if (!result.ok) return false

  localStorage.clear()
  render_page?.()
  return true
}