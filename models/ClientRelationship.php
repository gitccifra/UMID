<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientRelationship".
 *
 * @property integer $CodeID
 * @property string $CodeValue
 *
 * @property UMIDDependents[] $uMIDDependents
 * @property ClientDependents[] $clientDependents
 */
class ClientRelationship extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientRelationship';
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
    public function getUMIDDependents()
    {
        return $this->hasMany(UMIDDependents::className(), ['Relationship' => 'CodeID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDependents()
    {
        return $this->hasMany(ClientDependents::className(), ['Relationship' => 'CodeID']);
    }
}
