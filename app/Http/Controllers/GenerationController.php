<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Level;
use App\Models\Status;
use App\Models\Village;
use App\Models\Generation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PengajuanUpdate;
use App\Imports\GenerationsImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenerationTemplateExport;
use Illuminate\Support\Facades\Validator;

class GenerationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search'); // Ambil input search

        // Query pencarian berdasarkan nama atau NIG
        $generations = Generation::with(['group', 'village', 'level', 'status'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('NIG', 'like', "%{$search}%");
            })
            ->paginate(8); // Pagination

        return view('generation.semua-generus.index', [
            'title' => 'Data Generus',
            'generations' => $generations,
            'villages' => Village::all(),
            'levels' => Level::all(),
            'statuses' => Status::select('status')->distinct()->get(),
        ]);
    }

    public function ajuan(Request $request)
    {
        $query = PengajuanUpdate::with('generation', 'user');
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('generation', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('jenis_pengajuan', 'like', "%{$search}%");
        }

        if ($request->has('status')) {
            $query->where('status_pengajuan', $request->input('status'));
        }

        $pengajuans = $query->latest()->paginate(8);

        return view('generation.semua-generus.ajuan', compact('pengajuans'));
    }

    public function detail($id)
    {
        $pengajuan = PengajuanUpdate::with([
            'generation',
            'generation.level',
            'generation.village',
            'generation.group',
            'jenjang',
            'village',
            'group',
            'ketstatus'
        ])->findOrFail($id);


        return response()->json($pengajuan);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('generation.semua-generus.create', [
            'title' => 'Buat Data Generus',
            'villages' => Village::all(),
            'levels' => Level::all(),
            'statuses' => Status::select('status')->distinct()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'born_date' => 'required|date',
            'gender' => 'required|in:L,P',
            'village_id' => 'required|exists:villages,id',
            'group_id' => 'required|exists:groups,id',
            'level_id' => 'required|exists:levels,id',
            'status_id' => 'required|exists:statuses,id',
            'whatsapp' => [
                'nullable',
                'regex:/^62[8][0-9]{9,11}$/'
            ],
        ]);

        $generation = Generation::create($validatedData);

        if ($generation) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data']);
        }
    }

    // Di GenerationController import method
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        try {
            $file = $request->file('file');
            $data = file_get_contents($file);
            $lines = explode(PHP_EOL, $data);

            $dataToImport = [];
            $errors = [];

            // Skip header jika ada
            array_shift($lines);

            // Validasi semua data terlebih dahulu
            foreach ($lines as $index => $line) {
                // Lewati baris kosong
                if (empty(trim($line))) continue;

                // Pisahkan data dengan semicolon
                $fields = explode(';', $line);

                // Pastikan jumlah kolom sesuai
                if (count($fields) != 9) {
                    $errors[] = "Baris " . ($index + 1) . " tidak valid: " . $line;
                    continue;
                }

                // Proses data
                $village = Village::find($fields[3]);
                $group = Group::find($fields[4]);
                $level = Level::find($fields[5]);
                $status = Status::find($fields[7]);

                // Validasi relasi
                if (!$village || !$group || !$level || !$status) {
                    $errors[] = "Baris " . ($index + 1) . ": Referensi tidak valid untuk data: " . $line;
                    continue;
                }

                // Mapping data
                $bornDate = $this->convertDate($fields[1]);
                $age = Carbon::parse($bornDate)->age;

                $generationData = [
                    'name' => trim($fields[0]),
                    'born_date' => $bornDate,
                    'gender' => trim($fields[2]),
                    'village_id' => $village->id,
                    'group_id' => $group->id,
                    'level_id' => $level->id,
                    'status_id' => $status->id,
                    'whatsapp' => trim($fields[8]),
                    'age' => $age
                ];

                // Validasi data
                $validator = Validator::make($generationData, [
                    'name' => 'required|string|min:3|max:255',
                    'born_date' => 'required|date',
                    'gender' => 'required|in:L,P',
                    'village_id' => 'required|exists:villages,id',
                    'group_id' => 'required|exists:groups,id',
                    'level_id' => 'required|exists:levels,id',
                    'status_id' => 'required|exists:statuses,id',
                    'whatsapp' => [
                        'nullable',
                        'regex:/^62[8][0-9]{9,11}$/'
                    ],
                ]);

                if ($validator->fails()) {
                    $errors[] = "Baris " . ($index + 1) . ": Validasi gagal untuk data: " . $line .
                        " - Kesalahan: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                $dataToImport[] = $generationData;
            }

            // Jika ada error, kembalikan response dengan daftar error
            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terdapat kesalahan dalam file yang diupload',
                    'errors' => $errors
                ], 422);
            }

            // Jika tidak ada error, mulai proses import
            DB::beginTransaction();
            try {
                foreach ($dataToImport as $data) {
                    $generation = new Generation();
                    foreach ($data as $key => $value) {
                        $generation->$key = $value;
                    }
                    $generation->save();
                }
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => count($dataToImport) . ' data berhasil diimpor'
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses file: ' . $e->getMessage()
            ], 500);
        }
    }

    // Metode helper untuk konversi tanggal
    private function convertDate($date)
    {
        // Konversi format tanggal dari DD/MM/YYYY ke YYYY-MM-DD
        $parts = explode('/', $date);
        return count($parts) == 3 ?
            $parts[2] . '-' . $parts[1] . '-' . $parts[0] :
            $date;
    }
    /**
     * Display the specified resource.
     */
    public function show(Generation $generation)
    {
        $generation->gender = $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan';
        return view('generation.semua-generus.show', [
            'title' => 'Detail Data Generus',
            'generation' => $generation,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Generation $generation)
    {
        $selectedStatus = Status::find($generation->status_id);
        return view('generation.semua-generus.edit', [
            'title' => 'Edit Data Generus',
            'villages' => Village::all(),
            'levels' => Level::all(),
            'groups' => Group::where('village_id', $generation->village_id)->get(),
            'statuses' => Status::select('status')->distinct()->get(),
            'generation' => $generation,
            'selectedStatus' => $selectedStatus ? $selectedStatus->status : null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Generation $generation)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'born_date' => 'required|date',
            'gender' => 'required|in:L,P',
            'whatsapp' => [
                'nullable',
                'regex:/^62[8][0-9]{9,11}$/'
            ],
            'village_id' => 'required|exists:villages,id',
            'group_id' => 'required|exists:groups,id',
            'level_id' => 'required|exists:levels,id',
            'status_id' => 'required|exists:statuses,id',
        ]);

        $generation->update($validatedData);
        return redirect()->route('generations.index')->with('success', 'Data generus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Generation $generation)
    {
        $generation->delete();

        return redirect()->route('generations.index')->with('success', 'Data generasi berhasil dihapus.');
    }

    public function approve($id)
    {
        DB::beginTransaction();
        try {
            $pengajuan = PengajuanUpdate::findOrFail($id);

            // Validasi data
            if ($pengajuan->jenis_pengajuan === 'Tambah Generus') {
                $validator = Validator::make([
                    'name' => $pengajuan->nama_baru,
                    'gender' => $pengajuan->gender_baru,
                    'born_date' => $pengajuan->tanggal_lahir_baru,
                    'whatsapp' => $pengajuan->whatsapp_baru,
                    'village_id' => $pengajuan->village_baru,
                    'group_id' => $pengajuan->group_baru,
                    'level_id' => $pengajuan->jenjang_baru,
                    'status_id' => $pengajuan->ket_status_baru,
                ], [
                    'name' => 'required|string|min:3|max:255',
                    'born_date' => 'required|date',
                    'gender' => 'required|in:L,P',
                    'village_id' => 'required|exists:villages,id',
                    'group_id' => 'required|exists:groups,id',
                    'level_id' => 'required|exists:levels,id',
                    'status_id' => 'required|exists:statuses,id',
                    'whatsapp' => [
                        'nullable',
                        'regex:/^62[8][0-9]{9,11}$/'
                    ]
                ], [
                    'name.required' => 'Nama harus diisi',
                    'name.min' => 'Nama minimal 3 karakter',
                    'name.max' => 'Nama maksimal 255 karakter',
                    'born_date.required' => 'Tanggal lahir harus diisi',
                    'born_date.date' => 'Format tanggal lahir tidak valid',
                    'gender.required' => 'Jenis kelamin harus diisi',
                    'gender.in' => 'Jenis kelamin harus L atau P',
                    'village_id.required' => 'Desa harus diisi',
                    'village_id.exists' => 'Desa tidak ditemukan',
                    'group_id.required' => 'Grup harus diisi',
                    'group_id.exists' => 'Grup tidak ditemukan',
                    'level_id.required' => 'Level harus diisi',
                    'level_id.exists' => 'Level tidak ditemukan',
                    'status_id.required' => 'Status harus diisi',
                    'status_id.exists' => 'Status tidak ditemukan',
                    'whatsapp.regex' => 'Format nomor WhatsApp tidak valid (harus diawali 62 dan 8, panjang 11-13 digit)'
                ]);

                if ($validator->fails()) {
                    throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
                }

                // Tambahkan logging untuk debugging
                Log::info('Data yang akan disimpan:', [
                    'name' => $pengajuan->nama_baru,
                    'gender' => $pengajuan->gender_baru,
                    'born_date' => $pengajuan->tanggal_lahir_baru,
                    'whatsapp' => $pengajuan->whatsapp_baru,
                    'village_id' => $pengajuan->village_baru,
                    'group_id' => $pengajuan->group_baru,
                    'level_id' => $pengajuan->jenjang_baru,
                    'status_id' => $pengajuan->ket_status_baru,
                ]);

                $generus = new Generation();
                $generus->name = $pengajuan->nama_baru;
                $generus->gender = $pengajuan->gender_baru;
                $generus->born_date = $pengajuan->tanggal_lahir_baru;
                $generus->whatsapp = $pengajuan->whatsapp_baru;
                $generus->village_id = $pengajuan->village_baru;
                $generus->group_id = $pengajuan->group_baru;
                $generus->level_id = $pengajuan->jenjang_baru;
                $generus->status_id = $pengajuan->ket_status_baru;

                if (!$generus->save()) {
                    throw new \Exception('Gagal menyimpan data Generus baru');
                }
            } else {
                // Handle kasus update data yang sudah ada
                $generus = $pengajuan->generation;
                if (!$generus) {
                    throw new \Exception('Data Generus tidak ditemukan');
                }

                switch ($pengajuan->jenis_pengajuan) {
                    case 'Edit Data Generus':
                        $validator = Validator::make([
                            'name' => $pengajuan->nama_baru,
                            'gender' => $pengajuan->gender_baru,
                            'born_date' => $pengajuan->tanggal_lahir_baru,
                            'whatsapp' => $pengajuan->whatsapp_baru,
                        ], [
                            'name' => 'required|string|min:3|max:255',
                            'born_date' => 'required|date',
                            'gender' => 'required|in:L,P',
                            'whatsapp' => [
                                'nullable',
                                'regex:/^62[8][0-9]{9,11}$/'
                            ]
                        ]);

                        if ($validator->fails()) {
                            throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
                        }

                        $generus->name = $pengajuan->nama_baru;
                        $generus->gender = $pengajuan->gender_baru;
                        $generus->born_date = $pengajuan->tanggal_lahir_baru;
                        $generus->whatsapp = $pengajuan->whatsapp_baru;
                        break;

                    case 'Naik Kelas':
                        $validator = Validator::make([
                            'level_id' => $pengajuan->jenjang_baru,
                            'status_id' => $pengajuan->ket_status_baru,
                        ], [
                            'level_id' => 'required|exists:levels,id',
                            'status_id' => 'required|exists:statuses,id',
                        ]);

                        if ($validator->fails()) {
                            throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
                        }

                        $generus->level_id = $pengajuan->jenjang_baru;
                        $generus->status_id = $pengajuan->ket_status_baru;
                        break;

                    case 'Pindah Sambung':
                        $validator = Validator::make([
                            'village_id' => $pengajuan->village_baru,
                            'group_id' => $pengajuan->group_baru,
                        ], [
                            'village_id' => 'required|exists:villages,id',
                            'group_id' => 'required|exists:groups,id',
                        ]);

                        if ($validator->fails()) {
                            throw new \Exception('Validasi gagal: ' . implode(', ', $validator->errors()->all()));
                        }

                        $generus->village_id = $pengajuan->village_baru;
                        $generus->group_id = $pengajuan->group_baru;
                        break;
                }

                if (!$generus->save()) {
                    throw new \Exception('Gagal mengupdate data Generus');
                }
            }

            // Update status pengajuan
            $pengajuan->status_pengajuan = 'approved';
            $pengajuan->save();

            DB::commit();
            return redirect()->route('generations.ajuan')
                ->with('success', 'Pengajuan berhasil disetujui dan data telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in approve method: ' . $e->getMessage());
            return redirect()->route('generations.ajuan')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }


    public function reject($id)
    {
        $pengajuan = PengajuanUpdate::findOrFail($id);
        $pengajuan->status_pengajuan = 'rejected';
        $pengajuan->save();

        return redirect()->route('generations.ajuan')->with('success', 'Pengajuan ditolak.');
    }

    public function debugSearch(Request $request)
    {
        Log::info('Search Debug Request', [
            'term' => $request->query('term'),
            'url' => $request->fullUrl(),
            'method' => $request->method()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Debug route works!',
            'request' => [
                'term' => $request->query('term'),
                'url' => $request->fullUrl(),
                'method' => $request->method()
            ]
        ]);
    }

    public function searchGenerations(Request $request)
    {
        try {
            $term = $request->query('term');

            if (empty($term)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search term is required',
                    'data' => []
                ]);
            }

            $generations = Generation::where(function ($query) use ($term) {
                $query->where('name', 'LIKE', "%{$term}%")
                    ->orWhere('NIG', 'LIKE', "%{$term}%");
            })
                ->with(['group', 'village'])
                ->paginate(7)
                ->through(function ($generation) {
                    return [
                        'id' => $generation->id,
                        'NIG' => $generation->NIG,
                        'name' => $generation->name,
                        'group' => [
                            'name' => optional($generation->group)->group ?? '-'
                        ],
                        'village' => [
                            'name' => optional($generation->village)->village ?? '-'
                        ]
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $generations->items(),
                'pagination' => [
                    'current_page' => $generations->currentPage(),
                    'last_page' => $generations->lastPage(),
                    'per_page' => $generations->perPage(),
                    'total' => $generations->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mencari data',
            ], 500);
        }
    }

    public function downloadTemplate()
    {
        // Gunakan export class dari Laravel Excel
        return Excel::download(new GenerationTemplateExport, 'Template_Import_Generus.xlsx');
    }
}
