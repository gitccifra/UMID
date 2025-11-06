<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDUpdateTrail".
 *
 * @property integer $id
 * @property string $fk_umid
 * @property string $firstname
 * @property string $middlename
 * @property string $lastname
 * @property string $extensionname
 * @property string $birthday
 * @property string $contact_no
 * @property string $transacted_by
 * @property string $date_transacted
 * @property string $approved_by
 * @property string $date_approved
 * @property string $status
 * @property integer $gender
 * @property string $remarks
 * @property integer $religion
 * @property integer $nationality
 * @property integer $civilstatus
 * @property string $birthcertificate
 * @property string $motherlastname
 * @property string $motherfirstname
 * @property string $mothermiddlename
 * @property string $birthregion
 * @property string $birthprovince
 * @property string $birthcity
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
 * @property string $addressZipcode
 * @property string $addressRegion
 * @property string $addressProvince
 * @property string $p_roomNo
 * @property string $p_bldgName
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
 * @property integer $preferredeMailing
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
 */
class UMIDUpdateTrail extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDUpdateTrail';
    }

    /**
     * @inheritdoc
     */
    
    public $fullName;
    
    
    public function rules()
    {
        return [
            [['fk_umid', 'firstname', 'middlename', 'lastname', 'extensionname', 'contact_no', 'transacted_by', 'approved_by', 'status', 'remarks', 'birthcertificate', 'motherlastname', 'motherfirstname', 'mothermiddlename', 'birthregion', 'birthprovince', 'birthcity', 'birthbarangay', 'mobileNumber', 'homeNumber', 'officeNumber', 'email', 'homeAbroad', 'mobileAbroad', 'businessDirect', 'businessTrunk', 'roomNo', 'bldgName', 'phase', 'houseNo', 'Purok', 'subdivision', 'addressBarangay', 'addressCity', 'addressZipcode', 'addressRegion', 'addressProvince', 'p_roomNo', 'p_bldgName', 'p_phase', 'p_houseNo', 'p_Purok', 'p_subdivision', 'p_addressRegion', 'p_addressProvince', 'p_addressBarangay', 'p_addressCity', 'p_addressZipcode', 'addressCode', 'groupCode', 'employer', 'otherPosition', 'addressEmployer', 'contactNoEmployer', 'PSIC', 'PSOC', 'businessName', 'businessAddress', 'businessContactNo'], 'string'],
            [['birthday', 'date_transacted', 'date_approved', 'addressDateOccupied', 'p_addressDateOccupied', 'dateHired', 'regularization', 'businessDateStart'], 'safe'],
            [['gender', 'religion', 'nationality', 'civilstatus', 'preferredeMailing', 'residenceType', 'salaryType', 'position', 'segment', 'landBased', 'seaBased', 'businessType', 'occupationStatus'], 'integer'],
            [['incomeBracket', 'sourceIncome'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_umid' => 'Fk Umid',
            'firstname' => 'Firstname',
            'middlename' => 'Middlename',
            'lastname' => 'Lastname',
            'extensionname' => 'Extensionname',
            'birthday' => 'Birthday',
            'contact_no' => 'Contact No',
            'transacted_by' => 'Transacted By',
            'date_transacted' => 'Date Transacted',
            'approved_by' => 'Approved By',
            'date_approved' => 'Date Approved',
            'status' => 'Status',
            'gender' => 'Gender',
            'remarks' => 'Remarks',
            'religion' => 'Religion',
            'nationality' => 'Nationality',
            'civilstatus' => 'Civilstatus',
            'birthcertificate' => 'Birthcertificate',
            'motherlastname' => 'Motherlastname',
            'motherfirstname' => 'Motherfirstname',
            'mothermiddlename' => 'Mothermiddlename',
            'birthregion' => 'Birthregion',
            'birthprovince' => 'Birthprovince',
            'birthcity' => 'Birthcity',
            'birthbarangay' => 'Birthbarangay',
            'mobileNumber' => 'Mobile Number',
            'homeNumber' => 'Home Number',
            'officeNumber' => 'Office Number',
            'email' => 'Email',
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
            'addressZipcode' => 'Address Zipcode',
            'addressRegion' => 'Address Region',
            'addressProvince' => 'Address Province',
            'p_roomNo' => 'P Room No',
            'p_bldgName' => 'P Bldg Name',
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
            'preferredeMailing' => 'Preferrede Mailing',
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
        ];
    }
    
    public function getFullName()
    {
    	return $this->lastname.', '.$this->firstname.' '.$this->middlename;
    }
    
}
