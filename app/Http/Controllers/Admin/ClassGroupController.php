<?php
namespace App\Http\Controllers\Admin;

use App\Exports\ClassGroupsExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\StudyProgram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ClassGroupController extends Controller
{
    public function index()
    {
        $classGroups = ClassGroup::with('studyProgram')->latest()->get();
        return view('admin.class-groups.index', compact('classGroups'));
    }

    public function create()
    {
        $studyPrograms = StudyProgram::orderBy('program_name', 'asc')->get();
        return view('admin.class-groups.create', compact('studyPrograms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'class_name'       => [
                'required',
                'string',
                'max:20',
                Rule::unique('class_groups')->where(function ($query) use ($request) {
                    return $query->where('study_program_id', $request->study_program_id);
                }),
            ],
            'academic_year'    => ['required', 'string', 'max:10'],
            'is_active'        => ['required', 'boolean'],
        ], [
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists'   => 'Program studi tidak valid.',
            'class_name.required'       => 'Nama kelas wajib diisi.',
            'class_name.unique'         => 'Nama kelas sudah ada pada program studi tersebut.',
            'academic_year.required'    => 'Tahun akademik wajib diisi.',
            'is_active.required'        => 'Status kelas wajib dipilih.',
            'is_active.boolean'         => 'Status kelas harus berupa nilai boolean.',
        ]);

        $validated['is_active'] = (bool) $request->is_active;

        ClassGroup::create($validated);

        return redirect()->route('admin.class-groups.index')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $classGroup    = ClassGroup::findOrFail($id);
        $studyPrograms = StudyProgram::orderBy('program_name', 'asc')->get();
        return view('admin.class-groups.edit', compact('classGroup', 'studyPrograms'));
    }

    public function update(Request $request, string $id)
    {
        $classGroup = ClassGroup::findOrFail($id);

        $validated = $request->validate([
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'class_name'       => [
                'required',
                'string',
                'max:20',
                Rule::unique('class_groups')->where(function ($query) use ($request) {
                    return $query->where('study_program_id', $request->study_program_id);
                })->ignore($classGroup->id),
            ],
            'academic_year'    => ['required', 'string', 'max:10'],
            'is_active'        => ['required', 'boolean'],
        ], [
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists'   => 'Program studi tidak valid.',
            'class_name.required'       => 'Nama kelas wajib diisi.',
            'class_name.unique'         => 'Nama kelas sudah ada pada program studi tersebut.',
            'academic_year.required'    => 'Tahun akademik wajib diisi.',
            'is_active.required'        => 'Status kelas wajib dipilih.',
            'is_active.boolean'         => 'Status kelas harus berupa nilai boolean.',
        ]);

        $validated['is_active'] = (bool) $request->is_active;

        $classGroup->update($validated);

        return redirect()->route('admin.class-groups.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $classGroup = ClassGroup::findOrFail($id);
        $classGroup->delete();

        return redirect()->route('admin.class-groups.index')->with('success', 'Data kelas berhasil dihapus!');
    }

    public function exportPdf()
    {
        $classGroups = ClassGroup::with('studyProgram')->orderBy('class_name', 'asc')->get();

        $months = [
            'January' => 'Januari', 'February' => 'Februari', 'March'    => 'Maret',
            'April'   => 'April', 'May'        => 'Mei', 'June'          => 'Juni',
            'July'    => 'Juli', 'August'      => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];
        $formattedDate = date('d') . ' ' . $months[date('F')] . ' ' . date('Y');

        $pdf = Pdf::loadView('admin.class-groups.export-pdf', compact('classGroups', 'formattedDate'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled'         => false,
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
            ]);

        return $pdf->stream('Laporan_Data_Kelas_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $filename = 'Data_Kelas_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new ClassGroupsExport, $filename);
    }
}