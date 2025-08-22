<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Course;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('course.teacher');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->paginate(15);
        $courses = Course::where('status', 'active')->get();

        // Créer une vue calendrier
        $weeklySchedule = $this->buildWeeklySchedule();

        return view('admin.schedules.index', compact('schedules', 'courses', 'weeklySchedule'));
    }

    public function create(Request $request)
    {
        $courses = Course::where('status', 'active')->get();
        $selectedCourse = $request->course_id ? Course::find($request->course_id) : null;

        return view('admin.schedules.create', compact('courses', 'selectedCourse'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'type' => 'required|in:lecture,lab,tutorial',
        ]);

        // Vérifier les conflits d'horaires
        $conflict = Schedule::where('day_of_week', $request->day_of_week)
            ->where('room', $request->room)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflict) {
            return back()->withErrors(['room' => 'Conflit d\'horaire détecté pour cette salle.']);
        }

        Schedule::create($request->all());

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Horaire créé avec succès.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load('course.teacher');
        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $courses = Course::where('status', 'active')->get();
        return view('admin.schedules.edit', compact('schedule', 'courses'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'type' => 'required|in:lecture,lab,tutorial',
        ]);

        // Vérifier les conflits (exclure le planning actuel)
        $conflict = Schedule::where('id', '!=', $schedule->id)
            ->where('day_of_week', $request->day_of_week)
            ->where('room', $request->room)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflict) {
            return back()->withErrors(['room' => 'Conflit d\'horaire détecté pour cette salle.']);
        }

        $schedule->update($request->all());

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Horaire mis à jour avec succès.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Horaire supprimé avec succès.');
    }

    private function buildWeeklySchedule()
    {
        $schedules = Schedule::with('course.teacher')->get();
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        $timeSlots = [
            '08:00-10:00', '10:15-12:15', '14:00-16:00', '16:15-18:15'
        ];

        $weeklySchedule = [];
        foreach ($days as $day) {
            $weeklySchedule[$day] = [];
            foreach ($timeSlots as $slot) {
                $weeklySchedule[$day][$slot] = [];
            }
        }

        foreach ($schedules as $schedule) {
            $timeSlot = $this->getTimeSlot($schedule->start_time, $schedule->end_time);
            if ($timeSlot && isset($weeklySchedule[$schedule->day_of_week][$timeSlot])) {
                $weeklySchedule[$schedule->day_of_week][$timeSlot][] = $schedule;
            }
        }

        return $weeklySchedule;
    }

    private function getTimeSlot($startTime, $endTime)
    {
        $start = substr($startTime, 0, 5);
        $end = substr($endTime, 0, 5);
        
        $slots = [
            '08:00-10:00' => ['08:00', '10:00'],
            '10:15-12:15' => ['10:15', '12:15'],
            '14:00-16:00' => ['14:00', '16:00'],
            '16:15-18:15' => ['16:15', '18:15'],
        ];

        foreach ($slots as $slotName => $times) {
            if ($start >= $times[0] && $end <= $times[1]) {
                return $slotName;
            }
        }

        return null;
    }
}