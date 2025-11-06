<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDAuditLogs".
 *
 * @property integer $id
 * @property string $fk_username
 * @property string $operation
 * @property string $source_ip
 * @property string $row_version
 */
class UMIDAuditLogs extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDAuditLogs';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_username', 'operation', 'source_ip'], 'string'],
            [['row_version'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_username' => 'Fk Username',
            'operation' => 'Operation',
            'source_ip' => 'Source Ip',
            'row_version' => 'Row Version',
        ];
    }
}
