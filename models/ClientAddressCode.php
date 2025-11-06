<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientAddressCode".
 *
 * @property string $AddressCode
 * @property string $AddressDesc
 * @property string $FKCreditAnalystID
 * @property string $FKCollectorID
 *
 * @property LoanCollectorAgent $fKCollector
 * @property LoanCreditAnalyst $fKCreditAnalyst
 * @property Customer[] $customers
 */
class ClientAddressCode extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientAddressCode';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['AddressCode', 'AddressDesc', 'FKCreditAnalystID', 'FKCollectorID'], 'required'],
            [['AddressCode', 'AddressDesc', 'FKCreditAnalystID', 'FKCollectorID'], 'string'],
            [['FKCollectorID'], 'exist', 'skipOnError' => true, 'targetClass' => LoanCollectorAgent::className(), 'targetAttribute' => ['FKCollectorID' => 'CollEmployeeID']],
            [['FKCreditAnalystID'], 'exist', 'skipOnError' => true, 'targetClass' => LoanCreditAnalyst::className(), 'targetAttribute' => ['FKCreditAnalystID' => 'AnalystEmployeeID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'AddressCode' => 'Address Code',
            'AddressDesc' => 'Address Desc',
            'FKCreditAnalystID' => 'Fkcredit Analyst ID',
            'FKCollectorID' => 'Fkcollector ID',
        ];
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
    public function getFKCreditAnalyst()
    {
        return $this->hasOne(LoanCreditAnalyst::className(), ['AnalystEmployeeID' => 'FKCreditAnalystID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customer::className(), ['FKAddressCode' => 'AddressCode']);
    }
}
