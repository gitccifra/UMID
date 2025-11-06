<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientOccupationType".
 *
 * @property integer $OccupationType
 * @property string $OccupationName
 *
 * @property ClientSpouseInfo[] $clientSpouseInfos
 * @property EmploymentHistory[] $employmentHistories
 */
class ClientOccupationType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientOccupationType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['OccupationName'], 'required'],
            [['OccupationName'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'OccupationType' => 'Occupation Type',
            'OccupationName' => 'Occupation Name',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientSpouseInfos()
    {
        return $this->hasMany(ClientSpouseInfo::className(), ['Occupation' => 'OccupationType']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmploymentHistories()
    {
        return $this->hasMany(EmploymentHistory::className(), ['FKOccupationType' => 'OccupationType']);
    }
}
