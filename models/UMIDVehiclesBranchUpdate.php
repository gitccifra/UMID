<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDVehiclesBranchUpdate".
 *
 * @property integer $ID
 * @property string $FK_UMID
 * @property integer $VEHICLE_TYPE
 * @property string $PLATE_NUMBER
 * @property integer $IS_ACTIVE
 * @property string $DATETIME_ADDED
 * @property integer $fk_vehicleID
 * @property string $branchcode
 * @property integer $isSync
 * @property string $date_sync
 * @property string $customerid
 * @property string $method
 */
class UMIDVehiclesBranchUpdate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDVehiclesBranchUpdate';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['FK_UMID', 'PLATE_NUMBER', 'branchcode', 'customerid', 'method'], 'string'],
            [['VEHICLE_TYPE', 'IS_ACTIVE', 'fk_vehicleID', 'isSync'], 'integer'],
            [['DATETIME_ADDED', 'date_sync'], 'safe'],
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
            'fk_vehicleID' => 'Fk Vehicle ID',
            'branchcode' => 'Branchcode',
            'isSync' => 'Is Sync',
            'date_sync' => 'Date Sync',
            'customerid' => 'Customerid',
            'method' => 'Method',
        ];
    }
}
