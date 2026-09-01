<?php
namespace App\Http\Controllers\Admin;

use App\Exports\AdministratorsExport;
use App\Http\Controllers\Controller;
use App\Models\Administrator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Maatwebsite\Excel\Facades\Excel;

class AdministratorController extends Controller
{
    private const DEFAULT_PROFILE = 'profile-administrators/profile-default.jpg';

    public function index()
    {
        $administrators = Administrator::latest()->get();
        return view('admin.administrators.index', compact('administrators'));
    }

    public function create()
    {
        return view('admin.administrators.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal harus :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.mixed'     => 'Password harus mengandung setidaknya satu huruf kapital (besar).',
            'password.numbers'   => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols'   => 'Password harus mengandung setidaknya satu karakter simbol (misal: %, #, $).',
            'role.required'      => 'Role wajib dipilih.',
            'is_active.required' => 'Status akun wajib dipilih.',
        ];

        $validated = $request->validate([
            'username'  => ['required', 'string', 'max:50', 'unique:administrators,username'],
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:administrators,email'],
            'password'  => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols(),
            ],
            'role'      => ['required', 'in:admin,treasurer,secretary,sdm'],
            'profile'   => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], $messages);

        if ($request->filled('profile')) {
            $validated['profile'] = $this->uploadBase64Image($request->profile, $request->full_name);
        } else {
            $validated['profile'] = self::DEFAULT_PROFILE;
        }

        $validated['password'] = Hash::make($validated['password']);

        Administrator::create($validated);

        return redirect()->route('admin.data-administrators.index')->with('success', 'Administrator berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $administrator = Administrator::findOrFail($id);
        return view('admin.administrators.edit', compact('administrator'));
    }

    public function update(Request $request, string $id)
    {
        $administrator = Administrator::findOrFail($id);

        $messages = [
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'password.min'       => 'Password minimal harus :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.mixed'     => 'Password harus mengandung setidaknya satu huruf kapital (besar).',
            'password.numbers'   => 'Password harus mengandung setidaknya satu angka.',
            'password.symbols'   => 'Password harus mengandung setidaknya satu karakter simbol (misal: %, #, $).',
            'role.required'      => 'Role wajib dipilih.',
            'is_active.required' => 'Status akun wajib dipilih.',
        ];

        $rules = [
            'username'  => ['required', 'string', 'max:50', 'unique:administrators,username,' . $administrator->id],
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:administrators,email,' . $administrator->id],
            'role'      => ['required', 'in:admin,treasurer,secretary,sdm'],
            'profile'   => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = [
                'nullable',
                'string',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers()->symbols(),
            ];
        }

        $validated = $request->validate($rules, $messages);

        $defaultProfile = defined('self::DEFAULT_PROFILE') ? self::DEFAULT_PROFILE : 'profile-default.jpg';

        if ($request->input('remove_profile') == '1') {
            if ($administrator->profile && $administrator->profile !== $defaultProfile && Storage::disk('public')->exists($administrator->profile)) {
                Storage::disk('public')->delete($administrator->profile);
            }
            $validated['profile'] = $defaultProfile;
        } elseif ($request->filled('profile')) {
            if ($administrator->profile && $administrator->profile !== $defaultProfile && Storage::disk('public')->exists($administrator->profile)) {
                Storage::disk('public')->delete($administrator->profile);
            }

            $validated['profile'] = $this->uploadBase64Image($request->profile, $request->full_name);
        } else {
            unset($validated['profile']);
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $administrator->update($validated);

        return redirect()->route('admin.data-administrators.index')
            ->with('success', 'Administrator berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $administrator = Administrator::findOrFail($id);

        if ($administrator->profile && $administrator->profile !== self::DEFAULT_PROFILE && Storage::disk('public')->exists($administrator->profile)) {
            Storage::disk('public')->delete($administrator->profile);
        }

        $administrator->delete();

        return redirect()->route('admin.data-administrators.index')->with('success', 'Administrator berhasil dihapus!');
    }

    public function exportPdf()
    {
        $administrators = Administrator::orderBy('full_name', 'asc')->get();

        $months = [
            'January' => 'Januari', 'February' => 'Februari', 'March'    => 'Maret',
            'April'   => 'April', 'May'        => 'Mei', 'June'          => 'Juni',
            'July'    => 'Juli', 'August'      => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
        ];
        $formattedDate = date('d') . ' ' . $months[date('F')] . ' ' . date('Y');

        $pdf = Pdf::loadView('admin.administrators.export-pdf', compact('administrators', 'formattedDate'))
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled'         => true,
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
            ]);

        return $pdf->stream('Laporan_Data_Administrator_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        $filename = 'Data_Administrator_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new AdministratorsExport, $filename);
    }

    private function uploadBase64Image(string $base64String, string $fullName): string
    {
        $imageParts   = explode(";base64,", $base64String);
        $imageTypeAux = explode("image/", $imageParts[0]);
        $imageType    = $imageTypeAux[1] ?? 'png';
        $imageBase64  = base64_decode($imageParts[1]);

        $slugName = Str::slug($fullName);
        $fileName = $slugName . '_' . time() . '_' . uniqid() . '.' . $imageType;
        $filePath = 'profile-administrators/' . $fileName;

        Storage::disk('public')->put($filePath, $imageBase64);

        return $filePath;
    }
}