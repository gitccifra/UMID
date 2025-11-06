<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDBranchTransactions".
 *
 * @property integer $id
 * @property string $fk_umid
 * @property string $transaction_date
 * @property string $transaction_type
 * @property string $requested_by
 * @property string $date_requested
 * @property string $approved_by
 * @property string $date_approved
 * @property string $remarks
 * @property string $branch_code
 */
class UMIDBranchTransactions extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDBranchTransactions';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_umid', 'transaction_type', 'requested_by', 'approved_by', 'remarks', 'branch_code'], 'string'],
        	[['fk_umid', 'transaction_type', 'requested_by', 'remarks'], 'required'],
        	[['transaction_date', 'date_requested', 'date_approved'], 'safe'],
        ];
    }
    
    
    
    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_umid' => 'Fk Umid',
            'transaction_date' => 'Transaction Date',
            'transaction_type' => 'Transaction Type',
            'requested_by' => 'Requested By',
            'date_requested' => 'Date Requested',
            'approved_by' => 'Approved By',
            'date_approved' => 'Date Approved',
            'remarks' => 'Remarks',
            'branch_code' => 'Branch Code',
        ];
    }
}
