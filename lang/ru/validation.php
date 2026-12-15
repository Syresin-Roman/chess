<?php

return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'email' => 'Поле «:attribute» должно быть корректным e-mail.',
    'unique' => 'Такое значение поля «:attribute» уже занято.',
    'min' => ['string' => 'Поле «:attribute» должно содержать минимум :min символов.', 'numeric' => 'Поле «:attribute» должно быть не меньше :min.'],
    'max' => ['string' => 'Поле «:attribute» не должно быть длиннее :max символов.', 'numeric' => 'Поле «:attribute» не должно быть больше :max.'],
    'confirmed' => 'Пароли не совпадают.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'between' => ['numeric' => 'Поле «:attribute» должно быть от :min до :max.'],
    'date' => 'Поле «:attribute» должно быть датой.',
    'before' => 'Поле «:attribute» должно быть датой до :date.',
    'after_or_equal' => 'Поле «:attribute» должно быть не раньше даты начала.',
    'in' => 'Выбрано недопустимое значение поля «:attribute».',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'current_password' => 'Текущий пароль указан неверно.',
    'different' => 'Новый пароль должен отличаться от текущего.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'attributes' => [
        'last_name' => 'Фамилия', 'first_name' => 'Имя', 'patronymic' => 'Отчество',
        'birth_date' => 'Дата рождения', 'city' => 'Город', 'email' => 'E-mail',
        'password' => 'Пароль', 'current_password' => 'Текущий пароль', 'title' => 'Название', 'venue' => 'Место проведения',
        'start_date' => 'Дата начала', 'end_date' => 'Дата окончания',
        'rounds_count' => 'Количество туров', 'time_control' => 'Контроль времени',
        'system' => 'Система', 'status' => 'Статус', 'rating' => 'Рейтинг', 'rank' => 'Разряд',
        'description' => 'Описание', 'result' => 'Результат', 'player_id' => 'Игрок',
    ],
];
