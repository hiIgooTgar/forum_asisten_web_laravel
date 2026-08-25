<?php
namespace App\Http\Controllers\Admin;

use App\Exports\FacultiesExport;
use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::latest()->get();
        return view('admin.faculties.index', compact('faculties'));
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'faculty_code'        => ['required', 'string', 'max:20', 'unique:faculties,faculty_code'],
            'faculty_name'        => ['required', 'string', 'max:255'],
            'faculty_description' => ['nullable', 'string'],
        ], [
            'faculty_code.required' => 'Kode fakultas wajib diisi.',
            'faculty_code.unique'   => 'Kode fakultas sudah digunakan.',
            'faculty_code.max'      => 'Kode fakultas maksimal 20 karakter.',
            'faculty_name.required' => 'Nama fakultas wajib diisi.',
        ]);

        Faculty::create($validated);

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $faculty = Faculty::findOrFail($id);
        return view('admin.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, string $id)
    {
        $faculty = Faculty::findOrFail($id);

        $validated = $request->validate([
            'faculty_code'        => ['required', 'string', 'max:20', 'unique:faculties,faculty_code,' . $faculty->id],
            'faculty_name'        => ['required', 'string', 'max:255'],
            'faculty_description' => ['nullable', 'string'],
        ], [
            'faculty_code.required' => 'Kode fakultas wajib diisi.',
            'faculty_code.unique'   => 'Kode fakultas sudah digunakan.',
            'faculty_code.max'      => 'Kode fakultas maksimal 20 karakter.',
            'faculty_name.required' => 'Nama fakultas wajib diisi.',
        ]);

        $faculty->update($validated);

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil dihapus!');
    }

    public function exportPdf()
    {
        $faculties = Faculty::orderBy('faculty_code', 'asc')->get();

        $months = [
            'January' => 'Januari', 'February' => 'Februari', 'March'    => 'Maret',
            'April'   => 'April', 'May'        => 'Mei', 'June'          => 'Juni',
            'July'    => 'Juli', 'August'      => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];
        $formattedDate = date('d') . ' ' . $months[date('F')] . ' ' . date('Y');

        $logoBase64 = null;

        $pdf = Pdf::loadView('admin.faculties.export-pdf', compact('faculties', 'logoBase64', 'formattedDate'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled'         => false,
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
            ]);

        return $pdf->stream('Laporan_Data_Fakultas_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $filename = 'Data_Fakultas_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new FacultiesExport, $filename);
    }
}