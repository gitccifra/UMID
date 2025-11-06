<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_CITY_MUNICIPAL".
 *
 * @property integer $ID
 * @property string $PSGCODE_MUNCITY
 * @property string $CITY_MUN_DESC
 * @property string $REG_CODE
 * @property string $FK_PROV_CODE
 * @property string $CITY_MUN_CODE
 *
 * @property CustomerAddress2[] $customerAddress2s
 */
class CITYMUNICIPAL extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_CITY_MUNICIPAL';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['PSGCODE_MUNCITY', 'CITY_MUN_DESC', 'REG_CODE', 'FK_PROV_CODE', 'CITY_MUN_CODE'], 'string'],
            [['CITY_MUN_CODE'], 'required'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ID' => 'ID',
            'PSGCODE_MUNCITY' => 'Psgcode  Muncity',
            'CITY_MUN_DESC' => 'City  Mun  Desc',
            'REG_CODE' => 'Reg  Code',
            'FK_PROV_CODE' => 'Fk  Prov  Code',
            'CITY_MUN_CODE' => 'City  Mun  Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerAddress2s()
    {
        return $this->hasMany(CustomerAddress2::className(), ['CityCode' => 'CITY_MUN_CODE']);
    }
}
