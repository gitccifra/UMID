<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "EducationalDegree".
 *
 * @property integer $CodeID
 * @property string $CodeValue
 *
 * @property ClientEducation[] $clientEducations
 */
class EducationalDegree extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'EducationalDegree';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['CodeValue'], 'required'],
            [['CodeValue'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'CodeID' => 'Code ID',
            'CodeValue' => 'Code Value',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientEducations()
    {
        return $this->hasMany(ClientEducation::className(), ['FKEducationDegree' => 'CodeID']);
    }
}
