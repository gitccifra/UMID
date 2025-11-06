<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDIdentificationDetails".
 *
 * @property string $IndexId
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
 *
 * @property UMIDHeader $fkUM
 * @property IdentificationDocument $identificationType
 */
class UMIDIdentificationDetails extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDIdentificationDetails';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['BranchID', 'fk_UMID', 'IdentificationTypeID', 'IDNumber', 'IsLifeTime', 'IsUsed', 'Createdby', 'DateCreated', 'UpdatedBy', 'DateUpdated', 'Row_Version'], 'required'],
            [['BranchID', 'fk_UMID', 'IDNumber', 'Createdby', 'UpdatedBy'], 'string'],
            [['IdentificationTypeID', 'IsLifeTime', 'IsUsed'], 'integer'],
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
    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'IndexId' => 'Index ID',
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
