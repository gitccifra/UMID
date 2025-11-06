<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\UMIDHeader;

/**
 * UMIDHeaderSearch represents the model behind the search form about `app\models\UMIDHeader`.
 */
class UMIDHeaderSearch extends UMIDHeader
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['umid', 'fullName', 'firstname', 'middlename', 'lastname', 'extensionname', 'birthday', 'contact_no'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = UMIDHeader::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        
        $dataProvider->setSort([
        		'attributes' => [
        				'id',
        				'fullName' => [
        						'asc' => ['lastname' => SORT_ASC],
        						'desc' => ['lastname' => SORT_DESC],
        						'label' => 'full Name',
        						'default' => SORT_ASC
        				],
        				
        		]
        ]);
        

        // grid filtering conditions
        $query->andFilterWhere([
            'birthday' => $this->birthday,
        ]);

        $query->andFilterWhere(['like', 'umid', $this->umid])
            ->andFilterWhere(['like', 'firstname', $this->firstname])
            ->andFilterWhere(['like', 'middlename', $this->middlename])
            ->andFilterWhere(['like', 'lastname', $this->lastname])
            ->andFilterWhere(['like', 'extensionname', $this->extensionname])
            ->andFilterWhere(['like', 'contact_no', $this->contact_no])
            ->andWhere(['in(1)', "isActive", new \yii\db\Expression(' OR isActive is null')])
            ->andFilterWhere(['like', "(lastname + ', ' + firstname + case when extensionname is null or extensionname='' then ' ' else ' ' + extensionname + ' ' END + isnull(middlename,''))", $this->fullName."%", false]);

        return $dataProvider;
    }


    public function searchGuest($params, $user)
    {
        $query = UMIDHeader::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        
        $dataProvider->setSort([
        		'attributes' => [
        				'id',
        				'fullName' => [
        						'asc' => ['lastname' => SORT_ASC],
        						'desc' => ['lastname' => SORT_DESC],
        						'label' => 'full Name',
        						'default' => SORT_ASC
        				],
        				
        		]
        ]);
        

        // grid filtering conditions
        $query->andFilterWhere([
            'birthday' => $this->birthday,
            'created_by' => $user
        ]);

        $query->andFilterWhere(['like', 'umid', $this->umid])
            ->andFilterWhere(['like', 'firstname', $this->firstname])
            ->andFilterWhere(['like', 'middlename', $this->middlename])
            ->andFilterWhere(['like', 'lastname', $this->lastname])
            ->andFilterWhere(['like', 'extensionname', $this->extensionname])
            ->andFilterWhere(['like', 'contact_no', $this->contact_no])
            ->andWhere(['in(1)', "isActive", new \yii\db\Expression(' OR isActive is null')])
            ->andFilterWhere(['like', "(lastname + ', ' + firstname + case when extensionname is null or extensionname='' then ' ' else ' ' + extensionname + ' ' END + isnull(middlename,''))", $this->fullName."%", false]);

        return $dataProvider;
    }
}
