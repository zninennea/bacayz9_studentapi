<?php
namespace App\Http\Controllers; // [cite: 63]
use App\Models\Student; // [cite: 64]
use Illuminate\Http\Request; // [cite: 65]

class StudentController extends Controller // [cite: 66]
{
    public function index() // [cite: 68]
    {
        return Student::all(); // [cite: 70]
    }

    public function store(Request $request) // [cite: 72]
    {
        return Student::create($request->all()); // [cite: 74]
    }

    public function show($id) // [cite: 76]
    {
        return Student::findOrFail($id); // [cite: 78]
    }

    public function update(Request $request, $id) // [cite: 80]
    {
        $student = Student::findOrFail($id); // [cite: 82]
        $student->update($request->all()); // [cite: 84]
        return $student; // [cite: 85]
    }

    public function destroy($id) // [cite: 86]
    {
        Student::destroy($id); // [cite: 88]
        return response()->json(['message' => 'Deleted successfully']); // [cite: 89, 90]
    }
}