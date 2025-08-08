<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\User;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class CoverLetterController extends Controller
{
    /**
     * Generate a cover letter using AI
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
            $prompt = $this->buildCoverLetterPrompt($request->all());
            
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an expert cover letter writer and career coach. Create compelling, personalized cover letters that help candidates connect with hiring managers and demonstrate their value.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1500,
            ]);

            $content = $response->choices[0]->message->content;

            // Save generation to database
            $generation = Generation::create([
                'user_id' => $user->id,
                'type' => 'cover_letter',
                'content' => $content,
                'form_data' => $request->all(),
            ]);

            return response()->json([
                'content' => $content,
                'generation_id' => $generation->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate cover letter. Please try again.',
            ], 500);
        }
    }

    /**
     * Build the prompt for cover letter generation
     */
    private function buildCoverLetterPrompt(array $data): string
    {
        $personalInfo = $data['personalInfo'];
        $summary = $data['summary'] ?? '';
        $experiences = $data['experiences'] ?? [];
        $education = $data['education'] ?? [];
        $skills = $data['skills'] ?? [];
        $jobDescription = $data['jobDescription'];

        $prompt = "Create a compelling, personalized cover letter for the following candidate applying to this job:\n\n";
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

        if (!empty($summary)) {
            $prompt .= "\nPROFESSIONAL SUMMARY:\n{$summary}\n";
        }

        if (!empty($experiences)) {
            $prompt .= "\nRELEVANT EXPERIENCE:\n";
            foreach ($experiences as $exp) {
                $prompt .= "- {$exp['position']} at {$exp['company']} ({$exp['startDate']} - {$exp['endDate']})\n";
                $prompt .= "  {$exp['description']}\n\n";
            }
        }

        if (!empty($education)) {
            $prompt .= "\nEDUCATION:\n";
            foreach ($education as $edu) {
                $prompt .= "- {$edu['degree']} in {$edu['field']} from {$edu['institution']}\n";
            }
        }

        if (!empty($skills)) {
            $prompt .= "\nKEY SKILLS:\n";
            foreach ($skills as $skill) {
                $prompt .= "- {$skill['name']} ({$skill['level']})\n";
            }
        }

        $prompt .= "\n\nINSTRUCTIONS:\n";
        $prompt .= "1. Create a compelling, personalized cover letter\n";
        $prompt .= "2. Address the hiring manager professionally\n";
        $prompt .= "3. Show enthusiasm for the specific role and company\n";
        $prompt .= "4. Connect the candidate's experience to the job requirements\n";
        $prompt .= "5. Include specific examples of relevant achievements\n";
        $prompt .= "6. Demonstrate understanding of the company and role\n";
        $prompt .= "7. Keep it concise (3-4 paragraphs, 1 page)\n";
        $prompt .= "8. Use a professional, confident tone\n";
        $prompt .= "9. Include a clear call to action\n";
        $prompt .= "10. End with a professional closing\n\n";
        
        $prompt .= "Please format the cover letter in a professional business letter format with proper salutation, body paragraphs, and closing.";

        return $prompt;
    }
} 