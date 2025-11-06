<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ClientResidenceType".
 *
 * @property integer $ResidenceTypeID
 * @property string $ResidenceDesc
 *
 * @property CustomerAddress2[] $customerAddress2s
 * @property Customer[] $customers
 */
class ClientResidenceType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ClientResidenceType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['ResidenceDesc'], 'required'],
            [['ResidenceDesc'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ResidenceTypeID' => 'Residence Type ID',
            'ResidenceDesc' => 'Residence Desc',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerAddress2s()
    {
        return $this->hasMany(CustomerAddress2::className(), ['TypeOfResidence' => 'ResidenceTypeID']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customer::className(), ['FKTypeOfResidence' => 'ResidenceTypeID']);
    }
}
