
export const Data = {
  "grid": {
    "title": "Группы",
    "columns": [
      {
        "name": "Наименование",
        "field": "name",
        "type": "string",
        "width": 180,
        "values": ["Рыбин С.В.", "Максимов М.Е.", "Иванов И.И."]
      },
      {
        "name": "Группа",
        "field": "group",
        "type": "string",
        "width": 180,
        "values": ["ДОз-129", "Группа 123123123", "БСБО-21-23"]
      },
      {
        "name": "Активен",
        "field": "is_active",
        "type": "bool",
        "width": 120,
        "values": [true, false, true]
      },
      {
        "name": "Права доступа",
        "field": "permissions",
        "type": "array",
        "width": 260,
        "values": [
          [{ "code": "read",    "label": "Чтение" }, { "code": "write",    "label": "Редактирование" }, { "code": "delete",    "label": "Удаление" }],
          [{ "code": "read",    "label": "Чтение" }],
          [{ "code": "read",    "label": "Чтение" }, { "code": "write",    "label": "Редактирование" }]
        ]
      },
      {
        "name": "Курс",
        "field": "course",
        "type": "number",
        "width": 100,
        "values": [3, 2, 4]
      },
      {
        "name": "Средний балл",
        "field": "gpa",
        "type": "number",
        "width": 120,
        "values": [4.75, 3.9, 4.2]
      },
      {
        "name": "Дата зачисления",
        "field": "enrolled_at",
        "type": "date",
        "width": 140,
        "values": ["2023-09-01", "2022-09-01", "2021-09-01"]
      },
      {
        "name": "Статус",
        "field": "status",
        "type": "enum",
        "width": 140,
        "values": [
            { "code": "active",    "label": "Активен" },
            { "code": "blocked",   "label": "Заблокирован" },
            { "code": "graduated", "label": "Выпускник" }
        ]
        },
      {
        "name": "Фото",
        "field": "photo_url",
        "type": "image",
        "width": 80,
        "values": [
          "/uploads/rybin.jpg",
          "/uploads/maksimov.jpg",
          "/uploads/ivanov.jpg"
        ]
      },
      {
        "name": "Профиль",
        "field": "profile_url",
        "type": "link",
        "width": 140,
        "values": [
          "/users/1",
          "/users/2",
          "/users/3"
        ]
      }
    ],
    "rows": [
      { "id": 1 },
      { "id": 2 },
      { "id": 3 }
    ]
  }
}