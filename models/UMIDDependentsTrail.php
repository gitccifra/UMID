<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDDependentsTrail".
 *
 * @property string $DependentsID
 * @property integer $fk_dependentsID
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
 * @property string $updateStatus
 * @property string $updatedBy
 * @property string $dateUpdated
 * @property string $approvedBy
 * @property string $dateApproved
 * @property string $row_version
 *
 * @property UMIDHeader $fkUM
 * @property ClientRelationship $relationship
 * @property ClientProfessionType $profession
 */
class UMIDDependentsTrail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDDependentsTrail';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_dependentsID', 'Relationship', 'Gender', 'Profession', 'IsBeneficiary', 'IsDependent', 'IsGuardian', 'civilstatus', 'isdeceased', 'occupation'], 'integer'],
            [['DepLastName', 'DepFirstName', 'Relationship', 'Gender', 'Birthdate'], 'required'],
        	['fk_dependentsID', 'validateExistence', 'on'=>'update'],
            [['DepLastName', 'DepFirstName', 'DepMiddleName', 'depUMID', 'ContactDetails', 'fk_UMID', 'updateStatus', 'updatedBy', 'approvedBy'], 'string'],
            [['Birthdate', 'dateUpdated', 'dateApproved', 'row_version'], 'safe'],
            [['fk_UMID'], 'exist', 'skipOnError' => true, 'targetClass' => UMIDHeader::className(), 'targetAttribute' => ['fk_UMID' => 'umid']],
            [['Relationship'], 'exist', 'skipOnError' => true, 'targetClass' => ClientRelationship::className(), 'targetAttribute' => ['Relationship' => 'CodeID']],
            [['Profession'], 'exist', 'skipOnError' => true, 'targetClass' => ClientProfessionType::className(), 'targetAttribute' => ['Profession' => 'ProfessionType']],
        ];
    }
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	$idlist = array();
    	$command = Yii::$app->db->createCommand("SELECT count(*) as cnt FROM _umiddependentstrail where fk_dependentsID=".$this->fk_dependentsID."
			AND updateStatus='PENDING'");
    	$idlist = $command->queryAll();

    	if($idlist[0]['cnt']>=1)
    		$this->addError('fk_dependentsID', "Updated Dependent has a pending update request already.");
    			
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'DependentsID' => 'Dependents ID',
            'fk_dependentsID' => 'Fk Dependents ID',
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
            'updateStatus' => 'Update Status',
            'updatedBy' => 'Updated By',
            'dateUpdated' => 'Date Updated',
            'approvedBy' => 'Approved By',
            'dateApproved' => 'Date Approved',
            'row_version' => 'Row Version',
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
