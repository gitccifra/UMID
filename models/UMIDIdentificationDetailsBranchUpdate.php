<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDIdentificationDetailsBranchUpdate".
 *
 * @property string $id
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
 * @property string $method
 * @property string $branchcode
 * @property integer $isSync
 * @property string $date_sync
 * @property string $customerid
 * @property integer $fk_IndexId
 *
 * @property UMIDHeader $fkUM
 * @property IdentificationDocument $identificationType
 */
class UMIDIdentificationDetailsBranchUpdate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDIdentificationDetailsBranchUpdate';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['BranchID', 'fk_UMID', 'IdentificationTypeID', 'IDNumber', 'IsLifeTime', 'IsUsed', 'Createdby', 'DateCreated', 'UpdatedBy', 'DateUpdated', 'Row_Version'], 'required'],
            [['BranchID', 'fk_UMID', 'IDNumber', 'Createdby', 'UpdatedBy', 'method', 'branchcode', 'customerid'], 'string'],
            [['IdentificationTypeID', 'IsLifeTime', 'IsUsed', 'isSync', 'fk_IndexId'], 'integer'],
            [['DateIssued', 'DateExpiry', 'DateCreated', 'DateUpdated', 'Row_Version', 'date_sync'], 'safe'],
            [['fk_UMID'], 'exist', 'skipOnError' => true, 'targetClass' => UMIDHeader::className(), 'targetAttribute' => ['fk_UMID' => 'umid']],
            [['IdentificationTypeID'], 'exist', 'skipOnError' => true, 'targetClass' => IdentificationDocument::className(), 'targetAttribute' => ['IdentificationTypeID' => 'CodeID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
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
            'method' => 'Method',
            'branchcode' => 'Branchcode',
            'isSync' => 'Is Sync',
            'date_sync' => 'Date Sync',
            'customerid' => 'Customerid',
            'fk_IndexId' => 'Fk  Index ID',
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
