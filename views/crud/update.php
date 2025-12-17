<?php
use yii\helpers\Html;
use Yii;
use yii\widgets\ActiveForm;
?>
<h1>Добавление работника</h1>
<?php $form = ActiveForm::begin();?>
<?= $form->field($worker,'first_name')->label('Имя')->textInput(['placeholder' => 'Иван']) ?>
<?= $form->field($worker,'second_name')->label('Фамилия')->textInput(['placeholder' => 'Иванович']) ?>

<?= $form->field($worker,'position_id')->label('Должность')->dropDownList(
    $positios,
    ['prompt' => 'выберите должность']
) ?>

<?= $form->field($worker,'salary')->label('Зарплата')->textInput(['placeholder' => '400000']) ?>
<?= Html::submitButton('Отправить',['class'=>'btn btn-primary']) ?>
<?php ActiveForm::end();?>
