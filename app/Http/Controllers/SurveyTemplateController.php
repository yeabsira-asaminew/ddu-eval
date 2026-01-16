<?php

namespace App\Http\Controllers;

use App\Models\SurveyTemplate;
use App\Models\Section;
use App\Models\Question;
use App\Models\Option;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveyTemplateController extends Controller
{
    public function index()
    {
        $templates = SurveyTemplate::withCount(['sections', 'questions'])->latest()->get();
        return view('survey-templates.index', compact('templates'));
    }

    public function create()
    {
        return view('survey-templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $template = SurveyTemplate::create($validated);

        return redirect()->route('survey-templates.edit', $template)
            ->with('success', 'Survey template created successfully.');
    }

    public function edit(SurveyTemplate $surveyTemplate)
    {
        $surveyTemplate->load(['sections.questions.options']);
        $teachers = Teacher::all();
        
        return view('survey-templates.edit', compact('surveyTemplate', 'teachers'));
    }

    public function update(Request $request, SurveyTemplate $surveyTemplate)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $surveyTemplate->update($validated);

        return back()->with('success', 'Survey template updated successfully.');
    }

    public function destroy(SurveyTemplate $surveyTemplate)
    {
        $surveyTemplate->delete();
        return redirect()->route('survey-templates.index')
            ->with('success', 'Survey template deleted successfully.');
    }

    public function assignTeachers(Request $request, SurveyTemplate $surveyTemplate)
    {
        $request->validate([
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id',
        ]);

        $surveyTemplate->teachers()->sync($request->teacher_ids);

        return back()->with('success', 'Teachers assigned to survey template successfully.');
    }

    public function storeSection(Request $request, SurveyTemplate $surveyTemplate)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $order = $surveyTemplate->sections()->max('order') + 1;
        $validated['order'] = $order;

        $section = $surveyTemplate->sections()->create($validated);

        return response()->json([
            'success' => true,
            'section' => $section,
            'message' => 'Section added successfully.'
        ]);
    }

    public function updateSection(Request $request, Section $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'integer',
        ]);

        $section->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Section updated successfully.'
        ]);
    }

    public function deleteSection(Section $section)
    {
        $section->delete();
        return response()->json(['success' => true]);
    }

    public function storeQuestion(Request $request, Section $section)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'type' => 'required|in:short_answer,multiple_choice,radio,explanation',
            'is_required' => 'boolean',
            'has_other_option' => 'boolean',
            'options' => 'array',
            'options.*' => 'string',
        ]);

        DB::beginTransaction();
        try {
            $order = $section->questions()->max('order') + 1;
            $validated['order'] = $order;

            $question = $section->questions()->create($validated);

            // Create options if provided
            if (in_array($question->type, ['multiple_choice', 'radio']) && !empty($validated['options'])) {
                foreach ($validated['options'] as $index => $optionText) {
                    $question->options()->create([
                        'text' => $optionText,
                        'order' => $index
                    ]);
                }
            }

            DB::commit();

            $question->load('options');

            return response()->json([
                'success' => true,
                'question' => $question,
                'message' => 'Question added successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to add question.'
            ], 500);
        }
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'type' => 'required|in:short_answer,multiple_choice,radio,explanation',
            'is_required' => 'boolean',
            'has_other_option' => 'boolean',
            'order' => 'integer',
        ]);

        $question->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Question updated successfully.'
        ]);
    }

    public function deleteQuestion(Question $question)
    {
        $question->delete();
        return response()->json(['success' => true]);
    }

    public function storeOption(Request $request, Question $question)
    {
        $validated = $request->validate([
            'text' => 'required|string',
        ]);

        $order = $question->options()->max('order') + 1;
        $validated['order'] = $order;

        $option = $question->options()->create($validated);

        return response()->json([
            'success' => true,
            'option' => $option,
            'message' => 'Option added successfully.'
        ]);
    }

    public function updateOption(Request $request, Option $option)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'order' => 'integer',
        ]);

        $option->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Option updated successfully.'
        ]);
    }

    public function deleteOption(Option $option)
    {
        $option->delete();
        return response()->json(['success' => true]);
    }
}