<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDVehicles".
 *
 * @property integer $ID
 * @property string $FK_UMID
 * @property integer $VEHICLE_TYPE
 * @property string $PLATE_NUMBER
 * @property integer $IS_ACTIVE
 * @property string $DATETIME_ADDED
 *
 * @property VehicleTypes $vEHICLETYPE
 */
class UMIDVehicles extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDVehicles';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['FK_UMID', 'PLATE_NUMBER'], 'string'],
            [['VEHICLE_TYPE', 'IS_ACTIVE'], 'integer'],
            [['DATETIME_ADDED'], 'safe'],
            [['VEHICLE_TYPE'], 'exist', 'skipOnError' => true, 'targetClass' => VehicleTypes::className(), 'targetAttribute' => ['VEHICLE_TYPE' => 'ID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'FK_UMID' => 'Fk  Umid',
            'VEHICLE_TYPE' => 'Vehicle  Type',
            'PLATE_NUMBER' => 'Plate  Number',
            'IS_ACTIVE' => 'Is  Active',
            'DATETIME_ADDED' => 'Datetime  Added',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVEHICLETYPE()
    {
        return $this->hasOne(VehicleTypes::className(), ['ID' => 'VEHICLE_TYPE']);
    }
}
