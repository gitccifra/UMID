<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\UMIDActiveBranch;

/**
 * UMIDActiveBranchSearch represents the model behind the search form about `app\models\UMIDActiveBranch`.
 */
class UMIDActiveBranchSearch extends UMIDActiveBranch
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'mem_type'], 'integer'],
            [['fk_umid', 'mem_status', 'customer_id', 'date_entry', 'status', 'branch_code'], 'safe'],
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
        $query = UMIDActiveBranch::find();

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

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'mem_type' => $this->mem_type,
            'date_entry' => $this->date_entry,
        ]);

        $query->andFilterWhere(['like', 'fk_umid', $this->fk_umid])
            ->andFilterWhere(['like', 'mem_status', $this->mem_status])
            ->andFilterWhere(['like', 'customer_id', $this->customer_id])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'branch_code', $this->branch_code]);

        return $dataProvider;
    }
}
