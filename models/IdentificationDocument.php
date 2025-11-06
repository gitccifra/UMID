<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "IdentificationDocument".
 *
 * @property integer $CodeID
 * @property string $CodeValue
 *
 * @property ClientIdentificationDetails[] $clientIdentificationDetails
 */
class IdentificationDocument extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'IdentificationDocument';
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
    public function getClientIdentificationDetails()
    {
        return $this->hasMany(ClientIdentificationDetails::className(), ['IdentificationTypeID' => 'CodeID']);
    }
}
