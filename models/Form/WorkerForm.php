<?php

namespace app\models\Form;

use yii\base\Model;

class WorkerForm extends Model{
    public $first_name;
    public $second_name;
    public $position_id;
    public $salary;

    public function rules()
    {
        return [
            [['first_name','second_name','position_id','salary'] , 'required', 'message'=>'Поле обязательно к заполнению'],
        ];
    }
}