<?php

use yii\helpers\Html;

?>
<h1>Отображение всех работников</h1>
<table class="table table-striped">
    <thead class="thead-dark">
        <tr>
            <th scope="col">Имя</th>
            <th scope="col">Фамилия</th>
            <th scope="col">Должность</th>
            <th scope="col">Зарплата</th>
            <th scope="col">Действие</th>
            <th scope="col">Действие</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($workers as $worker): ?>
            <tr>
                <td><?= $worker->first_name ?></td>
                <td><?= $worker->second_name ?></td>
                <td><?= $worker->position->title?></td>
                <td><?= $worker->salary ?></td>
                <td><?= Html::a('изменить',
                ['crud/update','id'=>$worker->id],
                ['class' => 'btn btn-sm btn-warning']
                )?></td>
                <td><?= Html::a('Удалить',
                ['crud/delete','id'=>$worker->id],
                ['class' => 'btn btn-sm btn-danger']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>