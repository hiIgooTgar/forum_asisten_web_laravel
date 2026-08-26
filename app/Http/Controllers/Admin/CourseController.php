<?php
namespace App\Http\Controllers\Admin;

use App\Exports\CoursesExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudyProgram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('studyProgram')->latest()->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $studyPrograms = StudyProgram::orderBy('program_name', 'asc')->get();
        return view('admin.courses.create', compact('studyPrograms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'course_code'      => ['required', 'string', 'max:20', 'unique:courses,course_code'],
            'course_name'      => ['required', 'string', 'max:255'],
            'semester'         => ['required', 'integer', 'min:1', 'max:14'],
            'credits'          => ['required', 'integer', 'min:1', 'max:10'],
            'quota_needed'     => ['required', 'integer', 'min:0'],
            'is_active'        => ['required', 'boolean'],
        ], [
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists'   => 'Program studi tidak valid.',
            'course_code.required'      => 'Kode mata kuliah wajib diisi.',
            'course_code.unique'        => 'Kode mata kuliah sudah digunakan.',
            'course_code.max'           => 'Kode mata kuliah maksimal 20 karakter.',
            'course_name.required'      => 'Nama mata kuliah wajib diisi.',
            'semester.required'         => 'Semester wajib diisi.',
            'credits.required'          => 'Jumlah SKS wajib diisi.',
            'quota_needed.required'     => 'Kuota kebutuhan wajib diisi.',
            'is_active.required'        => 'Status mata kuliah wajib dipilih.',
        ]);

        $validated['is_active'] = (bool) $request->is_active;

        Course::create($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $course        = Course::findOrFail($id);
        $studyPrograms = StudyProgram::orderBy('program_name', 'asc')->get();
        return view('admin.courses.edit', compact('course', 'studyPrograms'));
    }

    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'course_code'      => ['required', 'string', 'max:20', 'unique:courses,course_code,' . $course->id],
            'course_name'      => ['required', 'string', 'max:255'],
            'semester'         => ['required', 'integer', 'min:1', 'max:14'],
            'credits'          => ['required', 'integer', 'min:1', 'max:10'],
            'quota_needed'     => ['required', 'integer', 'min:0'],
            'is_active'        => ['required', 'boolean'],
        ], [
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists'   => 'Program studi tidak valid.',
            'course_code.required'      => 'Kode mata kuliah wajib diisi.',
            'course_code.unique'        => 'Kode mata kuliah sudah digunakan.',
            'course_code.max'           => 'Kode mata kuliah maksimal 20 karakter.',
            'course_name.required'      => 'Nama mata kuliah wajib diisi.',
            'semester.required'         => 'Semester wajib diisi.',
            'credits.required'          => 'Jumlah SKS wajib diisi.',
            'quota_needed.required'     => 'Kuota kebutuhan wajib diisi.',
            'is_active.required'        => 'Status mata kuliah wajib dipilih.',
        ]);

        $validated['is_active'] = (bool) $request->is_active;

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Mata kuliah berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }

    public function exportPdf()
    {
        $courses = Course::with('studyProgram')->orderBy('course_code', 'asc')->get();

        $months = [
            'January' => 'Januari', 'February' => 'Februari', 'March'    => 'Maret',
            'April'   => 'April', 'May'        => 'Mei', 'June'          => 'Juni',
            'July'    => 'Juli', 'August'      => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];
        $formattedDate = date('d') . ' ' . $months[date('F')] . ' ' . date('Y');

        $logoBase64 = null;

        $pdf = Pdf::loadView('admin.courses.export-pdf', compact('courses', 'logoBase64', 'formattedDate'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'isRemoteEnabled'         => false,
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
            ]);

        return $pdf->stream('Laporan_Data_Mata_Kuliah_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $filename = 'Data_Mata_Kuliah_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new CoursesExport, $filename);
    }
}