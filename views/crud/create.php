<?php
use yii\helpers\Html;
use Yii;
use yii\widgets\ActiveForm;
?>
<h1>Добавление работника</h1>
<?php $form = ActiveForm::begin();?>
<?= $form->field($model,'first_name')->label('Имя')->textInput(['placeholder' => 'Иван']) ?>
<?= $form->field($model,'second_name')->label('Фамилия')->textInput(['placeholder' => 'Иванович']) ?>

<?= $form->field($model,'position_id')->label('Должность')->dropDownList(
    $positios,
    ['prompt' => 'выберите должность']
) ?>

<?= $form->field($model,'salary')->label('Зарплата')->textInput(['placeholder' => '400000']) ?>
<h4><?= Yii::$app->session->getFlash('success')?></h4>
<?= Html::submitButton('Отправить',['class'=>'btn btn-primary']) ?>
<?php ActiveForm::end();?>
