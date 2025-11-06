<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDHeader".
 *
 * @property string $umid
 * @property string $firstname
 * @property string $middlename
 * @property string $lastname
 * @property string $extensionname
 * @property string $birthday
 * @property string $contact_no
 * @property integer $gender
 * @property string $created_by
 * @property string $date_created
 * @property string $remarks
 * @property integer $religion
 * @property integer $nationality
 * @property integer $civilstatus
 * @property string $birthcertificate
 * @property string $motherlastname
 * @property string $motherfirstname
 * @property string $mothermiddlename
 * @property string $birthregion
 * @property string $birthbarangay
 * @property string $mobileNumber
 * @property string $homeNumber
 * @property string $officeNumber
 * @property string $email
 * @property string $homeAbroad
 * @property string $mobileAbroad
 * @property string $businessDirect
 * @property string $businessTrunk
 * @property string $roomNo
 * @property string $bldgName
 * @property string $phase
 * @property string $houseNo
 * @property string $Purok
 * @property string $subdivision
 * @property string $addressBarangay
 * @property string $addressCity
 * @property string $addressDateOccupied
 * @property string $addressZipCode
 * @property string $addressRegion
 * @property string $addressProvince
 * @property string $p_roomNo
 * @property string $p_bldgname
 * @property string $p_phase
 * @property string $p_houseNo
 * @property string $p_Purok
 * @property string $p_subdivision
 * @property string $p_addressRegion
 * @property string $p_addressProvince
 * @property string $p_addressBarangay
 * @property string $p_addressCity
 * @property string $p_addressDateOccupied
 * @property string $p_addressZipcode
 * @property integer $preferredMailing
 * @property integer $residenceType
 * @property string $addressCode
 * @property string $groupCode
 * @property string $employer
 * @property integer $salaryType
 * @property integer $position
 * @property string $otherPosition
 * @property string $segment
 * @property string $dateHired
 * @property string $regularization
 * @property string $addressEmployer
 * @property string $contactNoEmployer
 * @property string $PSIC
 * @property string $PSOC
 * @property integer $landBased
 * @property integer $seaBased
 * @property string $businessName
 * @property string $businessDateStart
 * @property string $businessAddress
 * @property integer $businessType
 * @property string $businessContactNo
 * @property string $incomeBracket
 * @property integer $occupationStatus
 * @property string $sourceIncome
 * @property integer $country
 * @property string $birthprovince
 * @property string $birthcity
 * @property integer $educationallevel
 *
 * @property UMIDActiveBranch[] $uMIDActiveBranches
 * @property UMIDDependents[] $uMIDDependents
 * @property UMIDIdentificationDetails[] $uMIDIdentificationDetails
 * @property UMIDIdentificationDetailsTrail[] $uMIDIdentificationDetailsTrails
 */
