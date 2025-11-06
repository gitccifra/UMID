<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDDeactivateBranchAccount".
 *
 * @property integer $id
 * @property string $fk_umid
 * @property string $transaction_type
 * @property string $requested_by
 * @property string $date_requested
 * @property string $approved_by
 * @property string $date_approved
 * @property string $status
 * @property string $remarks
 * @property string $branch_code
 */
class UMIDDeactivateBranchAccount extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDDeactivateBranchAccount';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_umid', 'transaction_type', 'requested_by', 'date_requested', 'approved_by', 'date_approved', 'status', 'remarks', 'branch_code'], 'required'],
        	['transaction_type', 'validateExistence', 'on'=>'insert'],
        	[['fk_umid', 'transaction_type', 'requested_by', 'approved_by', 'status', 'remarks', 'branch_code'], 'string'],
            [['date_requested', 'date_approved'], 'safe'],
        ];
    }
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
    	$idlist = array();
    	$command = Yii::$app->db->createCommand("select top 1 * from _UMIDDeactivateBranchAccount where status='PENDING' and fk_umid='".$this->fk_umid."' and branch_code='".$this->branch_code."'");
    	$idlist = $command->queryAll();
    	
    	
    	
    	
    	if(!empty($idlist))
    		$this->addError('transaction_type', "Member has still a pending update.");
    		
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_umid' => 'Fk Umid',
            'transaction_type' => 'Transaction Type',
            'requested_by' => 'Requested By',
            'date_requested' => 'Date Requested',
            'approved_by' => 'Approved By',
            'date_approved' => 'Date Approved',
            'status' => 'Status',
            'remarks' => 'Remarks',
            'branch_code' => 'Branch Code',
        ];
    }
}
