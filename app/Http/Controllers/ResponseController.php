<?php

namespace App\Http\Controllers;

use App\Models\Response as SurveyResponse;
use App\Models\SurveyTemplate;
use App\Models\Teacher;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResponseController extends Controller
{
    public function index()
    {
        $responses = SurveyResponse::with(['surveyTemplate', 'teacher'])
            ->whereNotNull('submitted_at')
            ->latest()
            ->paginate(20);

        return view('responses.index', compact('responses'));
    }

    public function create($teacherId, $templateId)
    {
        $teacher = Teacher::findOrFail($teacherId);
        $template = SurveyTemplate::with(['sections.questions.options'])
            ->findOrFail($templateId);

        // Check if template is assigned to teacher
        if (!$teacher->surveyTemplates()->where('survey_template_id', $templateId)->exists()) {
            abort(403, 'This survey is not assigned to this teacher.');
        }

        return view('responses.create', compact('teacher', 'template'));
    }

    public function store(Request $request, $teacherId, $templateId)
    {
        $teacher = Teacher::findOrFail($teacherId);
        $template = SurveyTemplate::with(['questions' => function ($query) {
            $query->where('is_required', true);
        }])->findOrFail($templateId);

        // Validate required questions
        $requiredQuestions = $template->questions;
        $rules = [];
        $customMessages = [];

        foreach ($requiredQuestions as $question) {
            $fieldName = "answers.{$question->id}";
            
            if (in_array($question->type, ['multiple_choice', 'radio'])) {
                $rules[$fieldName] = 'required';
            } else {
                $rules[$fieldName] = 'required|string';
            }
            
            $customMessages["{$fieldName}.required"] = "This question is required.";
        }

        $request->validate($rules, $customMessages);

        DB::beginTransaction();
        try {
            // Create response
            $response = SurveyResponse::create([
                'survey_template_id' => $templateId,
                'teacher_id' => $teacherId,
                'respondent_email' => $request->input('respondent_email'),
                'respondent_name' => $request->input('respondent_name'),
                'submitted_at' => now(),
            ]);

            // Process answers
            $answers = $request->input('answers', []);
            $otherTexts = $request->input('other_texts', []);

            foreach ($answers as $questionId => $answerValue) {
                $question = $template->questions->find($questionId);
                
                if (!$question) continue;

                $answerData = [
                    'response_id' => $response->id,
                    'question_id' => $questionId,
                ];

                if ($question->type === 'multiple_choice') {
                    // Handle multiple choice (checkbox)
                    if (is_array($answerValue)) {
                        foreach ($answerValue as $optionValue) {
                            if ($optionValue === 'other' && isset($otherTexts[$questionId])) {
                                // Handle "Other" option
                                Answer::create(array_merge($answerData, [
                                    'is_other' => true,
                                    'other_text' => $otherTexts[$questionId],
                                ]));
                            } elseif (is_numeric($optionValue)) {
                                // Regular option
                                Answer::create(array_merge($answerData, [
                                    'option_id' => $optionValue,
                                ]));
                            }
                        }
                    }
                } elseif (in_array($question->type, ['radio', 'short_answer', 'explanation'])) {
                    // Handle radio, short answer, and explanation
                    if ($answerValue === 'other' && isset($otherTexts[$questionId])) {
                        Answer::create(array_merge($answerData, [
                            'is_other' => true,
                            'other_text' => $otherTexts[$questionId],
                        ]));
                    } elseif ($question->type === 'radio' && is_numeric($answerValue)) {
                        Answer::create(array_merge($answerData, [
                            'option_id' => $answerValue,
                        ]));
                    } else {
                        Answer::create(array_merge($answerData, [
                            'answer_text' => $answerValue,
                        ]));
                    }
                }
            }

            DB::commit();

            return redirect()->route('responses.thankyou')
                ->with('success', 'Survey submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to submit survey. Please try again.');
        }
    }

    public function show(SurveyResponse $response)
    {
        $response->load(['teacher', 'surveyTemplate', 'answers.question', 'answers.option']);
        
        return view('responses.show', compact('response'));
    }

    public function byTeacher(Teacher $teacher)
    {
        $responses = $teacher->responses()
            ->with(['surveyTemplate'])
            ->whereNotNull('submitted_at')
            ->latest()
            ->paginate(20);

        return view('responses.by-teacher', compact('teacher', 'responses'));
    }

    public function byTemplate(SurveyTemplate $surveyTemplate)
    {
        $responses = $surveyTemplate->responses()
            ->with(['teacher'])
            ->whereNotNull('submitted_at')
            ->latest()
            ->paginate(20);

        return view('responses.by-template', compact('surveyTemplate', 'responses'));
    }
}