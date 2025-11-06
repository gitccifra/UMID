<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\UMIDUpdateTrail;

/**
 * UMIDUpdateTrailSearch represents the model behind the search form about `app\models\UMIDUpdateTrail`.
 */
class UMIDUpdateTrailSearch extends UMIDUpdateTrail
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['fk_umid', 'fullName', 'firstname', 'middlename', 'lastname', 'extensionname', 'birthday', 'contact_no', 'transacted_by', 'date_transacted', 'approved_by', 'date_approved', 'status'], 'safe'],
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
        $query = UMIDUpdateTrail::find();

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
            'id' => $this->id,
            'birthday' => $this->birthday,
            'date_transacted' => $this->date_transacted,
            'date_approved' => $this->date_approved,
        ]);

        $query->andFilterWhere(['like', 'fk_umid', $this->fk_umid])
            ->andFilterWhere(['like', 'firstname', $this->firstname])
            ->andFilterWhere(['like', 'middlename', $this->middlename])
            ->andFilterWhere(['like', 'lastname', $this->lastname])
            ->andFilterWhere(['like', 'extensionname', $this->extensionname])
            ->andFilterWhere(['like', 'contact_no', $this->contact_no])
            ->andFilterWhere(['like', 'transacted_by', $this->transacted_by])
            ->andFilterWhere(['like', 'approved_by', $this->approved_by])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', "(lastname + ', ' + firstname + ' ' + middlename)", $this->fullName]);
        //	->andWhere("(lastname + ', ' + firstname + ' ' + middlename) LIKE '".$this->fullName."%'");

        return $dataProvider;
    }
}
