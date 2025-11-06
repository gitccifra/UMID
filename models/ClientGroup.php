<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientGroup".
 *
 * @property string $GroupCode
 * @property string $GroupName
 * @property string $FKCenterCodeGroup
 * @property integer $MeetingDay
 * @property string $FKCollectorID
 *
 * @property ClientCenter $fKCenterCodeGroup
 * @property LoanCollectorAgent $fKCollector
 * @property Customer[] $customers
 */
class ClientGroup extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientGroup';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['GroupCode', 'GroupName', 'FKCenterCodeGroup', 'MeetingDay', 'FKCollectorID'], 'required'],
            [['GroupCode', 'GroupName', 'FKCenterCodeGroup', 'FKCollectorID'], 'string'],
            [['MeetingDay'], 'integer'],
            [['FKCenterCodeGroup'], 'exist', 'skipOnError' => true, 'targetClass' => ClientCenter::className(), 'targetAttribute' => ['FKCenterCodeGroup' => 'CenterCode']],
            [['FKCollectorID'], 'exist', 'skipOnError' => true, 'targetClass' => LoanCollectorAgent::className(), 'targetAttribute' => ['FKCollectorID' => 'CollEmployeeID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'GroupCode' => 'Group Code',
            'GroupName' => 'Group Name',
            'FKCenterCodeGroup' => 'Fkcenter Code Group',
            'MeetingDay' => 'Meeting Day',
            'FKCollectorID' => 'Fkcollector ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFKCenterCodeGroup()
    {
        return $this->hasOne(ClientCenter::className(), ['CenterCode' => 'FKCenterCodeGroup']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFKCollector()
    {
        return $this->hasOne(LoanCollectorAgent::className(), ['CollEmployeeID' => 'FKCollectorID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customer::className(), ['FKGroupCode' => 'GroupCode']);
    }
}
