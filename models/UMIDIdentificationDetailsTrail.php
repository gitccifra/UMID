<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDIdentificationDetailsTrail".
 *
 * @property string $id
 * @property integer $fk_indexID
 * @property string $BranchID
 * @property string $fk_UMID
 * @property integer $IdentificationTypeID
 * @property string $IDNumber
 * @property integer $IsLifeTime
 * @property string $DateIssued
 * @property string $DateExpiry
 * @property integer $IsUsed
 * @property string $Createdby
 * @property string $DateCreated
 * @property string $UpdatedBy
 * @property string $DateUpdated
 * @property string $Row_Version
 * @property string $UpdateStatus
 *
 * @property UMIDHeader $fkUM
 * @property IdentificationDocument $identificationType
 */
class UMIDIdentificationDetailsTrail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDIdentificationDetailsTrail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_indexID', 'IdentificationTypeID', 'IsLifeTime', 'IsUsed'], 'integer'],
        	['fk_indexID', 'validateExistence', 'on'=>'update'],
            [['BranchID', 'fk_UMID', 'IdentificationTypeID', 'IDNumber', 'IsLifeTime', 'IsUsed', 'Createdby', 'DateCreated', 'Row_Version'], 'required'],
            [['BranchID', 'fk_UMID', 'IDNumber', 'Createdby', 'UpdatedBy', 'UpdateStatus'], 'string'],
        	['IDNumber', 'validateNumberlen'],
            [['DateIssued', 'DateExpiry', 'DateCreated', 'DateUpdated', 'Row_Version'], 'safe'],
            [['fk_UMID'], 'exist', 'skipOnError' => true, 'targetClass' => UMIDHeader::className(), 'targetAttribute' => ['fk_UMID' => 'umid']],
            [['IdentificationTypeID'], 'exist', 'skipOnError' => true, 'targetClass' => IdentificationDocument::className(), 'targetAttribute' => ['IdentificationTypeID' => 'CodeID']],
        ];
    }
    
    public function validateNumberlen($attribute, $params)
    {
    	
    	if(strpos(trim($this->IDNumber), " ") !== false)
    	{
    		$this->addError('IDNumber', "Please remove space in the ID Number");
    	}
    	
    	
    	
    	if($this->IdentificationTypeID==1)
    	{
    		if(strlen($this->IDNumber)!=10)
    		{
    			$this->addError('IDNumber', "SSS ID Should be 10 digits");
    		}
    		
    		if(strpos(trim($this->IDNumber), ".") !== false)
    		{
    			$this->addError('IDNumber', "SSS ID Should not have .(Period)");
    		}
    		
    		if(preg_match("/[a-z]/i", $this->IDNumber))
    		{
    			$this->addError('IDNumber', "SSS ID Should be numeric");
    		}
    	}
    	
    	if($this->IdentificationTypeID==2)
    	{
    		if(preg_match("/[a-z]/i", $this->IDNumber))
    		{
    			$this->addError('IDNumber', "TIN ID Should be numeric");
    		}
    		
    		if(strlen($this->IDNumber)<9 || strlen($this->IDNumber)>12 )
    		{
    			$this->addError('IDNumber', "TIN ID Should be 9-12 digits");
    		}
    	}
    	
    	if($this->IdentificationTypeID==5)
    	{
    		if(strpos(trim($this->IDNumber), ".") !== false)
    		{
    			$this->addError('IDNumber', "GSIS ID Should not have .(Period)");
    		}
    		
    		if(preg_match("/[a-z]/i", $this->IDNumber))
    		{
    			$this->addError('IDNumber', "GSIS ID Should be numeric");
    		}
    		
    		if(strlen($this->IDNumber)!=11)
    		{
    			$this->addError('IDNumber', "GSIS ID Should be 11 digits");
    		}
    	}
    }
    
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	$idlist = array();
    	$command = Yii::$app->db->createCommand("SELECT count(*) as cnt FROM _umididentificationdetailstrail where fk_indexID=".$this->fk_indexID."
			AND UpdateStatus='PENDING'");
    	$idlist = $command->queryAll();
    	
    	
    	
    	
    	if($idlist[0]['cnt']>=1)
    		$this->addError('fk_indexID', "Updated ID has a pending update request already.");
    		
    		
    		
    		
    }
    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_indexID' => 'Fk Index ID',
            'BranchID' => 'Branch ID',
            'fk_UMID' => 'Fk  Umid',
            'IdentificationTypeID' => 'Identification Type ID',
            'IDNumber' => 'Idnumber',
            'IsLifeTime' => 'Is Life Time',
            'DateIssued' => 'Date Issued',
            'DateExpiry' => 'Date Expiry',
            'IsUsed' => 'Is Used',
            'Createdby' => 'Createdby',
            'DateCreated' => 'Date Created',
            'UpdatedBy' => 'Updated By',
            'DateUpdated' => 'Date Updated',
            'Row_Version' => 'Row  Version',
            'UpdateStatus' => 'Update Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFkUM()
    {
        return $this->hasOne(UMIDHeader::className(), ['umid' => 'fk_UMID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIdentificationType()
    {
        return $this->hasOne(IdentificationDocument::className(), ['CodeID' => 'IdentificationTypeID']);
    }
}
