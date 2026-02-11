<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class ReportController extends AbstractController
{
    #[Route('/report/stream', methods: ['GET'])]
    public function streamBigReport(): StreamedResponse
    {
        $response = new StreamedResponse(function () {
            $handle = fopen('php://output', 'w+');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Status', 'Created_At']);

            // Simulate 100k rows
            for ($i = 0; $i < 100_000; $i++) {
                fputcsv($handle, [
                    $i,
                    "User $i",
                    "user$i@example.com",
                    $i % 2 === 0 ? 'Active' : 'Inactive',
                    date('Y-m-d H:i:s')
                ]);
                
                // Crucial: Flush buffer to prevent memory explosion
                if ($i % 1000 === 0) {
                    flush();
                }
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="big_report.csv"_report.csv"');
        
        // RoadRunner/FrankenPHP specific header to disable internal buffering if needed
        $response->headers->set('X-Accel-Buffering', 'no'); 

        return $response;
    }
}
