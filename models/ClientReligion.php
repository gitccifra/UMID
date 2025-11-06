<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientReligion".
 *
 * @property integer $ReligionID
 * @property string $ReligionName
 */
class ClientReligion extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientReligion';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['ReligionName'], 'required'],
            [['ReligionName'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ReligionID' => 'Religion ID',
            'ReligionName' => 'Religion Name',
        ];
    }
}
