<?php

namespace app\models;

use yii\db\ActiveRecord;

class Worker extends ActiveRecord{
    public static function tableName(){
        return 'workers';
    } 

    public function rules(){
    return [
        [['first_name', 'second_name', 'position_id', 'salary'], 'safe'],
    ];
    }

    public function getPosition(){
        return $this->hasOne(Position::class,['id' => 'position_id']);
    }

}