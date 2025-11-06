<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_PROVINCE".
 *
 * @property integer $ID
 * @property string $PSGCODE_PROVINCE
 * @property string $PROVINCE_NAME
 * @property string $FK_REGION_CODE
 * @property string $PROV_CODE
 *
 * @property CustomerAddress2[] $customerAddress2s
 */
class PROVINCE extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_PROVINCE';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['PSGCODE_PROVINCE', 'PROVINCE_NAME', 'FK_REGION_CODE', 'PROV_CODE'], 'string'],
            [['PROV_CODE'], 'required'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'PSGCODE_PROVINCE' => 'Psgcode  Province',
            'PROVINCE_NAME' => 'Province  Name',
            'FK_REGION_CODE' => 'Fk  Region  Code',
            'PROV_CODE' => 'Prov  Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerAddress2s()
    {
        return $this->hasMany(CustomerAddress2::className(), ['ProvinceCode' => 'PROV_CODE']);
    }
}
