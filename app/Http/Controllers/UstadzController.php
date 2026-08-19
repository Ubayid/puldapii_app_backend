<?php

namespace App\Http\Controllers;

use App\Models\Ustadz;
use App\Models\UstadzRole;
use App\Models\Expertise;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class UstadzController extends Controller
{
      public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
    	$q = trim((string) $request->query('q', ''));

    	$ustadz = Ustadz::with('expertises')
        	->when($q, function ($query) use ($q) {
            	$query->where('name', 'like', "%{$q}%")
                  	->orWhere('code', 'like', "%{$q}%")
                  	->orWhere('main_theme', 'like', "%{$q}%");
        	})
        	->latest()
        	->paginate($perPage)
        	->withQueryString();

    	$ustadz->getCollection()->transform(function ($item) {
        $item->image_url = $item->image ? url('files/' . ltrim($item->image, '/')) : null;
        return $item;
    });

    return view('admin.ustadz.index', compact('ustadz', 'q', 'perPage'));
    }

    public function create()
	{
    	$roles = UstadzRole::orderBy('name')->get();
    	$expertises = Expertise::orderBy('name')->get();

   	 	return view('admin.ustadz.create', compact('roles', 'expertises'));
	}

    public function store(Request $request)
    {
        $data = $this->validateData($request, isUpdate: false);
    
    	$expertiseIds = $data['expertises'] ?? [];
    	unset($data['expertises']);

    	$data['code'] = $data['code'] ?? $this->generateCode();

    	if ($request->hasFile('image')) {
        	$data['image'] = $this->storeImage($request->file('image'));
    	}

    	$ustadz = Ustadz::create($data);

    	$ustadz->roles()->sync($this->buildRolesSync($request));
    	$ustadz->expertises()->sync($request->input('expertises', []));

    	return redirect()
        	->route('admin.ustadz.index')
        	->with('success', 'Profil ustadz berhasil ditambahkan.');
    }


    public function show($id)
    {
        $item = Ustadz::query()
        	->with([
            	'expertises:id,name',
            	'roles:id,slug,name',
            	'dakwah' => function ($q) {
                	$q->latest();
            	}
        	])
        	->findOrFail((int) $id);

    	$item->image_url = $item->image
        	? url('files/' . ltrim($item->image, '/'))
        	: null;

    	return view('admin.ustadz.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Ustadz::with('expertises')->findOrFail((int) $id);
    	$item->image_url = $item->image ? url('files/' . ltrim($item->image, '/')) : null;

    	$roles = UstadzRole::orderBy('name')->get();
    	$expertises = Expertise::orderBy('name')->get();

    	return view('admin.ustadz.edit', compact('item', 'roles', 'expertises')); 
    }

    public function update(Request $request, $id)
    {
        $item = Ustadz::findOrFail((int) $id);

    	$data = $this->validateData($request, isUpdate: true, currentId: $item->id);

    	$expertiseIds = $data['expertises'] ?? [];
    	unset($data['expertises']);
    
    	if ($request->boolean('remove_image')) {
        	$this->deleteImageIfExists($item->image);
        	$data['image'] = null;
    	}

    	if ($request->hasFile('image')) {
        	$this->deleteImageIfExists($item->image);
        	$data['image'] = $this->storeImage($request->file('image'));
    	}

    	$item->update($data);

    	$item->roles()->sync($this->buildRolesSync($request));
    	$item->expertises()->sync($request->input('expertises', []));

    	return redirect()
        	->route('admin.ustadz.index')
        	->with('success', 'Profil ustadz berhasil diupdate.');
    }


    public function destroy($id)
    {
        $item = Ustadz::findOrFail((int) $id);

        $this->deleteImageIfExists($item->image);
        $item->delete();

        return redirect()
            ->route('admin.ustadz.index')
            ->with('success', 'Profil ustadz berhasil dihapus.');
    }

    private function buildRolesSync(Request $request): array
    {
        // format baru: roles[roleId][checked], roles[roleId][is_available]
        $rolesInput = $request->input('roles', []);

        $sync = [];
        foreach ($rolesInput as $roleId => $row) {
            if (!empty($row['checked'])) {
                $sync[(int) $roleId] = [
                    'is_available' => !empty($row['is_available']) ? 1 : 0,
                ];
            }
        }

        // fallback kompatibilitas lama (kalau masih pakai role_ids[])
        if (empty($sync)) {
            $roleIds = $request->input('role_ids', []);
            foreach ((array) $roleIds as $rid) {
                $sync[(int) $rid] = ['is_available' => 1]; // default bersedia
            }
        }

        return $sync;
    }

    private function validateData(Request $request, bool $isUpdate = false, ?int $currentId = null): array
    {
        // kalau code kamu harus unik, pakai ignore saat update
        $codeRule = $isUpdate
            ? 'required|string|max:50|unique:ustadz,code,' . $currentId
            : 'required|string|max:50|unique:ustadz,code';

        return $request->validate([
            'code' => $isUpdate
    				? 'nullable|string|max:50|unique:ustadz,code,' . $currentId
    				: 'nullable|string|max:50|unique:ustadz,code',
            'name' => 'required|string|max:150',
            'title' => 'nullable|string|max:150',
            'gender' => 'nullable|string|max:20',
            'birth_place' => 'nullable|string|max:150',
            'birth_date' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'contact_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:150',
            'district' => 'nullable|string|max:150',
            'city' => 'nullable|string|max:150',
            'main_theme' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50|in:aktif,nonaktif',
            'mosque_reference' => 'nullable|string|max:255',
            'admin_note' => 'nullable|string',

            // image untuk admin form
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',

            'roles' => 'nullable|array',
            'roles.*.checked' => 'nullable|in:1',
            'roles.*.is_available' => 'nullable|in:0,1',
        
        	'expertises' => 'nullable|array',
        	'expertises.*' => 'exists:expertises,id',
        
        	'related_videos' => 'nullable|url|max:225',
        ]);
    }

    private function storeImage($file): string
    {
        // simpan ke public/files/ustadz
        $dir = public_path('files/ustadz');
        if (!File::exists($dir)) File::makeDirectory($dir, 0755, true);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = 'ustadz_' . now()->format('YmdHis') . '_' . Str::random(8) . '.' . $ext;

        $file->move($dir, $name);

        // yang disimpan di DB: "ustadz/xxx.jpg" biar konsisten dengan url('files/'.$path)
        return 'ustadz/' . $name;
    }

    private function deleteImageIfExists(?string $path): void
    {
        if (!$path) return;

        $full = public_path('files/' . ltrim($path, '/'));
        if (File::exists($full)) {
            File::delete($full);
        }
    }

	private function generateCode(): string
	{
    	do {
        	$code = 'UST-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    	} while (Ustadz::where('code', $code)->exists());

    	return $code;
	}
}
