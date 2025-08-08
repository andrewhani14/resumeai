<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\User;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class ResumeController extends Controller
{
    /**
     * Generate a resume using AI
     */
    public function generate(Request $request)
    {
        $request->validate([
            'personalInfo' => 'required|array',
            'personalInfo.name' => 'required|string',
            'personalInfo.email' => 'required|email',
            'summary' => 'nullable|string',
            'experiences' => 'nullable|array',
            'education' => 'nullable|array',
            'skills' => 'nullable|array',
            'jobDescription' => 'required|string',
        ]);

        $user = $request->user();

        // Check if user can generate (subscription limits)
        if (!$user->canGenerate()) {
            return response()->json([
                'error' => 'You have reached your monthly generation limit. Upgrade to Pro for unlimited generations.',
            ], 403);
        }

        try {
            $prompt = $this->buildResumePrompt($request->all());
            
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert resume writer and career coach. Create professional, ATS-optimized resumes that help candidates stand out to recruiters and hiring managers.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 2000,
            ]);

            $content = $response->choices[0]->message->content;

            // Save generation to database
            $generation = Generation::create([
                'user_id' => $user->id,
                'type' => 'resume',
                'content' => $content,
                'form_data' => $request->all(),
            ]);

            return response()->json([
                'content' => $content,
                'generation_id' => $generation->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate resume. Please try again.',
            ], 500);
        }
    }

    /**
     * Build the prompt for resume generation
     */
    private function buildResumePrompt(array $data): string
    {
        $personalInfo = $data['personalInfo'];
        $summary = $data['summary'] ?? '';
        $experiences = $data['experiences'] ?? [];
        $education = $data['education'] ?? [];
        $skills = $data['skills'] ?? [];
        $jobDescription = $data['jobDescription'];

        $prompt = "Create a professional, ATS-optimized resume for the following candidate applying to this job:\n\n";
        $prompt .= "JOB DESCRIPTION:\n{$jobDescription}\n\n";
        
        $prompt .= "CANDIDATE INFORMATION:\n";
        $prompt .= "Name: {$personalInfo['name']}\n";
        $prompt .= "Email: {$personalInfo['email']}\n";
        if (!empty($personalInfo['phone'])) {
            $prompt .= "Phone: {$personalInfo['phone']}\n";
        }
        if (!empty($personalInfo['location'])) {
            $prompt .= "Location: {$personalInfo['location']}\n";
        }
        if (!empty($personalInfo['linkedin'])) {
            $prompt .= "LinkedIn: {$personalInfo['linkedin']}\n";
        }
        if (!empty($personalInfo['website'])) {
            $prompt .= "Website: {$personalInfo['website']}\n";
        }

        if (!empty($summary)) {
            $prompt .= "\nPROFESSIONAL SUMMARY:\n{$summary}\n";
        }

        if (!empty($experiences)) {
            $prompt .= "\nWORK EXPERIENCE:\n";
            foreach ($experiences as $exp) {
                $prompt .= "- Company: {$exp['company']}\n";
                $prompt .= "  Position: {$exp['position']}\n";
                $prompt .= "  Duration: {$exp['startDate']} to {$exp['endDate']}\n";
                $prompt .= "  Description: {$exp['description']}\n\n";
            }
        }

        if (!empty($education)) {
            $prompt .= "\nEDUCATION:\n";
            foreach ($education as $edu) {
                $prompt .= "- Institution: {$edu['institution']}\n";
                $prompt .= "  Degree: {$edu['degree']} in {$edu['field']}\n";
                $prompt .= "  Duration: {$edu['startDate']} to {$edu['endDate']}\n\n";
            }
        }

        if (!empty($skills)) {
            $prompt .= "\nSKILLS:\n";
            foreach ($skills as $skill) {
                $prompt .= "- {$skill['name']} ({$skill['level']})\n";
            }
        }

        $prompt .= "\n\nINSTRUCTIONS:\n";
        $prompt .= "1. Create a professional, well-formatted resume\n";
        $prompt .= "2. Optimize for ATS (Applicant Tracking Systems)\n";
        $prompt .= "3. Include relevant keywords from the job description\n";
        $prompt .= "4. Use action verbs and quantify achievements where possible\n";
        $prompt .= "5. Keep it concise and focused (1-2 pages)\n";
        $prompt .= "6. Use a clean, professional format\n";
        $prompt .= "7. Highlight the most relevant experience and skills for this specific job\n";
        $prompt .= "8. Include a compelling professional summary\n";
        $prompt .= "9. Format dates consistently\n";
        $prompt .= "10. Ensure all contact information is clearly displayed\n\n";
        
        $prompt .= "Please format the resume in a clean, professional layout that would be suitable for both ATS systems and human readers.";

        return $prompt;
    }
} 