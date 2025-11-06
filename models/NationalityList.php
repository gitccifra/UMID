<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_NationalityList".
 *
 * @property integer $NationalityID
 * @property string $NationalityName
 * @property integer $IsUsed
 *
 * @property CustomerPersonal[] $customerPersonals
 */
class NationalityList extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_NationalityList';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['NationalityID', 'NationalityName', 'IsUsed'], 'required'],
            [['NationalityID'], 'number'],
            [['NationalityName'], 'string'],
            [['IsUsed'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'NationalityID' => 'Nationality ID',
            'NationalityName' => 'Nationality Name',
            'IsUsed' => 'Is Used',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerPersonals()
    {
        return $this->hasMany(CustomerPersonal::className(), ['NationalityTypeID' => 'NationalityID']);
    }
}
