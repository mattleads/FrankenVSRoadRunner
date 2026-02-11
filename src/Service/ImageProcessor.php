<?php
namespace App\Service;

use Imagine\Gd\Imagine;
use Imagine\Image\Box;

class ImageProcessor
{
    private Imagine $imagine;

    public function __construct()
    {
        // We use the GD driver as it is strictly CPU-bound and blocking
        $this->imagine = new Imagine();
    }

    public function process(string $imagePath): string
    {
        $image = $this->imagine->open($imagePath);
        
        // Resize and apply effects (CPU Intensive)
        $image->resize(new Box(800, 600));
        $image->effects()->grayscale();

        // Return binary string (Memory Intensive)
        return $image->get('jpeg', ['quality' => 80]);
    }
}
