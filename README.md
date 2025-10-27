### _Для запуска проекта_

<details>
  <summary>
    Нажмите для просмотра

  </summary>  
  <summary>

php artisan db:create

php artisan migrate:fresh --seed

php artisan serve

Postman

1. Получить все задачи:

Метод: GET

URL: http://127.0.0.1:8000/api/tasks

2. Создать новую задачу:

Метод: POST

URL: http://127.0.0.1:8000/api/tasks

Пример

{
"title": "Купить свежий хлеб",
"description": "Нужен белый и ржаной",
"status": "pending"
}

3. Получить одну задачу по ID:

Метод: GET

URL: http://127.0.0.1:8000/api/tasks/{id}

4. Обновить задачу по ID:

Метод: PUT

URL: http://127.0.0.1:8000/api/tasks/{id}


5. Удалить задачу по ID:

Метод: DELETE

URL: http://127.0.0.1:8000/api/tasks/{id}



  </summary>  

</details>
