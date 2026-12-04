
// 1. Запись данных
sessionStorage.setItem('username', 'Alex');

// 2. Чтение данных (вернет null, если ключа нет)
const user = sessionStorage.getItem('username');

// 3. Удаление конкретного элемента
sessionStorage.removeItem('username');

// 4. Получение имени ключа по индексу
const firstKey = sessionStorage.key(0);

// 5. Количество сохраненных записей
console.log(sessionStorage.length);

// 6. Полная очистка хранилища
sessionStorage.clear();

async function validateToken(token) {
  
}

function isAuth() {
  const token = sessionStorage.getItem('username')
  if (!token) {
    // Блокировать страницу, делать из неё authorize
  }


}