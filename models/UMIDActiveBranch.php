<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "_UMIDActiveBranch".
 *
 * @property integer $id
 * @property string $fk_umid
 * @property integer $mem_type
 * @property string $mem_status
 * @property string $customer_id
 * @property string $date_entry
 * @property string $status
 * @property string $branch_code
 *
 * @property UMIDHeader $fkUm
 */
class UMIDActiveBranch extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '_UMIDActiveBranch';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['fk_umid', 'mem_status', 'customer_id', 'status', 'branch_code'], 'string'],
        	['fk_umid', 'validateExistence', 'on'=>'insert'],
        	[['customer_id', 'branch_code', 'mem_type', 'date_entry'], 'required'],
            [['mem_type'], 'integer'],
            [['date_entry'], 'safe'],
            [['fk_umid'], 'exist', 'skipOnError' => true, 'targetClass' => UMIDHeader::className(), 'targetAttribute' => ['fk_umid' => 'umid']],
        ];
    }
    
    
    
    
    public function validateExistence($attribute, $params)
    {
    	//check uniqueness of the member to be encoded
		if($this->mem_type==1)
		{
			$idlist = array();
			$command = Yii::$app->db->createCommand("select top 1 * from _umidactivebranch where fk_umid='".$this->fk_umid."' and mem_type = 1
												 and mem_status='ACTIVE' and status='APPROVED'");
			$idlist = $command->queryAll();
			
			if(count($idlist))
				$this->addError('branch_code', "Member already a Regular Member in branch ".$idlist[0]['branch_code']);
			
		}
		
		else
		{
			$idlist = array();
			$command = Yii::$app->db->createCommand("select top 1 * from _umidactivebranch where fk_umid='".$this->fk_umid."'
											and branch_code='".$this->branch_code."' and mem_status='ACTIVE' and status='APPROVED'");
			$idlist = $command->queryAll();
			
			if(count($idlist))
				$this->addError('branch_code', "Member already is a member of this branch. Kindly check ");
				
		}
	
    }
    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fk_umid' => 'Permanent ID',
            'mem_type' => 'Membership Type',
            'mem_status' => 'Mem Status',
            'customer_id' => 'Customer ID',
            'date_entry' => 'Date Entry',
            'status' => 'Status',
            'branch_code' => 'Branch Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFkUm()
    {
        return $this->hasOne(UMIDHeader::className(), ['umid' => 'fk_umid']);
    }

}
