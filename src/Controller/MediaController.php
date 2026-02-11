<?php
namespace App\Controller;

use App\Service\ImageProcessor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class MediaController extends AbstractController
{
    #[Route('/media/process', methods: ['POST'])]
    public function process(Request $request, ImageProcessor $processor): Response
    {
        /** @var UploadedFile $file */
        $file = $request->files->get('image');
        
        if (!$file) {
            return new Response('No image provided', 400);
        }

        $processedImage = $processor->process($file->getPathname());

        return new Response($processedImage, 200, [
            'Content-Type' => 'image/jpeg',
            // Prevent caching for benchmark accuracy
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
