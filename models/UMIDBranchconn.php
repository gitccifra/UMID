<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDBranchconn".
 *
 * @property string $branch_code
 * @property string $dsn
 * @property string $username
 * @property string $password
 */
class UMIDBranchconn extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDBranchconn';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['branch_code'], 'required'],
            [['branch_code', 'dsn', 'username', 'password'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'branch_code' => 'Branch Code',
            'dsn' => 'Dsn',
            'username' => 'Username',
            'password' => 'Password',
        ];
    }
}
