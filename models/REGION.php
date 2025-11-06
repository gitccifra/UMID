<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_REGION".
 *
 * @property integer $ID
 * @property string $PSGC_CODE
 * @property string $REGION_NAME
 * @property string $REGION_CODE
 *
 * @property CustomerAddress2[] $customerAddress2s
 */
class REGION extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_REGION';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['PSGC_CODE', 'REGION_NAME', 'REGION_CODE'], 'required'],
            [['PSGC_CODE', 'REGION_NAME', 'REGION_CODE'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'PSGC_CODE' => 'Psgc  Code',
            'REGION_NAME' => 'Region  Name',
            'REGION_CODE' => 'Region  Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerAddress2s()
    {
        return $this->hasMany(CustomerAddress2::className(), ['RegionCode' => 'REGION_CODE']);
    }
}
