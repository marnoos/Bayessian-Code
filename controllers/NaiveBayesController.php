<?php
require_once 'models/NaiveBayesModel.php';


class NaiveBayesController
{


    private NaiveBayesModel $model;


    public function __construct()
    {
        $this->model = new NaiveBayesModel();
    }


    public function predict(array $input): array
    {
        $classCount = $this->model->getClassCount();
        $total = array_sum($classCount);


        $pYes = $classCount['Yes'] / $total;
        $pNo = $classCount['No'] / $total;


        foreach ($input as $attr => $value) {
            $pYes *= $this->model->conditionalProbability($attr, $value, 'Yes');
            $pNo *= $this->model->conditionalProbability($attr, $value, 'No');
        }


        return [
            'result' => ($pYes > $pNo) ? 'Yes' : 'No',
            'pYes' => $pYes,
            'pNo' => $pNo
        ];
    }
}
