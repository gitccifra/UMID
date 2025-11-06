<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "MembershipType".
 *
 * @property integer $TypeOfMembeship
 * @property string $Description
 */
class MembershipType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'MembershipType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['Description'], 'required'],
            [['Description'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'TypeOfMembeship' => 'Type Of Membeship',
            'Description' => 'Description',
        ];
    }
}
