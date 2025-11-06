<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_VehicleTypes".
 *
 * @property integer $ID
 * @property string $VEHICLE_TYPE_DESC
 * @property integer $IS_ACTIVE
 *
 * @property CustomerVehicles[] $customerVehicles
 * @property UMIDVehicles[] $uMIDVehicles
 */
class VehicleTypes extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_VehicleTypes';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['VEHICLE_TYPE_DESC'], 'string'],
            [['IS_ACTIVE'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'VEHICLE_TYPE_DESC' => 'Vehicle  Type  Desc',
            'IS_ACTIVE' => 'Is  Active',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerVehicles()
    {
        return $this->hasMany(CustomerVehicles::className(), ['VEHICLE_TYPE' => 'ID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDVehicles()
    {
        return $this->hasMany(UMIDVehicles::className(), ['VEHICLE_TYPE' => 'ID']);
    }
}
