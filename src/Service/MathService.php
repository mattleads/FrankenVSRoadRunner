<?php
namespace App\Service;

class MathService
{
    public function multiplyMatrix(int $size): array
    {
        $matrixA = $this->generateMatrix($size);
        $matrixB = $this->generateMatrix($size);
        $result = array_fill(0, $size, array_fill(0, $size, 0));

        for ($i = 0; $i < $size; $i++) {
            for ($j = 0; $j < $size; $j++) {
                for ($k = 0; $k < $size; $k++) {
                    $result[$i][$j] += $matrixA[$i][$k] * $matrixB[$k][$j];
                }
            }
        }

        return $result;
    }

    private function generateMatrix(int $size): array
    {
        $matrix = [];
        for ($i = 0; $i < $size; $i++) {
            for ($j = 0; $j < $size; $j++) {
                $matrix[$i][$j] = rand(1, 100);
            }
        }
        return $matrix;
    }
}
