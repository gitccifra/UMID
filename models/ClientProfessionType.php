<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientProfessionType".
 *
 * @property integer $ProfessionType
 * @property string $ProfessionName
 *
 * @property UMIDDependents[] $uMIDDependents
 * @property ClientDependents[] $clientDependents
 * @property ClientProfession[] $clientProfessions
 */
class ClientProfessionType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientProfessionType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['ProfessionName'], 'required'],
            [['ProfessionName'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ProfessionType' => 'Profession Type',
            'ProfessionName' => 'Profession Name',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDDependents()
    {
        return $this->hasMany(UMIDDependents::className(), ['Profession' => 'ProfessionType']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDependents()
    {
        return $this->hasMany(ClientDependents::className(), ['Profession' => 'ProfessionType']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientProfessions()
    {
        return $this->hasMany(ClientProfession::className(), ['FKTypeOfProfession' => 'ProfessionType']);
    }
}
