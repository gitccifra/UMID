<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_SalarySecurityType".
 *
 * @property integer $SalaryTypeSecID
 * @property string $SalaryTypeSecName
 * @property integer $IsUsed
 */
class SalarySecurityType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_SalarySecurityType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['SalaryTypeSecID', 'SalaryTypeSecName', 'IsUsed'], 'required'],
            [['SalaryTypeSecID', 'IsUsed'], 'integer'],
            [['SalaryTypeSecName'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'SalaryTypeSecID' => 'Salary Type Sec ID',
            'SalaryTypeSecName' => 'Salary Type Sec Name',
            'IsUsed' => 'Is Used',
        ];
    }
}
