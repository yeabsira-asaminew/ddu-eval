<?php

namespace App\Http\Controllers;

use App\Models\SurveyTemplate;
use App\Models\Teacher;
use App\Models\Response;
use App\Models\Question;
use App\Models\Section;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total survey templates
        $totalTemplates = SurveyTemplate::count();

        // Total teachers
        $totalTeachers = Teacher::count();

        // Total responses (only submitted ones)
        $totalResponses = Response::whereNotNull('submitted_at')->count();

        // Active survey templates
        $activeTemplates = SurveyTemplate::where('is_active', true)->count();

        // Teachers with assigned surveys
        $teachersWithSurveys = Teacher::has('surveyTemplates')->count();

        // Today's responses
        $todaysResponses = Response::whereDate('submitted_at', today())->count();

        // Total questions
        $totalQuestions = Question::count();

        // Total sections
        $totalSections = Section::count();

        // Average response time (in minutes)
        $avgResponseTime = Response::whereNotNull('submitted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, submitted_at)) as avg_minutes')
            ->first()->avg_minutes ?? 0;

        // Recent responses (last 5)
        $recentResponses = Response::with(['teacher', 'surveyTemplate'])
            ->whereNotNull('submitted_at')
            ->latest()
            ->take(5)
            ->get();

        // Response rate calculation
        $totalAssigned = Teacher::has('surveyTemplates')->count();
        $responseRate = $totalAssigned > 0 ? 
            min(round(($totalResponses / ($totalAssigned * 3)) * 100, 0), 100) : 0;

        // Teacher assignment percentage
        $teacherAssignment = $totalTeachers > 0 ? 
            round(($teachersWithSurveys / $totalTeachers) * 100, 0) : 0;

        // System utilization
        $utilization = ($totalTemplates > 0 && $totalTeachers > 0) ? 100 : 0;

        // Prepare data for pie chart
        $systemOverviewData = [
            'activeTemplates' => $activeTemplates,
            'teachersWithSurveys' => $teachersWithSurveys,
            'todaysResponses' => $todaysResponses,
        ];

        // Response trend data (last 7 days)
        $responseTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Response::whereDate('submitted_at', $date->toDateString())
                ->whereNotNull('submitted_at')
                ->count();
            
            $responseTrend[] = [
                'date' => $date->format('M d'),
                'count' => $count
            ];
        }

        return view('auth.dashboard', compact(
            'totalTemplates',
            'totalTeachers',
            'totalResponses',
            'activeTemplates',
            'teachersWithSurveys',
            'todaysResponses',
            'totalQuestions',
            'totalSections',
            'avgResponseTime',
            'recentResponses',
            'responseRate',
            'teacherAssignment',
            'utilization',
            'systemOverviewData',
            'responseTrend'
        ));
    }

    // Keep the other analytics methods from the original AdminController
    public function templateAnalytics(SurveyTemplate $surveyTemplate)
    {
        $surveyTemplate->load(['sections.questions' => function ($query) {
            $query->withCount('answers');
        }]);

        // Get response count
        $responseCount = $surveyTemplate->responses()
            ->whereNotNull('submitted_at')
            ->count();

        // Get teachers using this template
        $teachers = $surveyTemplate->teachers;

        return view('auth.analytics.template-analytics', compact('surveyTemplate', 'responseCount', 'teachers'));
    }

    public function questionAnalytics(Question $question)
    {
        $question->load(['section.surveyTemplate', 'options']);

        // Get total responses for this question
        $totalResponses = $question->answers()
            ->whereHas('response', function ($query) {
                $query->whereNotNull('submitted_at');
            })
            ->count();

        // For multiple choice/radio questions, get option counts
        $optionStats = [];
        if (in_array($question->type, ['multiple_choice', 'radio'])) {
            $optionStats = DB::table('answers')
                ->select('options.text', DB::raw('COUNT(answers.id) as count'))
                ->join('options', 'answers.option_id', '=', 'options.id')
                ->where('answers.question_id', $question->id)
                ->whereHas('response', function ($query) {
                    $query->whereNotNull('submitted_at');
                })
                ->groupBy('options.id', 'options.text')
                ->get()
                ->mapWithKeys(function ($item) use ($totalResponses) {
                    $percentage = $totalResponses > 0 ? ($item->count / $totalResponses * 100) : 0;
                    return [
                        $item->text => [
                            'count' => $item->count,
                            'percentage' => round($percentage, 2)
                        ]
                    ];
                })->toArray();

            // Get "Other" responses count
            $otherCount = $question->answers()
                ->where('is_other', true)
                ->whereHas('response', function ($query) {
                    $query->whereNotNull('submitted_at');
                })
                ->count();

            if ($otherCount > 0) {
                $otherPercentage = $totalResponses > 0 ? ($otherCount / $totalResponses * 100) : 0;
                $optionStats['Other'] = [
                    'count' => $otherCount,
                    'percentage' => round($otherPercentage, 2)
                ];
            }
        }

        // Get text responses for short answer and explanation
        $textResponses = [];
        if (in_array($question.type, ['short_answer', 'explanation'])) {
            $textResponses = $question->answers()
                ->with('response.teacher')
                ->whereHas('response', function ($query) {
                    $query->whereNotNull('submitted_at');
                })
                ->whereNotNull('answer_text')
                ->latest()
                ->take(50)
                ->get();
        }

        // Get "Other" text responses
        $otherTextResponses = $question->answers()
            ->with('response.teacher')
            ->where('is_other', true)
            ->whereHas('response', function ($query) {
                $query->whereNotNull('submitted_at');
            })
            ->whereNotNull('other_text')
            ->latest()
            ->take(50)
            ->get();

        return view('auth.analytics.question-analytics', compact(
            'question',
            'totalResponses',
            'optionStats',
            'textResponses',
            'otherTextResponses'
        ));
    }

    public function teacherAnalytics(Teacher $teacher)
    {
        $teacher->load(['surveyTemplates']);

        // Get response statistics
        $responseStats = DB::table('responses')
            ->select(
                'survey_templates.title',
                DB::raw('COUNT(responses.id) as response_count'),
                DB::raw('MIN(responses.created_at) as first_response'),
                DB::raw('MAX(responses.created_at) as last_response')
            )
            ->join('survey_templates', 'responses.survey_template_id', '=', 'survey_templates.id')
            ->where('responses.teacher_id', $teacher->id)
            ->whereNotNull('responses.submitted_at')
            ->groupBy('survey_templates.id', 'survey_templates.title')
            ->get();

        return view('auth.analytics.teacher-analytics', compact('teacher', 'responseStats'));
    }
}