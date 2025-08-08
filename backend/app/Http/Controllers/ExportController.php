<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * Export content as PDF
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:resume,cover_letter',
        ]);

        $user = $request->user();

        // Check if user has Pro subscription
        if (!$user->isPro()) {
            return response()->json([
                'error' => 'PDF export is available for Pro users only.',
            ], 403);
        }

        try {
            $content = $request->content;
            $type = $request->type;

            // Create HTML content for PDF
            $html = $this->createPdfHtml($content, $type);

            // Generate PDF
            $pdf = PDF::loadHTML($html);
            $pdf->setPaper('A4', 'portrait');

            return $pdf->stream($type . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate PDF. Please try again.',
            ], 500);
        }
    }

    /**
     * Create HTML content for PDF
     */
    private function createPdfHtml(string $content, string $type): string
    {
        $title = $type === 'resume' ? 'Professional Resume' : 'Cover Letter';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>{$title}</title>
            <style>
                body {
                    font-family: 'Arial', sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 20px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #2563eb;
                    padding-bottom: 20px;
                }
                .content {
                    white-space: pre-wrap;
                    font-size: 12px;
                }
                h1, h2, h3 {
                    color: #2563eb;
                    margin-top: 20px;
                    margin-bottom: 10px;
                }
                .section {
                    margin-bottom: 20px;
                }
                .contact-info {
                    text-align: center;
                    margin-bottom: 20px;
                }
                .experience-item, .education-item {
                    margin-bottom: 15px;
                }
                .skills {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 10px;
                }
                .skill {
                    background: #f3f4f6;
                    padding: 5px 10px;
                    border-radius: 15px;
                    font-size: 11px;
                }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>{$title}</h1>
            </div>
            <div class='content'>
                {$content}
            </div>
        </body>
        </html>
        ";
    }
} 