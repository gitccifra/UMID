<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_SegmentType".
 *
 * @property string $SegmentIDType
 * @property string $SegmentName
 */
class SegmentType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_SegmentType';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['SegmentIDType', 'SegmentName'], 'required'],
            [['SegmentIDType'], 'integer'],
            [['SegmentName'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'SegmentIDType' => 'Segment Idtype',
            'SegmentName' => 'Segment Name',
        ];
    }
}
