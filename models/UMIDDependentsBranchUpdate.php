<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDDependentsBranchUpdate".
 *
 * @property string $DependentsID
 * @property string $DepLastName
 * @property string $DepFirstName
 * @property string $DepMiddleName
 * @property integer $Relationship
 * @property integer $Gender
 * @property string $Birthdate
 * @property integer $Profession
 * @property integer $IsBeneficiary
 * @property integer $IsDependent
 * @property integer $IsGuardian
 * @property string $depUMID
 * @property integer $civilstatus
 * @property integer $isdeceased
 * @property integer $occupation
 * @property string $ContactDetails
 * @property string $fk_UMID
 * @property integer $fk_dependentsID
 * @property string $branchcode
 * @property integer $isSync
 * @property string $date_sync
 * @property string $customerid
 * @property string $method
 * @property integer $IsPrimary
 * @property UMIDHeader $fkUM
 * @property ClientRelationship $relationship
 * @property ClientProfessionType $profession
 */
class UMIDDependentsBranchUpdate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDDependentsBranchUpdate';
    }

    /**
     * @inheritdoc
     */

    public function rules()
    {
        return [
            [['DepLastName', 'DepFirstName', 'Relationship', 'Gender', 'Birthdate'], 'required'],
            [['DepLastName', 'DepFirstName', 'DepMiddleName', 'depUMID', 'ContactDetails', 'fk_UMID', 'branchcode', 'customerid', 'method'], 'string'],
            [['Relationship', 'Gender', 'Profession', 'IsBeneficiary', 'IsDependent', 'IsGuardian', 'civilstatus', 'isdeceased', 'occupation', 'fk_dependentsID', 'isSync'], 'integer'],
            [['Birthdate', 'date_sync', 'IsPrimary'], 'safe'],
            [['fk_UMID'], 'exist', 'skipOnError' => true, 'targetClass' => UMIDHeader::className(), 'targetAttribute' => ['fk_UMID' => 'umid']],
            [['Relationship'], 'exist', 'skipOnError' => true, 'targetClass' => ClientRelationship::className(), 'targetAttribute' => ['Relationship' => 'CodeID']],
            [['Profession'], 'exist', 'skipOnError' => true, 'targetClass' => ClientProfessionType::className(), 'targetAttribute' => ['Profession' => 'ProfessionType']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'DependentsID' => 'Dependents ID',
            'DepLastName' => 'Dep Last Name',
            'DepFirstName' => 'Dep First Name',
            'DepMiddleName' => 'Dep Middle Name',
            'Relationship' => 'Relationship',
            'Gender' => 'Gender',
            'Birthdate' => 'Birthdate',
            'Profession' => 'Profession',
            'IsBeneficiary' => 'Is Beneficiary',
            'IsDependent' => 'Is Dependent',
            'IsGuardian' => 'Is Guardian',
            'depUMID' => 'Dep Umid',
            'civilstatus' => 'Civilstatus',
            'isdeceased' => 'Isdeceased',
            'occupation' => 'Occupation',
            'ContactDetails' => 'Contact Details',
            'fk_UMID' => 'Fk  Umid',
            'fk_dependentsID' => 'Fk Dependents ID',
            'branchcode' => 'Branchcode',
            'isSync' => 'Is Sync',
            'date_sync' => 'Date Sync',
            'customerid' => 'Customerid',
            'method' => 'Method',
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
    public function getRelationship()
    {
        return $this->hasOne(ClientRelationship::className(), ['CodeID' => 'Relationship']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProfession()
    {
        return $this->hasOne(ClientProfessionType::className(), ['ProfessionType' => 'Profession']);
    }
}
