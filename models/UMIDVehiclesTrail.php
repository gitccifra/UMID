<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDVehiclesTrail".
 *
 * @property integer $ID
 * @property string $FK_UMID
 * @property integer $VEHICLE_TYPE
 * @property string $PLATE_NUMBER
 * @property integer $IS_ACTIVE
 * @property string $DATETIME_ADDED
 * @property string $UPDATESTATUS
 * @property string $UPDATEDBY
 * @property string $DATEUPDATED
 * @property string $APPROVEDBY
 * @property string $DATEAPPROVED
 * @property integer $FK_ID
 *
 * @property VehicleTypes $vEHICLETYPE
 */
class UMIDVehiclesTrail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDVehiclesTrail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['FK_UMID', 'PLATE_NUMBER', 'UPDATESTATUS', 'UPDATEDBY', 'APPROVEDBY'], 'string'],
            [['VEHICLE_TYPE', 'IS_ACTIVE', 'FK_ID'], 'integer'],
        	['FK_ID', 'validateExistence', 'on'=>'update'],
            [['DATETIME_ADDED', 'DATEUPDATED', 'DATEAPPROVED'], 'safe'],
            [['VEHICLE_TYPE'], 'exist', 'skipOnError' => true, 'targetClass' => VehicleTypes::className(), 'targetAttribute' => ['VEHICLE_TYPE' => 'ID']],
        ];
    }
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	$idlist = array();
    	$command = Yii::$app->db->createCommand("SELECT count(*) as cnt FROM _UMIDVehiclestrail where FK_ID=".$this->FK_ID."
			AND UPDATESTATUS='PENDING'");
    	$idlist = $command->queryAll();
    	
    	if($idlist[0]['cnt']>=1)
    		$this->addError('FK_ID', "Updated Vehicle has a pending update request already.");
    		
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
            'UPDATESTATUS' => 'Updatestatus',
            'UPDATEDBY' => 'Updatedby',
            'DATEUPDATED' => 'Dateupdated',
            'APPROVEDBY' => 'Approvedby',
            'DATEAPPROVED' => 'Dateapproved',
            'FK_ID' => 'Fk  ID',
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
