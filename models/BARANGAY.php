<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_BARANGAY".
 *
 * @property integer $ID
 * @property string $BRGY_CODE
 * @property string $BRGY_NAME
 * @property string $REG_CODE
 * @property string $PROV_CODE
 * @property string $CITY_MUN_CODE
 *
 * @property CustomerAddress2[] $customerAddress2s
 */
class BARANGAY extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_BARANGAY';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['BRGY_CODE'], 'required'],
            [['BRGY_CODE', 'BRGY_NAME', 'REG_CODE', 'PROV_CODE', 'CITY_MUN_CODE'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'BRGY_CODE' => 'Brgy  Code',
            'BRGY_NAME' => 'Brgy  Name',
            'REG_CODE' => 'Reg  Code',
            'PROV_CODE' => 'Prov  Code',
            'CITY_MUN_CODE' => 'City  Mun  Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerAddress2s()
    {
        return $this->hasMany(CustomerAddress2::className(), ['BarangayCode' => 'BRGY_CODE']);
    }
}
