<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $school = $user->school;
        if (!$school) {
            abort(403, 'Profil sekolah tidak ditemukan.');
        }
        $currentSurvey = Survey::where('school_id', $school->id)
            ->where('year', date('Y'))
            ->first();
        $historySurveys = Survey::where('school_id', $school->id)
            ->orderBy('year', 'desc')
            ->get();

        $activeBadgeSurvey = $historySurveys->first(function ($s) {
            return $s->has_digital_badge;
        });

        $surveyStatus = $currentSurvey ? $currentSurvey->status : 'none';
        return view('school.dashboard', compact('user', 'school', 'currentSurvey', 'surveyStatus', 'historySurveys', 'activeBadgeSurvey'));
    }
}
