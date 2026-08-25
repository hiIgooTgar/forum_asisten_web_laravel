<?php
namespace App\Http\Controllers\Admin;

use App\Exports\StudyProgramsExport;
use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\StudyProgram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::with('faculty')->latest()->get();
        return view('admin.study_programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        $faculties = Faculty::orderBy('faculty_name', 'asc')->get();
        return view('admin.study_programs.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'faculty_id'          => ['required', 'exists:faculties,id'],
            'program_code'        => ['required', 'string', 'max:20', 'unique:study_programs,program_code'],
            'program_name'        => ['required', 'string', 'max:255'],
            'degree_level'        => ['required', 'in:D1,D2,D3,D4,S1,S2,S3'],
            'program_description' => ['nullable', 'string'],
        ], [
            'faculty_id.required'   => 'Fakultas wajib dipilih.',
            'faculty_id.exists'     => 'Fakultas tidak valid.',
            'program_code.required' => 'Kode prodi wajib diisi.',
            'program_code.unique'   => 'Kode prodi sudah digunakan.',
            'program_code.max'      => 'Kode prodi maksimal 20 karakter.',
            'program_name.required' => 'Nama prodi wajib diisi.',
            'degree_level.required' => 'Jenjang studi wajib dipilih.',
            'degree_level.in'       => 'Jenjang studi tidak valid.',
        ]);

        StudyProgram::create($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $studyProgram = StudyProgram::findOrFail($id);
        $faculties    = Faculty::orderBy('faculty_name', 'asc')->get();

        return view('admin.study_programs.edit', compact('studyProgram', 'faculties'));
    }

    public function update(Request $request, string $id)
    {
        $studyProgram = StudyProgram::findOrFail($id);

        $validated = $request->validate([
            'faculty_id'          => ['required', 'exists:faculties,id'],
            'program_code'        => ['required', 'string', 'max:20', 'unique:study_programs,program_code,' . $studyProgram->id],
            'program_name'        => ['required', 'string', 'max:255'],
            'degree_level'        => ['required', 'in:D1,D2,D3,D4,S1,S2,S3'],
            'program_description' => ['nullable', 'string'],
        ], [
            'faculty_id.required'   => 'Fakultas wajib dipilih.',
            'faculty_id.exists'     => 'Fakultas tidak valid.',
            'program_code.required' => 'Kode prodi wajib diisi.',
            'program_code.unique'   => 'Kode prodi sudah digunakan.',
            'program_code.max'      => 'Kode prodi maksimal 20 karakter.',
            'program_name.required' => 'Nama prodi wajib diisi.',
            'degree_level.required' => 'Jenjang studi wajib dipilih.',
            'degree_level.in'       => 'Jenjang studi tidak valid.',
        ]);

        $studyProgram->update($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $studyProgram = StudyProgram::findOrFail($id);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil dihapus!');
    }

    public function exportPdf()
    {
        $studyPrograms = StudyProgram::with('faculty')->orderBy('program_code', 'asc')->get();

        $months = [
            'January' => 'Januari', 'February' => 'Februari', 'March'    => 'Maret',
            'April'   => 'April', 'May'        => 'Mei', 'June'          => 'Juni',
            'July'    => 'Juli', 'August'      => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];
        $formattedDate = date('d') . ' ' . $months[date('F')] . ' ' . date('Y');

        $logoBase64 = null;

        $pdf = Pdf::loadView('admin.study_programs.export-pdf', compact('studyPrograms', 'logoBase64', 'formattedDate'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled'         => false,
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
            ]);

        return $pdf->stream('Laporan_Data_Program_Studi_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $filename = 'Data_Program_Studi_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new StudyProgramsExport, $filename);
    }
}