class UMIDHeader extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDHeader';
    }
    
    public $fullName;
	
    
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['umid', 'firstname', 'lastname', 'birthday', 'motherlastname', 'motherfirstname', 'birthregion', 'birthprovince', 'birthcity', 'birthcertificate', 'country', 'nationality', 'gender', 'educationallevel', 'religion', 'civilstatus', 'addressCity', 'addressDateOccupied', 'addressRegion', 'addressProvince', 'p_addressCity', 'p_addressDateOccupied', 'p_addressRegion', 'p_addressProvince'	            		
            ], 'required', 'except'=>'uploadumid'],
        	['firstname', 'validateExistence', 'on'=>['insert', 'uploadumid']],
            [['mobileNumber', 'businessContactNo', 'contactNoEmployer'], 'string', 'max'=>12],
            [['umid', 'firstname', 'middlename', 'lastname', 'extensionname', 'contact_no', 'created_by', 'remarks', 'birthcertificate', 'motherlastname', 'motherfirstname', 'mothermiddlename', 'birthregion', 'birthbarangay', 'homeNumber', 'officeNumber', 'email', 'homeAbroad', 'mobileAbroad', 'businessDirect', 'businessTrunk', 'roomNo', 'bldgName', 'phase', 'houseNo', 'Purok', 'subdivision', 'addressBarangay', 'addressCity', 'addressZipCode', 'addressRegion', 'addressProvince', 'p_roomNo', 'p_bldgname', 'p_phase', 'p_houseNo', 'p_Purok', 'p_subdivision', 'p_addressRegion', 'p_addressProvince', 'p_addressBarangay', 'p_addressCity', 'p_addressZipcode', 'addressCode', 'groupCode', 'employer', 'otherPosition', 'addressEmployer', 'contactNoEmployer', 'PSIC', 'PSOC', 'businessName', 'businessAddress', 'businessContactNo', 'birthprovince', 'birthcity'], 'string'],
            [['birthday', 'date_created', 'addressDateOccupied', 'p_addressDateOccupied', 'dateHired', 'regularization', 'businessDateStart'], 'safe'],
            [['gender', 'religion', 'nationality', 'civilstatus', 'preferredMailing', 'residenceType', 'salaryType', 'position', 'segment', 'landBased', 'seaBased', 'businessType', 'occupationStatus', 'country', 'educationallevel'], 'integer'],
            [['incomeBracket', 'sourceIncome', 'mobileNumber'], 'number'],
        ];
    }
    
    
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	$idlist = array();
    	$command = Yii::$app->db->createCommand("select top 1 * from _umidheader where firstname='".$this->firstname."' and middlename='".$this->middlename."' and lastname='".$this->lastname."' and (isActive = 1 or isActive is null)");
    	$idlist = $command->queryAll();
    	
	    
	    
	   
	   			if(!empty($idlist))  	
	     		$this->addError('firstname', "Newly encoded member is found to exist already");
    }
    
    /*public function validateContacts($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	if($this->mobileNumber="" && $this->homeNumber="" && $this->officeNumber="" && $this->email="" && $this->homeAbroad="" && $this->mobileAbroad="" && $this->businessDirect="" && $this->businessTrunk="")
    	{
    		
    	}
    		
    		
    		
    		
    } */

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'umid' => 'Umid',
            'Firstname' => 'Firstname',
            'Middlename' => 'Middlename',
            'Lastname' => 'Lastname',
            'extensionname' => 'Ext. Name',
            'birthday' => 'Birthdate',
            'contact_no' => 'Contact No.',
            'gender' => 'Gender',
            'created_by' => 'Created By',
            'date_created' => 'Date Created',
            'remarks' => 'Remarks',
            'religion' => 'Religion',
            'nationality' => 'Nationality',
            'civilstatus' => 'Civil Status',
            'birthcertificate' => 'Birth Cert. Name',
            'motherlastname' => 'Mother`s Maiden Lastname',
            'motherfirstname' => 'Mother`s Maiden Firstname',
            'mothermiddlename' => 'Mother`s Maiden Middlename',
            'birthregion' => 'Birth Region',
            'birthbarangay' => 'Birthbarangay',
            'mobileNumber' => 'Mobile Number',
            'homeNumber' => 'Home Number',
            'officeNumber' => 'Office Number',
            'email' => 'Email Address',
            'homeAbroad' => 'Home Abroad',
            'mobileAbroad' => 'Mobile Abroad',
            'businessDirect' => 'Business Direct',
            'businessTrunk' => 'Business Trunk',
            'roomNo' => 'Room No',
            'bldgName' => 'Bldg Name',
            'phase' => 'Phase',
            'houseNo' => 'House No',
            'Purok' => 'Purok',
            'subdivision' => 'Subdivision',
            'addressBarangay' => 'Address Barangay',
            'addressCity' => 'Address City',
            'addressDateOccupied' => 'Address Date Occupied',
            'addressZipCode' => 'Address Zip Code',
            'addressRegion' => 'Address Region',
            'addressProvince' => 'Address Province',
            'p_roomNo' => 'P Room No',
            'p_bldgname' => 'P Bldgname',
            'p_phase' => 'P Phase',
            'p_houseNo' => 'P House No',
            'p_Purok' => 'P  Purok',
            'p_subdivision' => 'P Subdivision',
            'p_addressRegion' => 'P Address Region',
            'p_addressProvince' => 'P Address Province',
            'p_addressBarangay' => 'P Address Barangay',
            'p_addressCity' => 'P Address City',
            'p_addressDateOccupied' => 'P Address Date Occupied',
            'p_addressZipcode' => 'P Address Zipcode',
            'preferredMailing' => 'Preferred Mailing',
            'residenceType' => 'Residence Type',
            'addressCode' => 'Address Code',
            'groupCode' => 'Group Code',
            'employer' => 'Employer',
            'salaryType' => 'Salary Type',
            'position' => 'Position',
            'otherPosition' => 'Other Position',
            'segment' => 'Segment',
            'dateHired' => 'Date Hired',
            'regularization' => 'Regularization',
            'addressEmployer' => 'Address Employer',
            'contactNoEmployer' => 'Contact No Employer',
            'PSIC' => 'Psic',
            'PSOC' => 'Psoc',
            'landBased' => 'Land Based',
            'seaBased' => 'Sea Based',
            'businessName' => 'Business Name',
            'businessDateStart' => 'Business Date Start',
            'businessAddress' => 'Business Address',
            'businessType' => 'Business Type',
            'businessContactNo' => 'Business Contact No',
            'incomeBracket' => 'Income Bracket',
            'occupationStatus' => 'Occupation Status',
            'sourceIncome' => 'Source Income',
            'country' => 'Country',
            'birthprovince' => 'Birthprovince',
            'birthcity' => 'Birthcity',
            'educationallevel' => 'Educationallevel',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDActiveBranches()
    {
        return $this->hasMany(UMIDActiveBranch::className(), ['fk_umid' => 'umid']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDDependents()
    {
        return $this->hasMany(UMIDDependents::className(), ['fk_UMID' => 'umid']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDIdentificationDetails()
    {
        return $this->hasMany(UMIDIdentificationDetails::className(), ['fk_UMID' => 'umid']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUMIDIdentificationDetailsTrails()
    {
        return $this->hasMany(UMIDIdentificationDetailsTrail::className(), ['fk_UMID' => 'umid']);
    }
    
    public function getFullName()
    {
    	return $this->lastname.', '.$this->firstname.' '.$this->extensionname.' '.$this->middlename;
    }
    
}
