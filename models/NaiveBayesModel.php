<?php
class NaiveBayesModel
{


    private array $data = [
        ['Outlook' => 'Rainy', 'Temperature' => 'Hot', 'Humidity' => 'High', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Rainy', 'Temperature' => 'Hot', 'Humidity' => 'High', 'Windy' => true, 'Play' => 'No'],
        ['Outlook' => 'Overcast', 'Temperature' => 'Hot', 'Humidity' => 'High', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Sunny', 'Temperature' => 'Mild', 'Humidity' => 'High', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Sunny', 'Temperature' => 'Cool', 'Humidity' => 'Normal', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Sunny', 'Temperature' => 'Cool', 'Humidity' => 'Normal', 'Windy' => true, 'Play' => 'No'],
        ['Outlook' => 'Overcast', 'Temperature' => 'Cool', 'Humidity' => 'Normal', 'Windy' => true, 'Play' => 'Yes'],
        ['Outlook' => 'Rainy', 'Temperature' => 'Mild', 'Humidity' => 'High', 'Windy' => false, 'Play' => 'No'],
        ['Outlook' => 'Rainy', 'Temperature' => 'Cool', 'Humidity' => 'Normal', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Sunny', 'Temperature' => 'Mild', 'Humidity' => 'Normal', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Rainy', 'Temperature' => 'Mild', 'Humidity' => 'Normal', 'Windy' => true, 'Play' => 'Yes'],
        ['Outlook' => 'Overcast', 'Temperature' => 'Mild', 'Humidity' => 'High', 'Windy' => true, 'Play' => 'Yes'],
        ['Outlook' => 'Overcast', 'Temperature' => 'Hot', 'Humidity' => 'Normal', 'Windy' => false, 'Play' => 'Yes'],
        ['Outlook' => 'Sunny', 'Temperature' => 'Mild', 'Humidity' => 'High', 'Windy' => true, 'Play' => 'No'],
    ];


    public function getClassCount(): array
    {
        $count = ['Yes' => 0, 'No' => 0];
        foreach ($this->data as $row) {
            $count[$row['Play']]++;
        }
        return $count;
    }


    public function conditionalProbability(string $attr, $value, string $class): float
    {
        $match = 0;
        $total = 0;
        foreach ($this->data as $row) {
            if ($row['Play'] === $class) {
                $total++;
                if ($row[$attr] === $value) $match++;
            }
        }
        return $match / $total;
    }
}
